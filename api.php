<?php
/**
 * Meat Hub Kenya — REST API (Performance + Security optimised)
 */

require_once 'includes/security.php';
require_once 'includes/db.php';
require_once 'includes/cache.php';

// Enable output buffering + gzip for faster response delivery
if (extension_loaded('zlib') && !ob_get_level()) {
    ob_start('ob_gzhandler');
} else {
    ob_start();
}

header('Content-Type: application/json; charset=utf-8');

// Reject disallowed HTTP methods immediately
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    ob_end_flush();
    exit;
}

$action = sanitize_string($_GET['action'] ?? '');

switch ($action) {

    // ─── PUBLIC: Product catalogue (cached 5 min) ────────────────
    case 'get_products':
        if (!rate_limit('get_products', 60, 60)) {
            http_response_code(429);
            echo json_encode(['success' => false, 'message' => 'Too many requests. Please slow down.']);
            break;
        }
        $cacheKey = 'products_all';
        $cached   = cache_get($cacheKey);
        if ($cached !== null) {
            header('X-Cache: HIT');
            echo json_encode($cached);
            break;
        }
        $stmt = $pdo->query("
            SELECT id, name, price, unit, image_url, stock, description, category
            FROM products
            ORDER BY category ASC, name ASC
        ");
        $products = $stmt->fetchAll();
        cache_set($cacheKey, $products, 300); // cache 5 minutes
        header('X-Cache: MISS');
        echo json_encode($products);
        break;

    // ─── PUBLIC: User signup ─────────────────────────────────────
    case 'signup':
        if (!rate_limit('signup', 5, 300)) {
            http_response_code(429);
            echo json_encode(['success' => false, 'message' => 'Too many signup attempts. Please wait.']);
            break;
        }
        $data = get_json_body();
        require_fields($data, ['fullName', 'email', 'phone', 'password']);

        $email = sanitize_email($data['email']);
        if (!$email) { echo json_encode(['success' => false, 'message' => 'Invalid email address']); break; }

        $fullName = sanitize_string($data['fullName']);
        $phone    = sanitize_string($data['phone']);
        $password = $data['password'];

        if (strlen($password) < 8) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
            break;
        }
        try {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->execute([$email]);
            if ($check->fetch()) { echo json_encode(['success' => false, 'message' => 'Email already registered']); break; }

            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
            $stmt->execute([$fullName, $email, $phone, $hash]);

            $userId = $pdo->lastInsertId();
            $_SESSION['user_id']   = $userId;
            $_SESSION['user_role'] = 'customer';
            security_log('SIGNUP', "New customer: {$email}");

            echo json_encode(['success' => true, 'user' => [
                'id' => $userId, 'fullName' => $fullName, 'email' => $email, 'role' => 'customer'
            ]]);
        } catch (Exception $e) {
            security_log('SIGNUP_ERROR', $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
        }
        break;

    // ─── PUBLIC: User login ──────────────────────────────────────
    case 'login':
        if (!rate_limit('login', 10, 300)) {
            http_response_code(429);
            security_log('RATE_LIMIT', 'Login brute-force blocked');
            echo json_encode(['success' => false, 'message' => 'Too many login attempts. Wait 5 minutes.']);
            break;
        }
        $data       = get_json_body();
        require_fields($data, ['email', 'password']);
        $identifier = sanitize_string($data['email']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            security_log('LOGIN_SUCCESS', "User: {$user['email']}");
            echo json_encode(['success' => true, 'user' => [
                'id' => $user['id'], 'fullName' => $user['full_name'],
                'email' => $user['email'], 'role' => $user['role']
            ]]);
        } else {
            security_log('LOGIN_FAIL', "Identifier: {$identifier}");
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        }
        break;

    // ─── PROTECTED: Place an order ───────────────────────────────
    case 'place_order':
        $data = get_json_body();
        require_fields($data, ['userId', 'items', 'total', 'scheduledFor']);

        $userId       = sanitize_int($data['userId']);
        $total        = sanitize_float($data['total']);
        $scheduledFor = sanitize_string($data['scheduledFor']);

        if (empty($data['items']) || !is_array($data['items'])) {
            echo json_encode(['success' => false, 'message' => 'Cart is empty']); break;
        }
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, scheduled_for, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$userId, $total, $scheduledFor]);
            $orderId = $pdo->lastInsertId();

            $itemStmt  = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

            foreach ($data['items'] as $item) {
                if (!empty($item['isLive'])) continue;
                $qty   = sanitize_int($item['qty']);
                $pid   = sanitize_int($item['id']);
                $price = sanitize_float($item['price']);
                $itemStmt->execute([$orderId, $pid, $qty, $price]);
                $stockStmt->execute([$qty, $pid, $qty]);
                if ($stockStmt->rowCount() === 0) throw new Exception("Insufficient stock for product #{$pid}");
            }
            $pdo->commit();
            // Invalidate product cache since stock changed
            cache_delete('products_all');
            security_log('ORDER_PLACED', "Order #{$orderId} by user #{$userId}");
            echo json_encode(['success' => true, 'orderId' => $orderId]);
        } catch (Exception $e) {
            $pdo->rollBack();
            security_log('ORDER_ERROR', $e->getMessage());
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // ─── PROTECTED: Get user orders ──────────────────────────────
    case 'get_orders':
        $userId = sanitize_int($_GET['userId'] ?? 0);
        if ($userId <= 0) { echo json_encode([]); break; }
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();
        foreach ($orders as &$order) {
            $itemStmt = $pdo->prepare("SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $itemStmt->execute([$order['id']]);
            $order['items'] = $itemStmt->fetchAll();
        }
        echo json_encode($orders);
        break;

    // ─── ADMIN: All orders ────────────────────────────────────────
    case 'get_all_orders':
        $stmt = $pdo->query("SELECT o.*, u.full_name AS customer_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
        $orders = $stmt->fetchAll();
        foreach ($orders as &$order) {
            $itemStmt = $pdo->prepare("SELECT oi.quantity, oi.price, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $itemStmt->execute([$order['id']]);
            $order['items'] = $itemStmt->fetchAll();
        }
        echo json_encode($orders);
        break;

    // ─── ADMIN: Update stock ─────────────────────────────────────
    case 'update_stock':
        $data  = get_json_body();
        require_fields($data, ['id', 'stock']);
        $id    = sanitize_int($data['id']);
        $stock = sanitize_int($data['stock']);
        if ($stock < 0) { echo json_encode(['success' => false, 'message' => 'Stock cannot be negative']); break; }
        $stmt  = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
        $stmt->execute([$stock, $id]);
        cache_delete('products_all'); // invalidate cache
        security_log('STOCK_UPDATE', "Product #{$id} set to {$stock}");
        echo json_encode(['success' => true]);
        break;

    // ─── ADMIN: Register partner ─────────────────────────────────
    case 'admin_register_partner':
        $data = get_json_body();
        require_fields($data, ['fullName', 'email', 'phone', 'password', 'role']);
        $allowed_roles = ['vendor', 'butcher'];
        if (!in_array($data['role'], $allowed_roles)) { echo json_encode(['success' => false, 'message' => 'Invalid role']); break; }
        $email    = sanitize_email($data['email']);
        $fullName = sanitize_string($data['fullName']);
        $phone    = sanitize_string($data['phone']);
        $role     = sanitize_string($data['role']);
        if (!$email) { echo json_encode(['success' => false, 'message' => 'Invalid email']); break; }
        try {
            $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$fullName, $email, $phone, $hash, $role]);
            security_log('PARTNER_REGISTERED', "{$role}: {$email}");
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
        }
        break;

    // ─── ADMIN: Get all partners ─────────────────────────────────
    case 'get_partners':
        $stmt = $pdo->query("SELECT id, full_name, email, phone, role, created_at FROM users WHERE role IN ('vendor','butcher') ORDER BY full_name ASC");
        echo json_encode($stmt->fetchAll());
        break;

    // ─── PUBLIC: Book a butcher ───────────────────────────────────
    case 'book_butcher':
        if (!rate_limit('book_butcher', 5, 300)) {
            http_response_code(429);
            echo json_encode(['success' => false, 'message' => 'Too many booking attempts. Please wait.']);
            break;
        }
        $data = get_json_body();
        require_fields($data, ['userId', 'animalType', 'location', 'date', 'time', 'totalQuote']);
        $allowed_animals = ['Cow', 'Goat', 'Camel'];
        if (!in_array($data['animalType'], $allowed_animals)) { echo json_encode(['success' => false, 'message' => 'Invalid animal type']); break; }
        $userId     = sanitize_int($data['userId']);
        $animalType = sanitize_string($data['animalType']);
        $location   = sanitize_string($data['location']);
        $date       = sanitize_string($data['date']);
        $time       = sanitize_string($data['time']);
        $quote      = sanitize_float($data['totalQuote']);
        $deposit    = sanitize_float($data['deposit'] ?? 0);
        try {
            $stmt = $pdo->prepare("INSERT INTO butcher_bookings (user_id, animal_type, location, scheduled_date, scheduled_time, total_quote, deposit_paid) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $animalType, $location, $date, $time, $quote, $deposit]);
            $bookingId = $pdo->lastInsertId();
            security_log('BUTCHER_BOOKED', "Booking #{$bookingId} by user #{$userId}");
            echo json_encode(['success' => true, 'bookingId' => $bookingId]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Unknown action']);
        break;
}

ob_end_flush();
?>

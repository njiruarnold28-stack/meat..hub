<?php
// Database connection configuration
$host = 'localhost';
$db_name = 'meat_hub_db';
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name");
    $pdo->exec("USE $db_name");
    
    // Check if tables exist, if not, create them (simplified approach)
    // In a real app, you'd run the database.sql once, but this helps for quick setup
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

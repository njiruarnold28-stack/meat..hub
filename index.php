<?php
require_once 'includes/security.php';
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Meat Hub Kenya | Premium Meat Delivery & Butcher Booking</title>
    
    <!-- External Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Assets -->
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="bg-gray-50">

<!-- Navigation -->
<nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center space-x-2">
                <i class="fas fa-drumstick-bite text-3xl text-orange-600"></i>
                <span class="text-2xl font-extrabold gradient-text">Meat Hub Kenya</span>
            </div>
            
            <div class="hidden md:flex space-x-8 items-center">
                <a href="#home" class="text-gray-700 hover:text-orange-600 font-medium" data-i18n="nav_home">Home</a>
                <a href="#products" class="text-gray-700 hover:text-orange-600 font-medium" data-i18n="nav_products">Fresh Cuts</a>
                <a href="#butcher-service" class="text-gray-700 hover:text-orange-600 font-medium" data-i18n="nav_hire">Hire Butcher</a>
                <a href="#live-animals" class="text-gray-700 hover:text-orange-600 font-medium" data-i18n="nav_live">Live Animals</a>
                
                <!-- Language Switcher -->
                <div class="relative group">
                    <button class="flex items-center space-x-1 text-gray-700 hover:text-orange-600 font-medium py-2">
                        <i class="fas fa-globe"></i>
                        <span id="currentLangDisplay">English</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div class="absolute right-0 mt-0 w-32 bg-white rounded-xl shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <button onclick="switchLanguage('en')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 rounded-t-xl border-b">English</button>
                        <button onclick="switchLanguage('sw')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 border-b">Kiswahili</button>
                        <button onclick="switchLanguage('fr')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 border-b">Français</button>
                        <button onclick="switchLanguage('de')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 border-b">Deutsch</button>
                        <button onclick="switchLanguage('es')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 border-b">Español</button>
                        <button onclick="switchLanguage('zh')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 border-b">中文</button>
                        <button onclick="switchLanguage('ar')" class="block w-full text-left px-4 py-2 hover:bg-orange-50 rounded-b-xl">Arabic</button>
                    </div>
                </div>

                <a href="javascript:void(0)" onclick="openCart()" class="text-gray-700 hover:text-orange-600 font-medium relative">
                    <i class="fas fa-shopping-cart"></i> <span data-i18n="nav_cart">Cart</span>
                    <span id="cartCountBadge" class="absolute -top-2 -right-4 bg-orange-600 text-white text-xs rounded-full px-1.5 py-0.5 hidden">0</span>
                </a>
                <a href="#orders" class="text-gray-700 hover:text-orange-600 font-medium" data-i18n="nav_orders">My Orders</a>
            </div>

            <div class="flex items-center space-x-4">
                <div id="navAuthButtons" class="flex space-x-2">
                    <button onclick="openAuthModal('login')" class="px-4 py-2 text-orange-600 border border-orange-600 rounded-full hover:bg-orange-600 hover:text-white transition">Login</button>
                    <button onclick="openAuthModal('signup')" class="px-4 py-2 btn-primary text-white rounded-full">Sign Up</button>
                </div>
                <div id="userMenu" class="hidden flex items-center space-x-3">
                    <span id="userNameDisplay" class="text-gray-700 font-medium"></span>
                    <button onclick="logout()" class="px-3 py-1 text-sm bg-gray-200 rounded-full hover:bg-gray-300">Logout</button>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="bg-gradient-to-r from-orange-50 to-amber-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-calendar-alt mr-2"></i> Schedule Delivery • Nairobi • Mombasa • Kisumu
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                    <span data-i18n="hero_title_1">Schedule</span> <span class="gradient-text" data-i18n="hero_title_2">Meat Delivery</span> <span data-i18n="hero_title_4">on Your Time</span>
                </h1>
                <p class="text-gray-600 text-lg mt-6" data-i18n="hero_desc">Choose your preferred date and time for premium meat delivery. Real-time availability, automated stock updates, and instant confirmation.</p>
                <div class="flex flex-wrap gap-4 mt-8">
                    <button onclick="scrollToSection('products')" class="btn-primary text-white px-8 py-3 rounded-full font-semibold shadow-lg" data-i18n="btn_order_now">Order Meat <i class="fas fa-arrow-right ml-2"></i></button>
                </div>
            </div>
            <div class="relative">
                <img src="assets/img/hero_meat_hub.jpg" alt="Meat Delivery" class="rounded-3xl shadow-2xl w-full object-cover h-[500px]">
                <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl p-4 shadow-xl">
                    <div class="flex items-center space-x-3"><i class="fas fa-calendar-check text-green-600 text-2xl"></i><div><p class="font-bold">Flexible Scheduling</p><p class="text-xs text-gray-500">Pick your preferred time</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="products" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-gray-900" data-i18n="section_cuts">Premium Meat Cuts</h2>
            <p class="text-gray-600 mt-2" data-i18n="section_cuts_desc">Select items, choose delivery date & time at checkout</p>
        </div>

        <div class="mb-10 max-w-4xl mx-auto">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="productSearch" oninput="filterProducts()" placeholder="Search for meat cuts..." class="w-full pl-12 pr-4 py-3 border rounded-2xl focus:ring-2 focus:ring-orange-500 bg-white">
                </div>
                <div class="flex overflow-x-auto pb-2 md:pb-0 space-x-2 no-scrollbar">
                    <button onclick="setCategory('All')" class="category-btn active px-6 py-2 rounded-full border bg-white hover:bg-orange-50 whitespace-nowrap">All</button>
                    <button onclick="setCategory('Beef')" class="category-btn px-6 py-2 rounded-full border bg-white hover:bg-orange-50 whitespace-nowrap">Beef</button>
                    <button onclick="setCategory('Goat')" class="category-btn px-6 py-2 rounded-full border bg-white hover:bg-orange-50 whitespace-nowrap">Goat</button>
                    <button onclick="setCategory('Chicken')" class="category-btn px-6 py-2 rounded-full border bg-white hover:bg-orange-50 whitespace-nowrap">Chicken</button>
                    <button onclick="setCategory('Pork')" class="category-btn px-6 py-2 rounded-full border bg-white hover:bg-orange-50 whitespace-nowrap">Pork</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="productsGrid"></div>
    </div>
</section>

<!-- Live Animals Section -->
<section id="live-animals" class="py-16 bg-gradient-to-br from-emerald-50 to-teal-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900" data-i18n="section_live">Live Animals</h2>
            <p class="text-gray-600 mt-2" data-i18n="section_live_desc">Buy live animal, schedule slaughter & delivery date</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
                <i class="fas fa-paw text-6xl text-orange-600 mb-3"></i>
                <h3 class="text-2xl font-bold">Small Goat/Sheep</h3>
                <p class="text-3xl font-bold text-orange-600 mt-2">KES 10,000</p>
                <button onclick="addLiveAnimalToCart('Small Goat/Sheep', 10000)" class="btn-primary text-white px-6 py-2 rounded-full mt-3" data-i18n="btn_add_cart">Add to Cart</button>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
                <i class="fas fa-paw text-6xl text-orange-600 mb-3"></i>
                <h3 class="text-2xl font-bold" data-i18n="animal_medium">Medium Goat/Sheep</h3>
                <p class="text-3xl font-bold text-orange-600 mt-2">KES 14,000</p>
                <button onclick="addLiveAnimalToCart('Medium Goat/Sheep', 14000)" class="btn-primary text-white px-6 py-2 rounded-full mt-3" data-i18n="btn_add_cart">Add to Cart</button>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
                <i class="fas fa-paw text-6xl text-orange-600 mb-3"></i>
                <h3 class="text-2xl font-bold" data-i18n="animal_large">Large Goat/Sheep</h3>
                <p class="text-3xl font-bold text-orange-600 mt-2">KES 16,000</p>
                <button onclick="addLiveAnimalToCart('Large Goat/Sheep', 16000)" class="btn-primary text-white px-6 py-2 rounded-full mt-3" data-i18n="btn_add_cart">Add to Cart</button>
            </div>
        </div>
    </div>
</section>

<!-- Butcher Service -->
<section id="butcher-service" class="py-16 bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold" data-i18n="section_butcher">Hire a Professional Butcher</h2>
            <p class="text-gray-300 mt-2" data-i18n="section_butcher_desc">Slaughter & processing at your location — choose your preferred date and time</p>
        </div>
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <div class="bg-white/10 backdrop-blur rounded-2xl p-6">
                    <h3 class="text-2xl font-bold mb-4">Butcher Service Fees</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-white/20 pb-2"><span>Cow</span><span class="font-bold">KES 5,000</span></div>
                        <div class="flex justify-between border-b border-white/20 pb-2"><span>Goat / Sheep</span><span class="font-bold">KES 1,800</span></div>
                        <div class="flex justify-between border-b border-white/20 pb-2"><span>Camel</span><span class="font-bold">KES 7,500</span></div>
                    </div>
                    <div class="mt-6 p-4 bg-orange-600 rounded-xl">
                        <p class="font-semibold">Travel Fee: <span id="travelFeeDisplay">KES 0</span></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 text-gray-900">
                <h3 class="text-2xl font-bold mb-4">Schedule Butcher Service</h3>
                <form id="butcherBookingForm" class="space-y-4">
                    <input type="text" id="butcherName" placeholder="Full name" class="w-full px-4 py-3 border rounded-xl" required>
                    <input type="tel" id="butcherPhone" placeholder="Phone number" class="w-full px-4 py-3 border rounded-xl" required>
                    <div id="map"></div>
                    <input type="text" id="butcherLocation" placeholder="Address or coordinates" class="w-full px-4 py-3 border rounded-xl" required>
                    <select id="animalType" class="w-full px-4 py-3 border rounded-xl" onchange="updateButcherQuote()" required>
                        <option value="">Select animal</option>
                        <option value="Cow">Cow - KES 5,000</option>
                        <option value="Goat">Goat - KES 1,800</option>
                        <option value="Camel">Camel - KES 7,500</option>
                    </select>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" id="butcherDate" placeholder="Date" class="w-full px-4 py-3 border rounded-xl bg-white" readonly>
                        <input type="text" id="butcherTime" placeholder="Time" class="w-full px-4 py-3 border rounded-xl bg-white" readonly>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-xl">
                        <p class="font-bold">Total Quote: KES <span id="dynamicQuote">0</span></p>
                    </div>
                    <button type="submit" class="w-full btn-primary text-white py-3 rounded-xl font-bold">Schedule Butcher <i class="fas fa-chevron-right ml-2"></i></button>
                    <input type="hidden" id="distanceKm" value="5">
                </form>
            </div>
        </div>
    </div>
</section>

<!-- My Orders Section -->
<section id="orders" class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-10 text-gray-900" data-i18n="nav_orders">My Orders</h2>
        <div id="ordersList" class="space-y-4"><p class="text-center text-gray-400 py-8">Login to see your orders.</p></div>
    </div>
</section>

<!-- Cart Modal -->
<div id="cartModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl max-w-2xl w-full mx-4 p-6 overflow-y-auto max-h-[90vh] shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold"><i class="fas fa-shopping-cart text-orange-600 mr-2"></i>Your Cart</h2>
            <button onclick="closeCart()" class="text-gray-400 hover:text-gray-700 text-2xl"><i class="fas fa-times"></i></button>
        </div>
        <div id="cartItemsList" class="space-y-3 mb-4"></div>
        <div class="border-t pt-4">
            <h3 class="font-bold mb-3"><i class="fas fa-calendar-alt text-orange-600 mr-2"></i>Schedule Delivery</h3>
            <div class="grid grid-cols-2 gap-3">
                <input type="text" id="deliveryDate" placeholder="Select date" class="w-full px-4 py-3 border rounded-xl bg-white" readonly>
                <input type="text" id="deliveryTime" placeholder="Select time" class="w-full px-4 py-3 border rounded-xl bg-white" readonly>
            </div>
        </div>
        <div class="border-t pt-4 mt-3 flex justify-between text-xl font-bold">
            <span>Total:</span><span class="text-orange-600">KES <span id="cartTotalAmount">0</span></span>
        </div>
        <button onclick="checkout()" class="w-full btn-primary text-white py-3 rounded-xl font-bold mt-4">
            <i class="fas fa-check-circle mr-2"></i>Confirm Order
        </button>
    </div>
</div>

<!-- Auth Modal -->
<div id="authModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl max-w-md w-full mx-4 p-8 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h2 id="authTitle" class="text-2xl font-bold">Login</h2>
            <button onclick="closeAuthModal()" class="text-gray-400 hover:text-gray-700 text-2xl"><i class="fas fa-times"></i></button>
        </div>
        <form id="authForm" class="space-y-4">
            <input type="text" id="authFullName" placeholder="Full name" class="w-full px-4 py-3 border rounded-xl hidden">
            <input type="email" id="authEmail" placeholder="Email address" class="w-full px-4 py-3 border rounded-xl" required>
            <input type="tel" id="authPhone" placeholder="Phone number" class="w-full px-4 py-3 border rounded-xl" required>
            <input type="password" id="authPassword" placeholder="Password (min 8 chars)" class="w-full px-4 py-3 border rounded-xl" required>
            <button type="submit" class="w-full btn-primary text-white py-3 rounded-xl font-bold">Continue</button>
        </form>
        <p class="text-center text-sm mt-4 text-gray-500">
            <button onclick="toggleAuthMode()" id="authToggleBtn" class="text-orange-600 font-semibold hover:underline">Create an account</button>
        </p>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="toast-message hidden"></div>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12 mt-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 border-b border-gray-800 pb-8 mb-8">
            <div>
                <div class="flex items-center space-x-2 mb-3">
                    <i class="fas fa-drumstick-bite text-2xl text-orange-500"></i>
                    <span class="text-xl font-bold">Meat Hub Kenya</span>
                </div>
                <p class="text-gray-400 text-sm">Kenya's premier platform for premium meat delivery and professional butcher services.</p>
            </div>
            <div>
                <h4 class="font-bold mb-4 text-sm uppercase tracking-wider text-gray-300">Services</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#products" class="hover:text-white transition">Premium Cuts</a></li>
                    <li><a href="#butcher-service" class="hover:text-white transition">Hire a Butcher</a></li>
                    <li><a href="#live-animals" class="hover:text-white transition">Live Animals</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-4 text-sm uppercase tracking-wider text-gray-300">Legal</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                    <li><a href="admin.php" class="hover:text-white transition">Admin Portal</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-4 text-sm uppercase tracking-wider text-gray-300">Status</h4>
                <div class="space-y-2">
                    <div class="bg-gray-800 rounded-xl p-3 flex justify-between items-center">
                        <span class="text-sm text-gray-300">Delivery</span>
                        <span class="text-xs text-green-400 font-bold flex items-center"><span class="w-2 h-2 bg-green-400 rounded-full mr-1 animate-pulse"></span>Active</span>
                    </div>
                    <div class="bg-gray-800 rounded-xl p-3 flex justify-between items-center">
                        <span class="text-sm text-gray-300">Kiamaiko Market</span>
                        <span class="text-xs text-green-400 font-bold flex items-center"><span class="w-2 h-2 bg-green-400 rounded-full mr-1 animate-pulse"></span>Open</span>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-center text-gray-500 text-sm">© 2026 Meat Hub Kenya. All rights reserved.</p>
    </div>
</footer>

<!-- Back to Top -->
<div id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to top"><i class="fas fa-chevron-up"></i></div>

<!-- Application Scripts (deferred) -->
<script src="assets/js/main.js" defer></script>

</body>
</html>

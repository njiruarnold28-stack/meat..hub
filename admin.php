<?php
require_once 'includes/security.php';
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meat Hub Admin | Professional Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

<!-- Top Navigation -->
<nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 h-20 flex items-center px-8 sticky top-0 z-50">
    <div class="flex items-center space-x-3 flex-1">
        <div class="bg-orange-600 p-2 rounded-xl">
            <i class="fas fa-drumstick-bite text-xl text-white"></i>
        </div>
        <span class="text-2xl font-extrabold gradient-text">Meat Hub Admin</span>
    </div>
    <div class="flex items-center space-x-6">
        <div class="flex flex-col items-end">
            <p class="font-bold text-sm text-slate-800">Admin Panel</p>
            <div class="flex items-center space-x-1">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <p class="text-[10px] uppercase tracking-wider font-bold text-green-500">System Live</p>
            </div>
        </div>
        <a href="index.php" class="group bg-slate-100 p-3 rounded-xl hover:bg-orange-600 transition-all duration-300">
            <i class="fas fa-arrow-right-from-bracket text-slate-600 group-hover:text-white"></i>
        </a>
    </div>
</nav>

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-72 bg-white border-r border-slate-100 p-6 sidebar hidden lg:block">
        <div class="space-y-3">
            <p class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-400 mb-4 px-4">Management</p>
            <button onclick="showSection('ordersSection')" class="sidebar-item active w-full flex items-center space-x-3 px-4 py-3 transition-all">
                <i class="fas fa-receipt text-lg"></i>
                <span class="font-semibold">Orders Overview</span>
            </button>
            <button onclick="showSection('inventorySection')" class="sidebar-item w-full flex items-center space-x-3 px-4 py-3 transition-all">
                <i class="fas fa-warehouse text-lg"></i>
                <span class="font-semibold">Inventory Manager</span>
            </button>
            <p class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-400 mt-8 mb-4 px-4">Insights</p>
            <button onclick="showSection('analyticsSection')" class="sidebar-item w-full flex items-center space-x-3 px-4 py-3 transition-all">
                <i class="fas fa-chart-pie text-lg"></i>
                <span class="font-semibold">Live Analytics</span>
            </button>
        </div>
        
        <div class="absolute bottom-10 left-6 right-6">
            <div class="bg-slate-900 rounded-2xl p-4 text-white">
                <p class="text-xs font-bold opacity-60">Database Status</p>
                <p class="text-sm font-bold mt-1">Healthy</p>
                <div class="w-full bg-white/10 h-1 rounded-full mt-3 overflow-hidden">
                    <div class="bg-orange-500 h-full w-[94%]"></div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-10 max-w-[1600px] mx-auto">
        
        <!-- Orders Section -->
        <section id="ordersSection" class="tab-content">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-900">Orders Overview</h2>
                    <p class="text-slate-500 text-sm mt-1">Monitor and manage real-time customer orders</p>
                </div>
                <button onclick="loadAllOrders()" class="btn-premium px-8 py-3 rounded-2xl font-bold flex items-center space-x-2">
                    <i class="fas fa-rotate mr-2"></i>
                    <span>Refresh Feed</span>
                </button>
            </div>

            <div class="card-premium overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="table-header">
                                <th class="px-8 py-5">Order ID</th>
                                <th class="px-8 py-5">Customer</th>
                                <th class="px-8 py-5">Order Details</th>
                                <th class="px-8 py-5">Grand Total</th>
                                <th class="px-8 py-5">Schedule</th>
                                <th class="px-8 py-5">Status</th>
                            </tr>
                        </thead>
                        <tbody id="allOrdersList" class="divide-y divide-slate-50">
                            <!-- JS Injection -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Inventory Section -->
        <section id="inventorySection" class="tab-content hidden">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-black text-slate-900">Inventory Manager</h2>
                    <p class="text-slate-500 text-sm mt-1">Manage stock levels and partner registrations</p>
                </div>
                <div class="flex space-x-2 bg-slate-200/50 p-1.5 rounded-2xl">
                    <button onclick="showTab('inventory')" id="btnTabStock" class="px-6 py-2.5 rounded-xl font-bold text-sm bg-white shadow-sm text-orange-600">Stock List</button>
                    <button onclick="showTab('partners')" id="btnTabPartners" class="px-6 py-2.5 rounded-xl font-bold text-sm text-slate-500 hover:text-slate-700 transition">Partners</button>
                </div>
            </div>

            <div id="inventoryTab" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="inventoryGrid"></div>
            </div>

            <div id="partnersTab" class="hidden space-y-8">
                <div class="grid lg:grid-cols-3 gap-8">
                    <div class="card-premium p-8 h-fit">
                        <h3 class="text-xl font-bold mb-6 flex items-center">
                            <i class="fas fa-user-plus text-orange-500 mr-3"></i>
                            Register Partner
                        </h3>
                        <form id="partnerForm" class="space-y-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Business Name</label>
                                <input type="text" id="pName" class="w-full px-4 py-3 border border-slate-100 bg-slate-50 rounded-xl mt-1 focus:ring-2 focus:ring-orange-500 outline-none transition" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Email</label>
                                    <input type="email" id="pEmail" class="w-full px-4 py-3 border border-slate-100 bg-slate-50 rounded-xl mt-1 outline-none focus:ring-2 focus:ring-orange-500 transition" required>
                                </div>
                                <div>
                                    <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Phone</label>
                                    <input type="tel" id="pPhone" class="w-full px-4 py-3 border border-slate-100 bg-slate-50 rounded-xl mt-1 outline-none focus:ring-2 focus:ring-orange-500 transition" required>
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Partner Role</label>
                                <select id="pRole" class="w-full px-4 py-3 border border-slate-100 bg-slate-50 rounded-xl mt-1 outline-none focus:ring-2 focus:ring-orange-500 transition" required>
                                    <option value="vendor">Vendor / Farm</option>
                                    <option value="butcher">Professional Butcher</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Secret Password</label>
                                <input type="password" id="pPassword" class="w-full px-4 py-3 border border-slate-100 bg-slate-50 rounded-xl mt-1 outline-none focus:ring-2 focus:ring-orange-500 transition" required>
                            </div>
                            <button type="submit" class="w-full btn-premium py-4 rounded-xl font-bold mt-4">Complete Registration</button>
                        </form>
                    </div>
                    <div class="card-premium p-8 lg:col-span-2">
                        <h3 class="text-xl font-bold mb-6 flex items-center">
                            <i class="fas fa-handshake text-orange-500 mr-3"></i>
                            Active Partners
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] uppercase font-black text-slate-400 border-b border-slate-50">
                                        <th class="py-4">Business</th>
                                        <th class="py-4">Type</th>
                                        <th class="py-4">Contact</th>
                                        <th class="py-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="partnersList" class="divide-y divide-slate-50"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Analytics Section -->
        <section id="analyticsSection" class="tab-content hidden">
            <h2 class="text-3xl font-black text-slate-900 mb-10">Live Analytics</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card-premium p-8 relative overflow-hidden group">
                    <div class="stat-icon bg-orange-100 text-orange-600 mb-6">
                        <i class="fas fa-sack-dollar text-xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Total Revenue</p>
                    <p class="text-4xl font-black mt-2">KES 1,240,000</p>
                    <p class="text-green-500 text-xs font-bold mt-4 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> +12% from last month
                    </p>
                    <div class="absolute -right-10 -bottom-10 opacity-5 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-money-bill-trend-up text-[160px]"></i>
                    </div>
                </div>
                <div class="card-premium p-8 relative overflow-hidden group">
                    <div class="stat-icon bg-blue-100 text-blue-600 mb-6">
                        <i class="fas fa-cart-shopping text-xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Gross Orders</p>
                    <p class="text-4xl font-black mt-2">3,482</p>
                    <p class="text-green-500 text-xs font-bold mt-4 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> +8.4% growth
                    </p>
                    <div class="absolute -right-10 -bottom-10 opacity-5 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-truck-fast text-[160px]"></i>
                    </div>
                </div>
                <div class="card-premium p-8 relative overflow-hidden group">
                    <div class="stat-icon bg-emerald-100 text-emerald-600 mb-6">
                        <i class="fas fa-user-tie text-xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Active Butchers</p>
                    <p class="text-4xl font-black mt-2">124</p>
                    <p class="text-slate-500 text-xs font-bold mt-4">Across 12 counties</p>
                    <div class="absolute -right-10 -bottom-10 opacity-5 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-users text-[160px]"></i>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

<!-- Admin Scripts -->
<script src="assets/js/admin.js"></script>

</body>
</html>

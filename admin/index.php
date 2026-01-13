<?php
session_start();
require("./config/db_connection.php");

if (!isset($_SESSION['adminId'])) {
    header("Location: login.php");
    exit();
}


?>




<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Admin - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        background: '#0a0a0a',
                        surface: '#171717',
                        border: '#262626',
                        accent: '#ededed',
                        muted: '#a3a3a3',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #050505;
            color: #d4d4d4;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #262626;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #404040;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Fade animation */
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="antialiased selection:bg-white/10 selection:text-white">



    <!-- DASHBOARD VIEW (Hidden by default) -->
    <div id="dashboard-view" class=" flex h-screen w-full overflow-hidden fade-in">
        <!-- Sidebar -->
        <aside class="hidden w-64 flex-col border-r border-border bg-background md:flex">
            <!-- Logo -->
            <div class="flex h-16 items-center border-b border-border px-6">
                <div class="flex items-center gap-2 text-white">
                    <div class="flex h-6 w-6 items-center justify-center rounded bg-white text-black">
                        <span class="font-bold text-xs tracking-tighter">NX</span>
                    </div>
                    <span class="font-medium tracking-tight text-sm">NEXUS ADMIN</span>
                </div>
            </div>

            <!-- Nav -->
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <p class="mb-2 px-3 text-xs font-medium text-neutral-500">Platform</p>
                <a href="#"
                    class="group flex items-center rounded-md bg-surface px-3 py-2 text-sm font-medium text-white ring-1 ring-inset ring-border transition-all hover:bg-neutral-800">
                    <iconify-icon icon="lucide:layout-dashboard" width="18" height="18" stroke-width="1.5"
                        class="mr-3 text-neutral-400 group-hover:text-white"></iconify-icon>
                    Dashboard
                </a>
                <a href="#"
                    class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:shopping-bag" width="18" height="18" stroke-width="1.5"
                        class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
                    Orders
                    <span class="ml-auto rounded-full bg-neutral-800 px-2 py-0.5 text-xs text-white">12</span>
                </a>
                <a href="product.php"
                    class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:package" width="18" height="18" stroke-width="1.5"
                        class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
                    Products
                </a>
                <a href="#"
                    class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:users" width="18" height="18" stroke-width="1.5"
                        class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
                    Customers
                </a>

                <p class="mb-2 mt-8 px-3 text-xs font-medium text-neutral-500">Settings</p>
                <a href="#"
                    class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:shield" width="18" height="18" stroke-width="1.5"
                        class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
                    Roles & Permissions
                </a>
                <a href="#"
                    class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:settings" width="18" height="18" stroke-width="1.5"
                        class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
                    General
                </a>
            </nav>

            <!-- User Profile Bottom -->
            <div class="border-t border-border p-4">
                <input type="hidden" name="adminId" value="<?= $_SESSION['adminId'] ?>">
                <div class="flex items-center gap-3">
                    <div
                        class="h-8 w-8 rounded-full bg-gradient-to-tr from-neutral-700 to-neutral-600 ring-1 ring-white/10">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-white">
                            <?= $_SESSION['adminName'] ?>
                        </span>
                        <span class="text-xs text-neutral-500">
                            <?= $_SESSION['adminEmail'] ?>
                        </span>
                    </div>
                    <a href="logout.php"
                        class="ml-auto flex items-center justify-center rounded text-neutral-500 hover:text-white"
                        title="Logout">
                        <iconify-icon icon="lucide:log-out" width="16" height="16" stroke-width="1.5">
                        </iconify-icon>
                    </a>

                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex flex-1 flex-col overflow-hidden bg-black">

            <!-- Header -->
            <header
                class="flex h-16 items-center justify-between border-b border-border bg-background/50 px-6 backdrop-blur-xl">
                <!-- Mobile Menu Button -->
                <button class="mr-4 text-neutral-400 md:hidden">
                    <iconify-icon icon="lucide:menu" width="24" height="24" stroke-width="1.5"></iconify-icon>
                </button>

                <!-- Search -->
                <div class="relative w-full max-w-sm">
                    <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-500"
                        width="16" stroke-width="1.5"></iconify-icon>
                    <input type="text" placeholder="Search orders, users..."
                        class="h-9 w-full rounded-md border border-border bg-surface pl-10 pr-4 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-0 transition-colors">
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-4">
                    <button class="relative text-neutral-400 hover:text-white transition-colors">
                        <iconify-icon icon="lucide:bell" width="20" height="20" stroke-width="1.5"></iconify-icon>
                        <span class="absolute right-0 top-0 h-2 w-2 rounded-full bg-red-500 ring-2 ring-black"></span>
                    </button>
                    <a href="#" class="hidden text-xs font-medium text-neutral-500 hover:text-white sm:block">Help &
                        Support</a>
                </div>
            </header>

            <!-- Content Scroll Area -->
            <div class="flex-1 overflow-y-auto p-6">

                <!-- Page Header -->
                <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h1 class="text-xl font-medium tracking-tight text-white">Dashboard Overview</h1>
                        <p class="text-sm text-neutral-500">Welcome back, here's what's happening today.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button
                            class="flex items-center gap-2 rounded-md border border-border bg-surface px-3 py-1.5 text-xs font-medium text-white hover:bg-neutral-800 transition-colors">
                            <iconify-icon icon="lucide:download" width="14" height="14"></iconify-icon>
                            Export
                        </button>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                    <!-- Stat Card 1 -->
                    <div class="rounded-lg border border-border bg-surface p-4 transition-all hover:border-neutral-700">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-neutral-500">Total Revenue</span>
                            <iconify-icon icon="lucide:dollar-sign" class="text-neutral-600" width="16"></iconify-icon>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl font-medium tracking-tight text-white">$45,231</span>
                            <span class="text-xs font-medium text-emerald-500 flex items-center">
                                +20.1%
                                <iconify-icon icon="lucide:trending-up" class="ml-1" width="12"></iconify-icon>
                            </span>
                        </div>
                    </div>
                    <!-- Stat Card 2 -->
                    <div class="rounded-lg border border-border bg-surface p-4 transition-all hover:border-neutral-700">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-neutral-500">Active Users</span>
                            <iconify-icon icon="lucide:users" class="text-neutral-600" width="16"></iconify-icon>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl font-medium tracking-tight text-white">2,350</span>
                            <span class="text-xs font-medium text-emerald-500 flex items-center">
                                +180.1%
                            </span>
                        </div>
                    </div>
                    <!-- Stat Card 3 -->
                    <div class="rounded-lg border border-border bg-surface p-4 transition-all hover:border-neutral-700">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-neutral-500">Sales</span>
                            <iconify-icon icon="lucide:credit-card" class="text-neutral-600" width="16"></iconify-icon>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl font-medium tracking-tight text-white">+12,234</span>
                            <span class="text-xs font-medium text-neutral-500 flex items-center">
                                +19%
                            </span>
                        </div>
                    </div>
                    <!-- Stat Card 4 -->
                    <div class="rounded-lg border border-border bg-surface p-4 transition-all hover:border-neutral-700">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-neutral-500">Active Now</span>
                            <iconify-icon icon="lucide:activity" class="text-neutral-600" width="16"></iconify-icon>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-2xl font-medium tracking-tight text-white">573</span>
                            <span class="text-xs font-medium text-emerald-500 flex items-center">
                                +201 since last hour
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    <!-- Manage Users / Recent Orders Section -->
                    <div class="rounded-lg border border-border bg-surface lg:col-span-2">
                        <div class="flex items-center justify-between border-b border-border p-4">
                            <h2 class="text-sm font-medium text-white">Recent Orders</h2>
                            <a href="#" class="text-xs text-neutral-500 hover:text-white">View all</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-neutral-900/50 text-xs font-medium uppercase text-neutral-500">
                                    <tr>
                                        <th class="px-4 py-3 tracking-wider">Order ID</th>
                                        <th class="px-4 py-3 tracking-wider">Customer</th>
                                        <th class="px-4 py-3 tracking-wider">Status</th>
                                        <th class="px-4 py-3 tracking-wider text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border text-neutral-300">
                                    <tr class="group hover:bg-white/5 transition-colors">
                                        <td class="whitespace-nowrap px-4 py-3 font-medium text-white">#ORD-001</td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="h-6 w-6 rounded-full bg-blue-500/20 text-blue-500 flex items-center justify-center text-[10px] font-bold">
                                                    JD</div>
                                                <span>John Doe</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <span
                                                class="inline-flex items-center rounded-full bg-emerald-500/10 px-2 py-0.5 text-xs font-medium text-emerald-500 ring-1 ring-inset ring-emerald-500/20">Paid</span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-neutral-400">$250.00</td>
                                    </tr>
                                    <tr class="group hover:bg-white/5 transition-colors">
                                        <td class="whitespace-nowrap px-4 py-3 font-medium text-white">#ORD-002</td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="h-6 w-6 rounded-full bg-purple-500/20 text-purple-500 flex items-center justify-center text-[10px] font-bold">
                                                    AS</div>
                                                <span>Alice Smith</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <span
                                                class="inline-flex items-center rounded-full bg-yellow-500/10 px-2 py-0.5 text-xs font-medium text-yellow-500 ring-1 ring-inset ring-yellow-500/20">Pending</span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-neutral-400">$120.50</td>
                                    </tr>
                                    <tr class="group hover:bg-white/5 transition-colors">
                                        <td class="whitespace-nowrap px-4 py-3 font-medium text-white">#ORD-003</td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="h-6 w-6 rounded-full bg-pink-500/20 text-pink-500 flex items-center justify-center text-[10px] font-bold">
                                                    RJ</div>
                                                <span>Robert Jr.</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <span
                                                class="inline-flex items-center rounded-full bg-neutral-800 px-2 py-0.5 text-xs font-medium text-neutral-400 ring-1 ring-inset ring-neutral-700">Processing</span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-neutral-400">$850.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Add Product Form -->
                    <div class="rounded-lg border border-border bg-surface">
                        <div class="border-b border-border p-4 flex justify-between items-center">
                            <h2 class="text-sm font-medium text-white">Add New Product</h2>
                            <span class="text-[10px] text-neutral-500 uppercase font-medium tracking-wider">Quick
                                Add</span>
                        </div>
                        <form class="p-4 space-y-4">
                            <!-- Product Name -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-medium text-neutral-400">Product Title</label>
                                <input type="text" placeholder="e.g. Ergonomic Chair"
                                    class="w-full rounded-md border border-border bg-background px-3 py-2 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-1 focus:ring-neutral-500 transition-all">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <!-- Price -->
                                <div class="space-y-1.5">
                                    <label class="text-xs font-medium text-neutral-400">Price ($)</label>
                                    <input type="number" placeholder="0.00"
                                        class="w-full rounded-md border border-border bg-background px-3 py-2 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-1 focus:ring-neutral-500 transition-all">
                                </div>
                                <!-- Category -->
                                <div class="space-y-1.5">
                                    <label class="text-xs font-medium text-neutral-400">Category</label>
                                    <div class="relative">
                                        <select
                                            class="w-full appearance-none rounded-md border border-border bg-background px-3 py-2 text-sm text-white focus:border-neutral-500 focus:outline-none focus:ring-1 focus:ring-neutral-500 transition-all">
                                            <option>Electronics</option>
                                            <option>Furniture</option>
                                            <option>Clothing</option>
                                        </select>
                                        <iconify-icon icon="lucide:chevron-down"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-500 pointer-events-none"
                                            width="14"></iconify-icon>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-medium text-neutral-400">Description</label>
                                <textarea rows="3"
                                    class="w-full resize-none rounded-md border border-border bg-background px-3 py-2 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-1 focus:ring-neutral-500 transition-all"></textarea>
                            </div>

                            <!-- Image Upload Placeholder -->
                            <div
                                class="relative flex w-full cursor-pointer flex-col items-center justify-center rounded-md border border-dashed border-neutral-700 bg-neutral-900/50 py-4 hover:bg-neutral-900 hover:border-neutral-600 transition-all">
                                <iconify-icon icon="lucide:image-plus" class="mb-1 text-neutral-500"
                                    width="20"></iconify-icon>
                                <p class="text-[10px] text-neutral-400">Upload Image</p>
                            </div>

                            <div class="pt-2">
                                <button type="button"
                                    class="flex w-full items-center justify-center gap-2 rounded-md bg-white py-2 text-sm font-medium text-black hover:bg-neutral-200 transition-colors shadow-[0_0_15px_rgba(255,255,255,0.1)]">
                                    <iconify-icon icon="lucide:plus" width="16"></iconify-icon>
                                    Add Product
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

                <!-- User Management Section (Bottom) -->
                <div class="mt-6 rounded-lg border border-border bg-surface">
                    <div class="flex items-center justify-between border-b border-border p-4">
                        <h2 class="text-sm font-medium text-white">Manage Users</h2>
                        <div class="flex gap-2">
                            <div class="relative">
                                <input type="text" placeholder="Filter users..."
                                    class="h-7 w-48 rounded border border-border bg-background px-2 text-xs text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none">
                            </div>
                            <button
                                class="h-7 rounded border border-border bg-background px-2 text-xs text-neutral-400 hover:text-white hover:border-neutral-600">
                                <iconify-icon icon="lucide:filter" width="12"></iconify-icon>
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <!-- User Card 1 -->
                            <div
                                class="flex flex-col justify-between rounded-md border border-border bg-background p-4 hover:border-neutral-700 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="relative h-10 w-10 overflow-hidden rounded-full bg-neutral-800">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+Wilson&background=262626&color=fff"
                                            alt="" class="h-full w-full object-cover opacity-80">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-white">Sarah Wilson</span>
                                        <span class="text-xs text-neutral-500">Editor</span>
                                    </div>
                                </div>
                                <!-- Action Buttons -->
                                <div class="mt-4 flex gap-2 border-t border-border pt-3">
                                    <button
                                        class="flex flex-1 items-center justify-center gap-2 rounded bg-neutral-900 py-1.5 text-xs font-medium text-neutral-400 hover:bg-neutral-800 hover:text-white transition-colors">
                                        <iconify-icon icon="lucide:edit-2" width="12"></iconify-icon>
                                        Update
                                    </button>
                                    <button
                                        class="flex flex-1 items-center justify-center gap-2 rounded bg-red-500/10 py-1.5 text-xs font-medium text-red-500 hover:bg-red-500/20 transition-colors">
                                        <iconify-icon icon="lucide:trash-2" width="12"></iconify-icon>
                                        Delete
                                    </button>
                                </div>
                            </div>
                            <!-- User Card 2 -->
                            <div
                                class="flex flex-col justify-between rounded-md border border-border bg-background p-4 hover:border-neutral-700 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="relative h-10 w-10 overflow-hidden rounded-full bg-neutral-800">
                                        <img src="https://ui-avatars.com/api/?name=Mike+Ross&background=262626&color=fff"
                                            alt="" class="h-full w-full object-cover opacity-80">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-white">Mike Ross</span>
                                        <span class="text-xs text-neutral-500">Admin</span>
                                    </div>
                                </div>
                                <!-- Action Buttons -->
                                <div class="mt-4 flex gap-2 border-t border-border pt-3">
                                    <button
                                        class="flex flex-1 items-center justify-center gap-2 rounded bg-neutral-900 py-1.5 text-xs font-medium text-neutral-400 hover:bg-neutral-800 hover:text-white transition-colors">
                                        <iconify-icon icon="lucide:edit-2" width="12"></iconify-icon>
                                        Update
                                    </button>
                                    <button
                                        class="flex flex-1 items-center justify-center gap-2 rounded bg-red-500/10 py-1.5 text-xs font-medium text-red-500 hover:bg-red-500/20 transition-colors">
                                        <iconify-icon icon="lucide:trash-2" width="12"></iconify-icon>
                                        Delete
                                    </button>
                                </div>
                            </div>
                            <!-- User Card 3 -->
                            <div
                                class="flex flex-col justify-between rounded-md border border-border bg-background p-4 hover:border-neutral-700 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="relative h-10 w-10 overflow-hidden rounded-full bg-neutral-800">
                                        <img src="https://ui-avatars.com/api/?name=Jessica+P&background=262626&color=fff"
                                            alt="" class="h-full w-full object-cover opacity-80">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-white">Jessica P.</span>
                                        <span class="text-xs text-neutral-500">Viewer</span>
                                    </div>
                                </div>
                                <!-- Action Buttons -->
                                <div class="mt-4 flex gap-2 border-t border-border pt-3">
                                    <button
                                        class="flex flex-1 items-center justify-center gap-2 rounded bg-neutral-900 py-1.5 text-xs font-medium text-neutral-400 hover:bg-neutral-800 hover:text-white transition-colors">
                                        <iconify-icon icon="lucide:edit-2" width="12"></iconify-icon>
                                        Update
                                    </button>
                                    <button
                                        class="flex flex-1 items-center justify-center gap-2 rounded bg-red-500/10 py-1.5 text-xs font-medium text-red-500 hover:bg-red-500/20 transition-colors">
                                        <iconify-icon icon="lucide:trash-2" width="12"></iconify-icon>
                                        Delete
                                    </button>
                                </div>
                            </div>
                            <!-- Add User Button -->
                            <button
                                class="flex h-full min-h-[140px] flex-col items-center justify-center gap-3 rounded-md border border-dashed border-neutral-800 bg-transparent p-4 text-sm text-neutral-500 hover:border-neutral-600 hover:text-neutral-300 transition-all">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-neutral-900">
                                    <iconify-icon icon="lucide:plus" width="20"></iconify-icon>
                                </div>
                                <span class="font-medium">Add New User</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="mt-8 border-t border-border py-6 text-center text-xs text-neutral-600">
                    <p>&copy; 2023 Nexus Admin Panel. All rights reserved.</p>
                </footer>

            </div>
        </main>
    </div>


</body>

</html>
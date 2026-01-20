<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Custom thin scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background-color: #e5e5e5;
            border-radius: 20px;
        }
    </style>
</head>

<body class="bg-white text-neutral-900 min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="w-full border-b border-neutral-100 sticky top-0 bg-white/80 backdrop-blur-md z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#" class="text-xl tracking-tighter font-semibold">ATELIER.</a>
            <div class="flex items-center gap-6">
                <a href="#"
                    class="text-sm font-medium text-neutral-500 hover:text-neutral-900 transition-colors">Shop</a>
                <a href="#"
                    class="text-sm font-medium text-neutral-500 hover:text-neutral-900 transition-colors">Account</a>
                <button class="relative text-neutral-900">
                    <iconify-icon icon="solar:bag-3-linear" width="22" stroke-width="1.5"></iconify-icon>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow w-full max-w-6xl mx-auto px-6 py-12 lg:py-20">

        <!-- Header Section -->
        <div class="flex flex-col items-center text-center mb-16 max-w-2xl mx-auto animate-fade-in-up">
            <div
                class="w-16 h-16 rounded-full bg-green-50 text-green-600 flex items-center justify-center mb-6 ring-1 ring-green-100">
                <iconify-icon icon="solar:check-circle-linear" width="32" stroke-width="1.5"></iconify-icon>
            </div>
            <h1 class="text-3xl lg:text-4xl font-medium tracking-tight text-neutral-900 mb-4">Order successfully placed
            </h1>
            <p class="text-neutral-500 text-lg font-normal leading-relaxed">
                Thank you for your purchase. We've received your order <span
                    class="text-neutral-900 font-medium">#AT-9420</span> and sent a confirmation email to <span
                    class="text-neutral-900 font-medium">alex@example.com</span>.
            </p>
            <div class="mt-8 flex gap-4">
                <button
                    class="bg-neutral-900 hover:bg-neutral-800 text-white px-6 py-3 rounded-md text-sm font-medium transition-all shadow-sm hover:shadow flex items-center gap-2">
                    View Order Details
                </button>
                <button
                    class="bg-white hover:bg-neutral-50 text-neutral-900 border border-neutral-200 px-6 py-3 rounded-md text-sm font-medium transition-all flex items-center gap-2">
                    Continue Shopping
                    <iconify-icon icon="solar:arrow-right-linear" width="16" stroke-width="1.5"></iconify-icon>
                </button>
            </div>
        </div>

        <!-- Order Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

            <!-- Left Column: Order Timeline & Details -->
            <div class="lg:col-span-7 space-y-10">

                <!-- Timeline -->
                <div class="border border-neutral-100 rounded-xl p-6 lg:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.04)]">
                    <h3 class="text-lg font-medium tracking-tight mb-6 flex items-center gap-2">
                        <iconify-icon icon="solar:box-linear" width="20" stroke-width="1.5"
                            class="text-neutral-400"></iconify-icon>
                        Order Status
                    </h3>
                    <div class="relative">
                        <!-- Connecting Line -->
                        <div class="absolute left-[15px] top-8 bottom-4 w-[1px] bg-neutral-100"></div>

                        <!-- Step 1 -->
                        <div class="relative flex gap-6 pb-8">
                            <div
                                class="relative z-10 w-8 h-8 rounded-full bg-neutral-900 text-white flex items-center justify-center shadow-sm">
                                <iconify-icon icon="solar:check-read-linear" width="16"
                                    stroke-width="1.5"></iconify-icon>
                            </div>
                            <div class="pt-1">
                                <p class="text-sm font-medium text-neutral-900">Order Confirmed</p>
                                <p class="text-xs text-neutral-500 mt-1">Oct 24, 2:30 PM</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative flex gap-6 pb-8">
                            <div
                                class="relative z-10 w-8 h-8 rounded-full bg-white border border-neutral-900 text-neutral-900 flex items-center justify-center shadow-sm">
                                <div class="w-2 h-2 bg-neutral-900 rounded-full animate-pulse"></div>
                            </div>
                            <div class="pt-1">
                                <p class="text-sm font-medium text-neutral-900">Processing</p>
                                <p class="text-xs text-neutral-500 mt-1">Estimated ship date: Oct 25</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative flex gap-6">
                            <div
                                class="relative z-10 w-8 h-8 rounded-full bg-white border border-neutral-200 text-neutral-300 flex items-center justify-center">
                                <iconify-icon icon="solar:delivery-linear" width="16" stroke-width="1.5"></iconify-icon>
                            </div>
                            <div class="pt-1">
                                <p class="text-sm font-medium text-neutral-400">Out for Delivery</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Delivery Address -->
                    <div class="border border-neutral-100 rounded-xl p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] h-full">
                        <h3 class="text-sm font-medium text-neutral-400 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:map-point-linear" width="16" stroke-width="1.5"></iconify-icon>
                            Shipping Address
                        </h3>
                        <p class="text-sm font-medium text-neutral-900">Alex Morgan</p>
                        <p class="text-sm text-neutral-500 mt-1 leading-relaxed">
                            142 Lafayette Street<br>
                            Floor 4, Suite 100<br>
                            New York, NY 10013<br>
                            United States
                        </p>
                    </div>

                    <!-- Payment Info -->
                    <div class="border border-neutral-100 rounded-xl p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] h-full">
                        <h3 class="text-sm font-medium text-neutral-400 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:card-linear" width="16" stroke-width="1.5"></iconify-icon>
                            Payment Method
                        </h3>
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-10 h-6 bg-neutral-100 rounded flex items-center justify-center border border-neutral-200">
                                <span class="font-bold text-[10px] tracking-widest text-neutral-600">VISA</span>
                            </div>
                            <p class="text-sm font-medium text-neutral-900">•••• 4242</p>
                        </div>
                        <p class="text-sm text-neutral-500">Exp. 12/28</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:col-span-5">
                <div class="bg-neutral-50/50 border border-neutral-100 rounded-xl p-6 lg:p-8 sticky top-24">
                    <h3 class="text-lg font-medium tracking-tight mb-6">Order Summary</h3>

                    <!-- Item 1 -->
                    <div class="flex gap-4 mb-6">
                        <div class="w-20 h-24 bg-neutral-200 rounded-md overflow-hidden relative group">
                            <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80"
                                alt="Clothes" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 flex flex-col justify-between py-1">
                            <div>
                                <div class="flex justify-between items-start">
                                    <p class="text-sm font-medium text-neutral-900">Merino Wool Cardigan</p>
                                    <p class="text-sm font-medium text-neutral-900">$180.00</p>
                                </div>
                                <p class="text-xs text-neutral-500 mt-1">Stone Grey / Medium</p>
                            </div>
                            <p class="text-xs text-neutral-400">Qty 1</p>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="flex gap-4 mb-6">
                        <div class="w-20 h-24 bg-neutral-200 rounded-md overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80"
                                alt="Clothes" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 flex flex-col justify-between py-1">
                            <div>
                                <div class="flex justify-between items-start">
                                    <p class="text-sm font-medium text-neutral-900">Pleated Wide Trousers</p>
                                    <p class="text-sm font-medium text-neutral-900">$210.00</p>
                                </div>
                                <p class="text-xs text-neutral-500 mt-1">Charcoal / 32</p>
                            </div>
                            <p class="text-xs text-neutral-400">Qty 1</p>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-neutral-200 my-6"></div>

                    <!-- Cost Breakdown -->
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-500">Subtotal</span>
                            <span class="text-neutral-900 font-medium">$390.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-500">Shipping</span>
                            <span class="text-neutral-900 font-medium">Free</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-500">Taxes</span>
                            <span class="text-neutral-900 font-medium">$35.10</span>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-neutral-200 my-6"></div>

                    <!-- Total -->
                    <div class="flex justify-between items-center">
                        <span class="text-base font-medium text-neutral-900">Total</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-xs text-neutral-500 font-normal">USD</span>
                            <span class="text-xl font-semibold tracking-tight text-neutral-900">$425.10</span>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="mt-8">
                        <a href="#"
                            class="block w-full text-center text-sm text-neutral-500 hover:text-neutral-900 transition-colors underline decoration-neutral-300 underline-offset-4">
                            Download Invoice
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <!-- Recommended / Cross-sell (Optional but nice for layout) -->
        <div class="mt-24 pt-12 border-t border-neutral-100">
            <h2 class="text-xl font-medium tracking-tight mb-8">You might also like</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Rec 1 -->
                <div class="group cursor-pointer">
                    <div class="aspect-[3/4] bg-neutral-100 rounded-lg mb-4 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                            alt="Rec"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <h3 class="text-sm font-medium text-neutral-900">Essential Tee</h3>
                    <p class="text-xs text-neutral-500 mt-1">$45.00</p>
                </div>
                <!-- Rec 2 -->
                <div class="group cursor-pointer">
                    <div class="aspect-[3/4] bg-neutral-100 rounded-lg mb-4 overflow-hidden relative">
                        <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/917d6f93-fb36-439a-8c48-884b67b35381_1600w.jpg"
                            alt="Rec"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <h3 class="text-sm font-medium text-neutral-900">Oxford Shirt</h3>
                    <p class="text-xs text-neutral-500 mt-1">$120.00</p>
                </div>
                <!-- Rec 3 -->
                <div class="group cursor-pointer">
                    <div class="aspect-[3/4] bg-neutral-100 rounded-lg mb-4 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1595341888016-a392ef81b7de?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                            alt="Rec"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <h3 class="text-sm font-medium text-neutral-900">Derby Shoes</h3>
                    <p class="text-xs text-neutral-500 mt-1">$280.00</p>
                </div>
                <!-- Rec 4 -->
                <div class="group cursor-pointer">
                    <div class="aspect-[3/4] bg-neutral-100 rounded-lg mb-4 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1618354691373-d851c5c3a990?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                            alt="Rec"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <h3 class="text-sm font-medium text-neutral-900">Silk Scarf</h3>
                    <p class="text-xs text-neutral-500 mt-1">$85.00</p>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-neutral-50 border-t border-neutral-200 mt-auto py-12">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <span class="text-lg tracking-tighter font-semibold">ATELIER.</span>
                <p class="text-sm text-neutral-500 mt-4 max-w-xs">
                    Elevating everyday essentials with premium materials and timeless design.
                </p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-neutral-900 mb-4">Support</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-neutral-500 hover:text-neutral-900">Order Status</a></li>
                    <li><a href="#" class="text-sm text-neutral-500 hover:text-neutral-900">Returns</a></li>
                    <li><a href="#" class="text-sm text-neutral-500 hover:text-neutral-900">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-medium text-neutral-900 mb-4">Company</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-neutral-500 hover:text-neutral-900">About</a></li>
                    <li><a href="#" class="text-sm text-neutral-500 hover:text-neutral-900">Sustainability</a></li>
                    <li><a href="#" class="text-sm text-neutral-500 hover:text-neutral-900">Contact</a></li>
                </ul>
            </div>
        </div>
        <div
            class="max-w-6xl mx-auto px-6 mt-12 pt-8 border-t border-neutral-200 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-neutral-400">© 2023 Atelier Clothing Co. All rights reserved.</p>
            <div class="flex gap-4">
                <iconify-icon icon="solar:brand-instagram-linear"
                    class="text-neutral-400 hover:text-neutral-900 transition-colors" width="20"></iconify-icon>
                <iconify-icon icon="solar:brand-twitter-linear"
                    class="text-neutral-400 hover:text-neutral-900 transition-colors" width="20"></iconify-icon>
            </div>
        </div>
    </footer>

</body>

</html>
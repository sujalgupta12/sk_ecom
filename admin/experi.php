<html lang="en" class="scroll-smooth"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Bag - SSSK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
    
    
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e4e4e7; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #d4d4d8; }

        /* Custom Checkbox */
        .custom-checkbox input:checked + div {
            background-color: #18181b;
            border-color: #18181b;
        }
        .custom-checkbox input:checked + div svg {
            display: block;
        }
    </style>
</head>

<body class="bg-white text-zinc-900 selection:bg-zinc-100 selection:text-zinc-900 flex flex-col min-h-screen">

    <!-- Navbar (Consistent with Index) -->
    <nav class="fixed top-0 w-full z-40 bg-white/80 backdrop-blur-md border-b border-zinc-100 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <button class="md:hidden p-2 text-zinc-500 hover:text-zinc-900">
                <span class="iconify" data-icon="lucide:menu" data-width="20" data-stroke-width="1.5"></span>
            </button>

            <a href="index.php" class="text-lg font-semibold tracking-tighter uppercase z-50">
                SSSK <span class="text-zinc-400">E-Commerce</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-zinc-500">
                <a href="index.php#new" class="hover:text-zinc-900 transition-colors">New Arrivals</a>
                <a href="index.php#men" class="hover:text-zinc-900 transition-colors">Men</a>
                <a href="index.php#women" class="hover:text-zinc-900 transition-colors">Women</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="index.php" class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors">
                    <span class="iconify" data-icon="lucide:search" data-width="20" data-stroke-width="1.5"></span>
                </a>
                <a href="#" class="relative p-2 text-zinc-900">
                    <span class="iconify" data-icon="lucide:shopping-bag" data-width="20" data-stroke-width="1.5"></span>
                    <span class="absolute top-1 right-0 flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-zinc-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-zinc-900"></span>
                    </span>
                </a>
                <a href="index.php" class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors">
                    <span class="iconify" data-icon="lucide:user" data-width="20" data-stroke-width="1.5"></span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-24 pb-16 px-6">
        <div class="max-w-7xl mx-auto">
            
            <header class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-medium tracking-tight text-zinc-900">Shopping Bag</h1>
                    <p class="text-sm text-zinc-500 mt-2">
                        <span class="text-zinc-900 font-medium"><!--?= count($cartItems) ?--> items</span> in your bag
                    </p>
                </div>
                <a href="index.php" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 flex items-center gap-2 transition-colors">
                    <span class="iconify" data-icon="lucide:arrow-left" data-width="16" data-stroke-width="1.5"></span>
                    Continue Shopping
                </a>
            </header>

            <!--?php if (empty($cartItems)): ?-->
                <!-- Empty State -->
                <div class="py-20 text-center border border-dashed border-zinc-200 rounded-lg bg-zinc-50/50">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-zinc-100 mb-4">
                        <span class="iconify text-zinc-400" data-icon="lucide:shopping-bag" data-width="24" data-stroke-width="1.5"></span>
                    </div>
                    <h3 class="text-lg font-medium text-zinc-900 mb-1">Your bag is empty</h3>
                    <p class="text-sm text-zinc-500 mb-6">Looks like you haven't added anything yet.</p>
                    <a href="index.php" class="inline-flex items-center justify-center bg-zinc-900 text-white px-6 py-2.5 rounded text-sm font-medium hover:bg-zinc-800 transition-colors">
                        Start Shopping
                    </a>
                </div>
            <!--?php else: ?-->

                <div class="flex flex-col lg:flex-row gap-12">
                    
                    <!-- Cart Items List (Left Column) -->
                    <div class="w-full lg:w-2/3">
                        <div class="border-t border-zinc-100">
                            <!--?php foreach ($cartItems as $item): ?-->
                                <div class="group flex gap-6 py-8 border-b border-zinc-100 transition-colors hover:bg-zinc-50/30 -mx-4 px-4 rounded-md">
                                    <!-- Product Image -->
                                    <div class="w-24 h-32 flex-shrink-0 bg-zinc-100 rounded-sm overflow-hidden relative">
                                        <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/917d6f93-fb36-439a-8c48-884b67b35381_1600w.jpg'img'] ?&gt;" alt="&lt;?= $item['name'] ?&gt;" class="w-full h-full object-cover">
                                    </div>

                                    <!-- Details -->
                                    <div class="flex-1 flex flex-col justify-between">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="text-base font-medium text-zinc-900 tracking-tight">
                                                    <!--?= $item['name'] ?-->
                                                </h3>
                                                <p class="text-sm text-zinc-500 mt-1"><!--?= $item['color'] ?--></p>
                                            </div>
                                            <p class="text-sm font-medium text-zinc-900">
                                                $<!--?= number_format($item['price'], 2) ?-->
                                            </p>
                                        </div>

                                        <div class="flex justify-between items-end mt-4">
                                            <!-- Quantity -->
                                            <div class="flex items-center border border-zinc-200 rounded w-28 bg-white">
                                                <button class="px-3 py-1.5 text-zinc-400 hover:text-zinc-900 transition-colors" onclick="alert('Update Quantity Logic')">
                                                    <span class="iconify" data-icon="lucide:minus" data-width="14"></span>
                                                </button>
                                                <input type="text" value="&lt;?= $item['quantity'] ?&gt;" class="w-full text-center text-sm font-medium text-zinc-900 focus:outline-none bg-transparent p-0 border-none" readonly="">
                                                <button class="px-3 py-1.5 text-zinc-400 hover:text-zinc-900 transition-colors" onclick="alert('Update Quantity Logic')">
                                                    <span class="iconify" data-icon="lucide:plus" data-width="14"></span>
                                                </button>
                                            </div>

                                            <!-- Actions -->
                                            <button class="text-xs font-medium text-zinc-400 hover:text-red-600 transition-colors flex items-center gap-1.5 underline decoration-zinc-200 underline-offset-2">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <!--?php endforeach; ?-->
                        </div>
                    </div>

                    <!-- Order Summary (Right Column) -->
                    <div class="w-full lg:w-1/3">
                        <div class="bg-zinc-50 rounded-lg p-6 lg:p-8 sticky top-24 border border-zinc-100">
                            <h2 class="text-lg font-medium tracking-tight text-zinc-900 mb-6">Order Summary</h2>

                            <!-- Calculations -->
                            <div class="space-y-4 border-b border-zinc-200 pb-6">
                                <div class="flex justify-between text-sm">
                                    <span class="text-zinc-500">Subtotal</span>
                                    <span class="font-medium text-zinc-900">$<!--?= number_format($subtotal, 2) ?--></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-zinc-500">Shipping Estimate</span>
                                    <span class="text-zinc-900"><!--?= $shipping == 0 ? 'Calculated at checkout' : '$'.number_format($shipping, 2) ?--></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-zinc-500">Tax Estimate</span>
                                    <span class="text-zinc-900">Calculated at checkout</span>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="flex justify-between items-baseline pt-6 mb-8">
                                <span class="text-base font-medium text-zinc-900">Total</span>
                                <span class="text-xl font-semibold tracking-tight text-zinc-900">$<!--?= number_format($total, 2) ?--></span>
                            </div>

                            <!-- Additional Options -->
                            <div class="mb-8">
                                <label class="custom-checkbox flex items-start gap-3 cursor-pointer group">
                                    <div class="relative">
                                        <input type="checkbox" class="sr-only">
                                        <div class="w-5 h-5 border border-zinc-300 rounded bg-white transition-all flex items-center justify-center group-hover:border-zinc-400">
                                            <span class="iconify text-white hidden" data-icon="lucide:check" data-width="12" data-stroke-width="3"></span>
                                        </div>
                                    </div>
                                    <div class="text-sm select-none">
                                        <span class="font-medium text-zinc-900 block">This is a gift</span>
                                        <span class="text-zinc-500 text-xs">Include a personal message</span>
                                    </div>
                                </label>
                            </div>

                            <!-- Checkout Btn -->
                            <button class="w-full bg-zinc-900 text-white h-12 rounded text-sm font-medium hover:bg-zinc-800 transition-all flex items-center justify-center gap-2 shadow-sm mb-4">
                                Checkout
                                <span class="iconify" data-icon="lucide:arrow-right" data-width="16" data-stroke-width="1.5"></span>
                            </button>

                            <!-- Trust Badges -->
                            <div class="flex justify-center gap-4 text-zinc-400 opacity-60 grayscale">
                                <span class="iconify" data-icon="logos:visa" data-width="24"></span>
                                <span class="iconify" data-icon="logos:mastercard" data-width="24"></span>
                                <span class="iconify" data-icon="logos:paypal" data-width="20"></span>
                            </div>

                            <!-- Promo Code -->
                            <div class="mt-8 pt-6 border-t border-zinc-200">
                                <details class="group">
                                    <summary class="flex justify-between items-center cursor-pointer list-none text-sm font-medium text-zinc-900">
                                        <span>Have a promo code?</span>
                                        <span class="iconify text-zinc-400 transition-transform group-open:rotate-180" data-icon="lucide:chevron-down" data-width="16"></span>
                                    </summary>
                                    <div class="pt-4 flex gap-2">
                                        <input type="text" placeholder="Promo code" class="flex-1 bg-white border border-zinc-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all">
                                        <button class="bg-zinc-100 text-zinc-900 px-4 rounded text-sm font-medium hover:bg-zinc-200 transition-colors border border-zinc-200">Apply</button>
                                    </div>
                                </details>
                            </div>

                        </div>
                    </div>
                </div>

            <!--?php endif; ?-->
        </div>
    </main>

    <!-- Footer (Consistent with Index) -->
    <footer class="bg-white border-t border-zinc-100 pt-16 pb-8 mt-auto">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="col-span-1 md:col-span-1">
                <a href="#" class="text-sm font-semibold tracking-tighter uppercase block mb-4">SSSK E-Commerce</a>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Designed for the contemporary aesthete. Quality, simplicity, and functionality in every stitch.
                </p>
            </div>
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-900 mb-4">Shop</h4>
                <ul class="space-y-2 text-sm text-zinc-500">
                    <li><a href="#" class="hover:text-zinc-900">New Arrivals</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Apparel</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-900 mb-4">Support</h4>
                <ul class="space-y-2 text-sm text-zinc-500">
                    <li><a href="#" class="hover:text-zinc-900">Shipping &amp; Returns</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-900 mb-4">Legal</h4>
                <ul class="space-y-2 text-sm text-zinc-500">
                    <li><a href="#" class="hover:text-zinc-900">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 border-t border-zinc-100 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-zinc-400">
            <p>© 2024 SSSK E-Commerce. All rights reserved.</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <span class="iconify hover:text-zinc-900 cursor-pointer transition-colors" data-icon="lucide:instagram" data-width="16"></span>
                <span class="iconify hover:text-zinc-900 cursor-pointer transition-colors" data-icon="lucide:twitter" data-width="16"></span>
            </div>
        </div>
    </footer>

    <!-- Scroll behavior script -->
    <script>
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-sm');
                nav.classList.replace('bg-white/80', 'bg-white/95');
            } else {
                nav.classList.remove('shadow-sm');
                nav.classList.replace('bg-white/95', 'bg-white/80');
            }
        });
    </script>

</body></html>
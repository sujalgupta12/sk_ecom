<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Hide scrollbar for chrome/safari/opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-zinc-50 text-zinc-900 min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-zinc-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-2">
                    <span class="text-lg font-semibold tracking-tighter uppercase">ATELIER</span>
                </div>

                <!-- Right Nav -->
                <div class="flex items-center gap-6">
                    <a href="#" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 transition-colors">Help</a>
                    <div class="flex items-center gap-2">
                        <span class="iconify text-zinc-900" data-icon="lucide:shopping-bag" data-width="20"
                            data-height="20" data-stroke-width="1.5"></span>
                        <span class="bg-zinc-900 text-white text-[10px] font-medium px-1.5 py-0.5 rounded-full">3</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between mb-10 gap-4">
            <h1 class="text-3xl font-medium tracking-tight text-zinc-900">Shopping Bag</h1>
            <p class="text-sm text-zinc-500">
                <span class="text-zinc-900 font-medium">3 items</span> in your bag
            </p>
        </div>

        <div class="lg:grid lg:grid-cols-12 lg:gap-12 lg:items-start">

            <!-- Cart Items List -->
            <div class="lg:col-span-8">
                <!-- Free Shipping Progress -->
                <div class="bg-white rounded-xl p-4 border border-zinc-200 mb-6 flex items-center gap-4 shadow-sm">
                    <div class="bg-zinc-100 p-2 rounded-full">
                        <span class="iconify text-zinc-900" data-icon="lucide:truck" data-width="20" data-height="20"
                            data-stroke-width="1.5"></span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-medium">Free Shipping</span>
                            <span class="text-zinc-500 text-xs">You're $45 away</span>
                        </div>
                        <div class="w-full bg-zinc-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-zinc-900 h-1.5 rounded-full w-3/4"></div>
                        </div>
                    </div>
                </div>

                <ul role="list" class="space-y-6">

                    <!-- Item 1 -->
                    <li class="flex flex-col sm:flex-row py-6 border-b border-zinc-100 last:border-0">
                        <div
                            class="h-32 w-full sm:w-32 flex-shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                            <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Basic Tee" class="h-full w-full object-cover object-center">
                        </div>

                        <div class="mt-4 sm:mt-0 sm:ml-6 flex flex-1 flex-col justify-between">
                            <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                <div>
                                    <div class="flex justify-between">
                                        <h3 class="text-base font-medium text-zinc-900">
                                            <a href="#">Essential Heavyweight Tee</a>
                                        </h3>
                                    </div>
                                    <div class="mt-1 flex text-sm text-zinc-500 gap-3">
                                        <p class="border-r border-zinc-200 pr-3">White</p>
                                        <p>Large</p>
                                    </div>
                                    <p class="mt-2 text-sm font-medium text-zinc-900">$35.00</p>
                                </div>

                                <div class="mt-4 sm:mt-0 sm:pr-9">
                                    <div class="flex items-center gap-4">
                                        <!-- Custom Quantity -->
                                        <div class="flex items-center border border-zinc-200 rounded-lg">
                                            <button type="button"
                                                class="p-2 hover:bg-zinc-50 text-zinc-500 hover:text-zinc-900 transition-colors rounded-l-lg">
                                                <span class="iconify" data-icon="lucide:minus" data-width="14"
                                                    data-height="14" data-stroke-width="1.5"></span>
                                            </button>
                                            <input type="number" value="1"
                                                class="w-8 text-center text-sm font-medium text-zinc-900 bg-transparent focus:outline-none border-none p-0">
                                            <button type="button"
                                                class="p-2 hover:bg-zinc-50 text-zinc-500 hover:text-zinc-900 transition-colors rounded-r-lg">
                                                <span class="iconify" data-icon="lucide:plus" data-width="14"
                                                    data-height="14" data-stroke-width="1.5"></span>
                                            </button>
                                        </div>

                                        <div class="absolute right-0 top-0 sm:relative sm:right-auto sm:top-auto">
                                            <button type="button"
                                                class="inline-flex p-2 text-zinc-400 hover:text-red-500 transition-colors">
                                                <span class="sr-only">Remove</span>
                                                <span class="iconify" data-icon="lucide:trash-2" data-width="18"
                                                    data-height="18" data-stroke-width="1.5"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center gap-2 text-xs text-green-600 font-medium">
                                <span class="iconify" data-icon="lucide:check" data-width="14" data-height="14"></span>
                                <span>In stock</span>
                            </div>
                        </div>
                    </li>

                    <!-- Item 2 -->
                    <li class="flex flex-col sm:flex-row py-6 border-b border-zinc-100 last:border-0">
                        <div
                            class="h-32 w-full sm:w-32 flex-shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                            <img src="https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Denim Jacket" class="h-full w-full object-cover object-center">
                        </div>

                        <div class="mt-4 sm:mt-0 sm:ml-6 flex flex-1 flex-col justify-between">
                            <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                <div>
                                    <h3 class="text-base font-medium text-zinc-900">
                                        <a href="#">Oversized Denim Jacket</a>
                                    </h3>
                                    <div class="mt-1 flex text-sm text-zinc-500 gap-3">
                                        <p class="border-r border-zinc-200 pr-3">Stonewash</p>
                                        <p>Medium</p>
                                    </div>
                                    <p class="mt-2 text-sm font-medium text-zinc-900">$128.00</p>
                                </div>

                                <div class="mt-4 sm:mt-0 sm:pr-9">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center border border-zinc-200 rounded-lg">
                                            <button type="button"
                                                class="p-2 hover:bg-zinc-50 text-zinc-500 hover:text-zinc-900 transition-colors rounded-l-lg">
                                                <span class="iconify" data-icon="lucide:minus" data-width="14"
                                                    data-height="14" data-stroke-width="1.5"></span>
                                            </button>
                                            <input type="number" value="1"
                                                class="w-8 text-center text-sm font-medium text-zinc-900 bg-transparent focus:outline-none border-none p-0">
                                            <button type="button"
                                                class="p-2 hover:bg-zinc-50 text-zinc-500 hover:text-zinc-900 transition-colors rounded-r-lg">
                                                <span class="iconify" data-icon="lucide:plus" data-width="14"
                                                    data-height="14" data-stroke-width="1.5"></span>
                                            </button>
                                        </div>
                                        <div class="absolute right-0 top-0 sm:relative sm:right-auto sm:top-auto">
                                            <button type="button"
                                                class="inline-flex p-2 text-zinc-400 hover:text-red-500 transition-colors">
                                                <span class="sr-only">Remove</span>
                                                <span class="iconify" data-icon="lucide:trash-2" data-width="18"
                                                    data-height="18" data-stroke-width="1.5"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center gap-2 text-xs text-amber-600 font-medium">
                                <span class="iconify" data-icon="lucide:clock" data-width="14" data-height="14"></span>
                                <span>Low stock - order soon</span>
                            </div>
                        </div>
                    </li>

                    <!-- Item 3 -->
                    <li class="flex flex-col sm:flex-row py-6 border-b border-zinc-100 last:border-0">
                        <div
                            class="h-32 w-full sm:w-32 flex-shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                            <img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Linen Trousers" class="h-full w-full object-cover object-center">
                        </div>

                        <div class="mt-4 sm:mt-0 sm:ml-6 flex flex-1 flex-col justify-between">
                            <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                <div>
                                    <h3 class="text-base font-medium text-zinc-900">
                                        <a href="#">Pleated Linen Trousers</a>
                                    </h3>
                                    <div class="mt-1 flex text-sm text-zinc-500 gap-3">
                                        <p class="border-r border-zinc-200 pr-3">Sand</p>
                                        <p>32W</p>
                                    </div>
                                    <p class="mt-2 text-sm font-medium text-zinc-900">$85.00</p>
                                </div>

                                <div class="mt-4 sm:mt-0 sm:pr-9">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center border border-zinc-200 rounded-lg">
                                            <button type="button"
                                                class="p-2 hover:bg-zinc-50 text-zinc-500 hover:text-zinc-900 transition-colors rounded-l-lg">
                                                <span class="iconify" data-icon="lucide:minus" data-width="14"
                                                    data-height="14" data-stroke-width="1.5"></span>
                                            </button>
                                            <input type="number" value="1"
                                                class="w-8 text-center text-sm font-medium text-zinc-900 bg-transparent focus:outline-none border-none p-0">
                                            <button type="button"
                                                class="p-2 hover:bg-zinc-50 text-zinc-500 hover:text-zinc-900 transition-colors rounded-r-lg">
                                                <span class="iconify" data-icon="lucide:plus" data-width="14"
                                                    data-height="14" data-stroke-width="1.5"></span>
                                            </button>
                                        </div>
                                        <div class="absolute right-0 top-0 sm:relative sm:right-auto sm:top-auto">
                                            <button type="button"
                                                class="inline-flex p-2 text-zinc-400 hover:text-red-500 transition-colors">
                                                <span class="sr-only">Remove</span>
                                                <span class="iconify" data-icon="lucide:trash-2" data-width="18"
                                                    data-height="18" data-stroke-width="1.5"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center gap-2 text-xs text-green-600 font-medium">
                                <span class="iconify" data-icon="lucide:check" data-width="14" data-height="14"></span>
                                <span>In stock</span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Order Summary -->
            <div
                class="mt-16 bg-white rounded-2xl border border-zinc-200 shadow-sm lg:col-span-4 lg:mt-0 lg:sticky lg:top-24">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-zinc-900">Order Summary</h2>

                    <dl class="mt-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
                            <dt class="text-sm text-zinc-500">Subtotal</dt>
                            <dd class="text-sm font-medium text-zinc-900">$248.00</dd>
                        </div>
                        <div class="flex items-center justify-between pt-4">
                            <dt class="flex items-center text-sm text-zinc-500">
                                <span>Shipping estimate</span>
                                <span
                                    class="ml-2 rounded-full bg-zinc-100 p-1 text-zinc-400 hover:text-zinc-500 cursor-pointer">
                                    <span class="iconify" data-icon="lucide:help-circle" data-width="14"
                                        data-height="14" data-stroke-width="1.5"></span>
                                </span>
                            </dt>
                            <dd class="text-sm font-medium text-zinc-900">$12.00</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
                            <dt class="flex items-center text-sm text-zinc-500">
                                <span>Tax estimate</span>
                            </dt>
                            <dd class="text-sm font-medium text-zinc-900">$20.80</dd>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <dt class="text-base font-medium text-zinc-900">Order Total</dt>
                            <dd class="text-base font-medium text-zinc-900">$280.80</dd>
                        </div>
                    </dl>

                    <!-- Coupon Code -->
                    <div class="mt-6">
                        <form class="flex space-x-2">
                            <div class="flex-grow">
                                <label for="discount-code" class="sr-only">Discount code</label>
                                <input type="text" id="discount-code" name="discount-code" placeholder="Promo code"
                                    class="block w-full rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 transition-shadow">
                            </div>
                            <button type="submit"
                                class="flex-shrink-0 rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 hover:text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2 transition-all">Apply</button>
                        </form>
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="w-full rounded-lg border border-transparent bg-zinc-900 px-4 py-3 text-sm font-medium text-white shadow-sm hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 transition-all flex items-center justify-center gap-2">
                            <span>Checkout</span>
                            <span class="iconify" data-icon="lucide:arrow-right" data-width="16" data-height="16"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>

                    <div class="mt-6 flex justify-center text-center text-xs text-zinc-500">
                        <p class="flex items-center gap-1.5">
                            <span class="iconify" data-icon="lucide:lock" data-width="12" data-height="12"></span>
                            Secure encrypted payment
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="border-t border-zinc-200 bg-white mt-auto">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
            <div class="flex justify-center space-x-6 md:order-2">
                <a href="#" class="text-zinc-400 hover:text-zinc-500">
                    <span class="sr-only">Instagram</span>
                    <span class="iconify" data-icon="lucide:instagram" data-width="20" data-height="20"
                        data-stroke-width="1.5"></span>
                </a>
                <a href="#" class="text-zinc-400 hover:text-zinc-500">
                    <span class="sr-only">Twitter</span>
                    <span class="iconify" data-icon="lucide:twitter" data-width="20" data-height="20"
                        data-stroke-width="1.5"></span>
                </a>
            </div>
            <div class="mt-8 md:mt-0 md:order-1">
                <p class="text-center text-xs text-zinc-500">&copy; 2024 Atelier Clothing. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>
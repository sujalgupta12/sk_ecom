<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory Modal - Dark</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar for dark theme */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #3F3F46;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #52525B;
        }

        /* Custom Checkbox Logic - Dark Mode */
        .custom-checkbox input:checked+div {
            background-color: #FAFAFA;
            /* Zinc-50 */
            border-color: #FAFAFA;
            color: #09090B;
            /* Zinc-950 */
        }

        .custom-checkbox input:checked+div svg {
            display: block;
        }
    </style>
</head>

<body class="bg-black text-zinc-100 antialiased min-h-screen flex items-center justify-center p-4 sm:p-8">

    <!-- Modal Container -->
    <div
        class="w-full max-w-[1400px] bg-zinc-900 rounded-2xl shadow-[0_0_0_1px_rgba(255,255,255,0.1),0_4px_16px_rgba(0,0,0,0.4)] overflow-hidden flex flex-col max-h-[90vh]">

        <!-- Header -->
        <div
            class="px-8 py-6 border-b border-zinc-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-zinc-900 z-10">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-white">Products</h1>
                <p class="text-zinc-400 mt-1 text-base">Manage your inventory, pricing, and variations.</p>
            </div>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="relative group flex-1 sm:flex-none">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                            class="text-zinc-500 group-focus-within:text-zinc-300 transition-colors">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search products..."
                        class="pl-10 pr-4 py-2.5 w-full sm:w-64 bg-zinc-950 border border-zinc-800 rounded-lg text-sm text-zinc-100 placeholder:text-zinc-600 focus:outline-none focus:ring-2 focus:ring-zinc-700 focus:border-zinc-700 transition-all shadow-sm">
                </div>
                <button
                    class="hidden sm:flex items-center justify-center w-10 h-10 rounded-lg border border-zinc-800 text-zinc-400 hover:bg-zinc-800 hover:text-zinc-100 transition-all shadow-sm bg-zinc-900">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>
                <button
                    class="bg-white hover:bg-zinc-200 text-zinc-950 px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm flex items-center gap-2 transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Add Product</span>
                </button>
            </div>
        </div>

        <!-- Table Container -->
        <div class="overflow-auto flex-1">
            <table class="w-full text-left border-collapse">
                <thead class="bg-zinc-900/95 sticky top-0 z-10 backdrop-blur-sm">
                    <tr>
                        <th class="py-3 pl-8 pr-4 w-12 border-b border-zinc-800">
                            <label class="custom-checkbox cursor-pointer relative flex items-center">
                                <input type="checkbox" class="sr-only">
                                <div
                                    class="w-4 h-4 border border-zinc-700 rounded-[4px] bg-zinc-950 transition-all flex items-center justify-center hover:border-zinc-500">
                                    <svg class="w-2.5 h-2.5 text-black hidden pointer-events-none" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </label>
                        </th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                            Product</th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                            Price</th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                            Inventory</th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                            Details</th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                            Available Sizes</th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800 text-right">
                            Last Updated</th>
                        <th
                            class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800 w-16">
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">

                    <!-- Row 1 -->
                    <tr class="group hover:bg-zinc-800/40 transition-colors">
                        <td class="py-4 pl-8 pr-4">
                            <label class="custom-checkbox cursor-pointer relative flex items-center">
                                <input type="checkbox" class="sr-only">
                                <div
                                    class="w-4 h-4 border border-zinc-700 rounded-[4px] bg-zinc-950 transition-all flex items-center justify-center hover:border-zinc-500 group-hover:border-zinc-600">
                                    <svg class="w-2.5 h-2.5 text-black hidden pointer-events-none" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </label>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 overflow-hidden flex-shrink-0">
                                    <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80"
                                        alt="Product"
                                        class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-medium text-zinc-200 group-hover:text-white transition-colors">
                                        Premium Cotton Tee</p>
                                    <p class="text-xs text-zinc-500">T-Shirts</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm text-zinc-300 font-medium">
                            $29.00
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.4)]">
                                </div>
                                <span class="text-sm text-zinc-400">324 in stock</span>
                            </div>
                            <div
                                class="w-full max-w-[100px] bg-zinc-800 h-1 mt-1.5 rounded-full overflow-hidden border border-zinc-800">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: 85%"></div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-zinc-400 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full border border-zinc-700 bg-white"
                                        style="background-color: #ffffff;"></span>
                                    White
                                </span>
                                <span class="text-xs text-zinc-500">100% Cotton</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex gap-1">
                                <span
                                    class="text-[10px] font-medium px-1.5 py-0.5 rounded border border-zinc-700 text-zinc-300 bg-zinc-900">XS</span>
                                <span
                                    class="text-[10px] font-medium px-1.5 py-0.5 rounded border border-zinc-700 text-zinc-300 bg-zinc-900">S</span>
                                <span
                                    class="text-[10px] font-medium px-1.5 py-0.5 rounded border border-zinc-700 text-zinc-300 bg-zinc-900">M</span>
                                <span
                                    class="text-[10px] font-medium px-1.5 py-0.5 rounded border border-zinc-700 text-zinc-300 bg-zinc-900">L</span>
                                <span
                                    class="text-[10px] font-medium px-1.5 py-0.5 rounded border border-zinc-800 text-zinc-600 bg-zinc-950">XL</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-right text-sm text-zinc-500 tabular-nums">
                            Oct 24, 2023
                        </td>
                        <td class="py-4 px-4 text-right">
                            <button
                                class="p-1.5 rounded-md text-zinc-500 hover:text-white hover:bg-zinc-800 transition-all">
                                <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="px-8 py-4 border-t border-zinc-800 bg-zinc-900 flex items-center justify-between">
            <p class="text-sm text-zinc-500">Showing <span class="font-medium text-zinc-200">1-4</span> of <span
                    class="font-medium text-zinc-200">42</span> products</p>
            <div class="flex items-center gap-2">
                <button
                    class="px-3 py-1.5 rounded-lg border border-zinc-800 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 transition-all disabled:opacity-50"
                    disabled>Previous</button>
                <button
                    class="px-3 py-1.5 rounded-lg border border-zinc-800 text-sm font-medium text-zinc-200 hover:bg-zinc-800 hover:text-white transition-all">Next</button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
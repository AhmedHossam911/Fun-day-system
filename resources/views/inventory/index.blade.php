<x-app-layout>


    <div class="py-6 md:py-12 px-4 md:px-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100">Hoodie Stock</h3>
                <x-primary-button-link :href="route('inventory.create')">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Item
                </x-primary-button-link>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-600 dark:text-emerald-300 px-4 py-3 rounded-lg relative"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif



            <!-- Search & Filters -->
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-5 mb-6">
                <form action="{{ route('inventory.index') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <!-- Search -->
                        <div class="md:col-span-12 lg:col-span-4">
                            <label for="search" class="sr-only">Search</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-slate-400 group-focus-within:text-indigo-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="search" id="search" value="{{ request('search') }}"
                                    class="block w-full pl-11 py-3 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm placeholder:text-slate-400 font-medium"
                                    placeholder="Search Size or Color...">
                            </div>
                        </div>

                        <!-- Size Filter -->
                        <div class="md:col-span-4 lg:col-span-3">
                            <select name="size"
                                class="block w-full py-3 px-4 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm cursor-pointer font-medium">
                                <option value="">Size: All</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size }}"
                                        {{ request('size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Color Filter -->
                        <div class="md:col-span-4 lg:col-span-3">
                            <select name="color"
                                class="block w-full py-3 px-4 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm cursor-pointer font-medium">
                                <option value="">Color: All</option>
                                @foreach ($colors as $color)
                                    <option value="{{ $color }}"
                                        {{ request('color') == $color ? 'selected' : '' }}>{{ $color }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="md:col-span-12 lg:col-span-2 flex gap-2">
                            <button type="submit"
                                class="flex-1 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transform active:scale-95 transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                    </path>
                                </svg>
                                Filter
                            </button>
                            @if (request()->anyFilled(['search', 'size', 'color']))
                                <a href="{{ route('inventory.index') }}"
                                    class="flex-shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-bold py-3 px-4 rounded-xl shadow-sm hover:shadow transition-all flex items-center justify-center">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700">
                <div class="p-0">
                    <div class="hidden md:block">
                        <x-table>
                            <x-slot name="head">
                                <x-th>Size</x-th>
                                <x-th>Color</x-th>
                                <x-th>Stock Level</x-th>
                                <x-th class="text-right">Actions</x-th>
                            </x-slot>
                            <x-slot name="body">
                                @forelse ($hoodies as $hoodie)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <x-td class="font-semibold text-slate-800 dark:text-slate-200">
                                            {{ $hoodie->size }}
                                        </x-td>
                                        <x-td>
                                            <div class="flex items-center gap-2">
                                                <span class="w-3 h-3 rounded-full border border-slate-300"
                                                    style="background-color: {{ strtolower($hoodie->color) }}"></span>
                                                {{ $hoodie->color }}
                                            </div>
                                        </x-td>
                                        <x-td>
                                            @if ($hoodie->stock_quantity < 5)
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Low: {{ $hoodie->stock_quantity }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                                    In Stock: {{ $hoodie->stock_quantity }}
                                                </span>
                                            @endif
                                        </x-td>
                                        <x-td class="text-right">
                                            <a href="{{ route('inventory.edit', $hoodie) }}"
                                                class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 font-medium text-sm">
                                                Edit Stock
                                            </a>
                                        </x-td>
                                    </tr>
                                @empty
                                    <tr>
                                        <x-td colspan="4" class="text-center py-8 text-slate-500">
                                            No inventory items found. Start by adding one.
                                        </x-td>
                                    </tr>
                                @endforelse
                            </x-slot>
                        </x-table>
                    </div>

                    <!-- Mobile Card View -->
                    <div class="md:hidden grid grid-cols-1 gap-4">
                        @forelse ($hoodies as $hoodie)
                            <div
                                class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col gap-4">
                                <div class="flex flex-col gap-3">
                                    <div class="flex flex-row gap-4">
                                        <div class="flex flex-col min-w-[3rem]">
                                            <span
                                                class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Size</span>
                                            <span
                                                class="text-2xl font-black text-slate-800 dark:text-slate-100">{{ $hoodie->size }}</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span
                                                class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Color</span>
                                            <div class="flex items-center gap-2">
                                                <span class="w-5 h-5 rounded-full border border-slate-300"
                                                    style="background-color: {{ strtolower($hoodie->color) }}"></span>
                                                <span
                                                    class="font-bold text-lg text-slate-800 dark:text-slate-100">{{ $hoodie->color }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-700/50">
                                        <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Current
                                            Stock</span>
                                        @if ($hoodie->stock_quantity < 5)
                                            <span
                                                class="px-2.5 py-1 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 font-bold text-sm">
                                                Low: {{ $hoodie->stock_quantity }}
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 font-bold text-sm">
                                                {{ $hoodie->stock_quantity }} Units
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="pt-3 border-t border-slate-100 dark:border-slate-700/50 flex justify-end">
                                    <a href="{{ route('inventory.edit', $hoodie) }}"
                                        class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        Edit Stock
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                                No inventory items found.
                            </div>
                        @endforelse
                    </div>
                </div>
                <!-- Pagination -->
                <div class="p-4 border-t border-slate-200 dark:border-slate-700">
                    {{ $hoodies->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

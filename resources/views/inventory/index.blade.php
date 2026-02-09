<x-app-layout>


    <div class="py-12">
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

            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700">
                <div class="p-6">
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
            </div>
        </div>
    </div>
</x-app-layout>

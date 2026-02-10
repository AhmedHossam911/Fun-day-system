<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Stock') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-xl sm:rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Update Stock Level</h3>
                            <div class="flex items-center gap-3 mt-2">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                    {{ $hoodie->size }}
                                </span>
                                <span class="flex items-center gap-1.5 text-sm text-slate-500 dark:text-slate-400">
                                    <span class="w-2 h-2 rounded-full bg-current"
                                        style="color: {{ strtolower($hoodie->color) }}"></span>
                                    {{ $hoodie->color }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('inventory.index') }}"
                            class="inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to List
                        </a>
                    </div>

                    <form action="{{ route('inventory.update', $hoodie->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Current Stock Input -->
                        <div>
                            <label for="stock_quantity"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Current
                                Stock Quantity</label>
                            <input type="number" name="stock_quantity" id="stock_quantity"
                                value="{{ $hoodie->stock_quantity }}" min="0"
                                class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm font-medium text-lg"
                                required>
                        </div>

                        <!-- Action Buttons -->
                        <div
                            class="flex items-center justify-end pt-4 border-t border-slate-100 dark:border-slate-700/50 mt-8">
                            <button type="submit"
                                class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/40 transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-slate-800">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                    </path>
                                </svg>
                                Update Stock
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

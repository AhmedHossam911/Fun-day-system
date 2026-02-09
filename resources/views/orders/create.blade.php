<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('orders.index') }}"
                    class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Orders
                </a>
            </div>

            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-6">Create New Order</h3>

                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('orders.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Customer Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="full_name"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Full
                                    Name</label>
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}"
                                    class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                                    required>
                            </div>

                            <div>
                                <label for="mobile_number"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Mobile
                                    Number</label>
                                <input type="text" name="mobile_number" id="mobile_number"
                                    value="{{ old('mobile_number') }}"
                                    class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                                    required>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="border-t border-slate-200 dark:border-slate-700 pt-6">
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-4">Product Details
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="color"
                                        class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Color</label>
                                    <input type="text" list="colors" name="color" id="color"
                                        value="{{ old('color') }}"
                                        class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                                        placeholder="e.g. Black" required>
                                    <datalist id="colors">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <div>
                                    <label for="size"
                                        class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Size</label>
                                    <input type="text" list="sizes" name="size" id="size"
                                        value="{{ old('size') }}"
                                        class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                                        placeholder="e.g. L" required>
                                    <datalist id="sizes">
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size }}">
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>
                        </div>

                        <!-- Customization -->
                        <div class="border-t border-slate-200 dark:border-slate-700 pt-6">
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-4">Customization
                                (Optional)</h4>

                            <div class="mb-4">
                                <label for="printed_name"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Printed
                                    Name</label>
                                <input type="text" name="printed_name" id="printed_name"
                                    value="{{ old('printed_name') }}"
                                    class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label for="custom_size_length"
                                        class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Custom
                                        Length (cm)</label>
                                    <input type="number" step="0.1" name="custom_size_length"
                                        id="custom_size_length" value="{{ old('custom_size_length') }}"
                                        class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                                </div>
                                <div>
                                    <label for="custom_size_width"
                                        class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Custom
                                        Width (cm)</label>
                                    <input type="number" step="0.1" name="custom_size_width" id="custom_size_width"
                                        value="{{ old('custom_size_width') }}"
                                        class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-6">
                            <button type="submit"
                                class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 font-medium shadow-sm transition-colors">
                                Create Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="py-12">
        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="mb-6">
                    <a href="{{ route('orders.index') }}"
                        class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Orders
                    </a>
                </div>

                <div
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-xl sm:rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10">
                    <div class="p-8">
                        <div class="mb-8">
                            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Create New Order</h3>
                            <p class="text-slate-500 dark:text-slate-400 mt-1">Enter customer and product details to
                                register a new order.</p>
                        </div>

                        @if ($errors->any())
                            <div
                                class="mb-8 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm flex items-start">
                                <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('orders.store') }}" method="POST" class="space-y-8">
                            @csrf

                            <!-- Customer Info -->
                            <div>
                                <h4
                                    class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4 flex items-center">
                                    <span
                                        class="bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full w-8 h-8 flex items-center justify-center text-sm mr-3">1</span>
                                    Customer Information
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pl-11">
                                    <div>
                                        <label for="full_name"
                                            class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Full
                                            Name</label>
                                        <input type="text" name="full_name" id="full_name"
                                            value="{{ old('full_name') }}"
                                            class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                            placeholder="e.g. Jane Doe" required>
                                    </div>

                                    <div>
                                        <label for="mobile_number"
                                            class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Mobile
                                            Number</label>
                                        <input type="text" name="mobile_number" id="mobile_number"
                                            value="{{ old('mobile_number') }}"
                                            class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                            placeholder="e.g. 01xxxxxxxxx" required>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label for="email"
                                            class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email
                                            Address <span
                                                class="text-slate-400 font-normal ml-1">(Optional)</span></label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                                            class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                            placeholder="e.g. jane@example.com">
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="border-t border-slate-100 dark:border-slate-700/50 pt-8">
                                <h4
                                    class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4 flex items-center">
                                    <span
                                        class="bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full w-8 h-8 flex items-center justify-center text-sm mr-3">2</span>
                                    Product Details
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pl-11">
                                    <div>
                                        <label for="color"
                                            class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Color</label>
                                        <div class="relative">
                                            <input type="text" list="colors" name="color" id="color"
                                                value="{{ old('color') }}"
                                                class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                                placeholder="Select or type..." required>
                                            <datalist id="colors">
                                                @foreach ($colors as $color)
                                                    <option value="{{ $color }}">
                                                @endforeach
                                            </datalist>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="size"
                                            class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Size</label>
                                        <div class="relative">
                                            <input type="text" list="sizes" name="size" id="size"
                                                value="{{ old('size') }}"
                                                class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                                placeholder="Select or type..." required>
                                            <datalist id="sizes">
                                                @foreach ($sizes as $size)
                                                    <option value="{{ $size }}">
                                                @endforeach
                                            </datalist>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Customization -->
                            <div class="border-t border-slate-100 dark:border-slate-700/50 pt-8">
                                <h4
                                    class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4 flex items-center">
                                    <span
                                        class="bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full w-8 h-8 flex items-center justify-center text-sm mr-3">3</span>
                                    Customization <span
                                        class="ml-2 text-sm font-normal text-slate-500 dark:text-slate-400">(Optional)</span>
                                </h4>

                                <div class="pl-11 space-y-6">
                                    <div>
                                        <label for="printed_name"
                                            class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Printed
                                            Name</label>
                                        <input type="text" name="printed_name" id="printed_name"
                                            value="{{ old('printed_name') }}"
                                            class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                            placeholder="Name to print on hoodie">
                                    </div>

                                    <div class="grid grid-cols-2 gap-6">
                                        <div>
                                            <label for="custom_size_length"
                                                class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Custom
                                                Length (cm)</label>
                                            <input type="number" step="0.1" name="custom_size_length"
                                                id="custom_size_length" value="{{ old('custom_size_length') }}"
                                                class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                                placeholder="0.0">
                                        </div>
                                        <div>
                                            <label for="custom_size_width"
                                                class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Custom
                                                Width (cm)</label>
                                            <input type="number" step="0.1" name="custom_size_width"
                                                id="custom_size_width" value="{{ old('custom_size_width') }}"
                                                class="w-full rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-200 py-3 px-4 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow shadow-sm"
                                                placeholder="0.0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-end pt-8 border-t border-slate-100 dark:border-slate-700/50">
                                <button type="submit"
                                    class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/40 transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-slate-800">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Create Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>

<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-slate-900 dark:text-slate-100">
                    <h2 class="text-2xl font-bold mb-6">
                        @if ($order->status === 'DELIVERED')
                            View Order #{{ $order->id }} (Delivered)
                        @else
                            Edit Order #{{ $order->id }}
                        @endif
                    </h2>

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <strong class="font-bold">Whoops!</strong>
                            <span class="block sm:inline">There were some problems with your input.</span>
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('orders.update', $order->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div>
                                <label for="full_name"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Full
                                    Name</label>
                                <input type="text" name="full_name" id="full_name"
                                    value="{{ old('full_name', $order->full_name) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    required {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>

                            <!-- Mobile Number -->
                            <div>
                                <label for="mobile_number"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Mobile
                                    Number</label>
                                <input type="text" name="mobile_number" id="mobile_number"
                                    value="{{ old('mobile_number', $order->mobile_number) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    required {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email
                                    Address</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $order->email) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>

                            <!-- Payment Proof URL -->
                            <div>
                                <label for="payment_proof_url"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Payment Proof
                                    URL</label>
                                <input type="text" name="payment_proof_url" id="payment_proof_url"
                                    value="{{ old('payment_proof_url', $order->payment_proof_url) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>

                            <!-- Size -->
                            <div>
                                <label for="size"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Size</label>
                                <select name="size" id="size"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    required {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                                    <option value="" disabled>Select Size</option>
                                    @foreach ($sizes as $size)
                                        <option value="{{ $size }}"
                                            {{ old('size', $order->hoodie->size ?? '') == $size ? 'selected' : '' }}>
                                            {{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Color -->
                            <div>
                                <label for="color"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Color</label>
                                <select name="color" id="color"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    required {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                                    <option value="" disabled>Select Color</option>
                                    @foreach ($colors as $color)
                                        <option value="{{ $color }}"
                                            {{ old('color', $order->hoodie->color ?? '') == $color ? 'selected' : '' }}>
                                            {{ $color }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Custom Length -->
                            <div>
                                <label for="custom_size_length"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Custom Length
                                    (Optional)</label>
                                <input type="number" step="0.01" name="custom_size_length" id="custom_size_length"
                                    value="{{ old('custom_size_length', $order->custom_size_length) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>

                            <!-- Custom Width -->
                            <div>
                                <label for="custom_size_width"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Custom Width
                                    (Optional)</label>
                                <input type="number" step="0.01" name="custom_size_width" id="custom_size_width"
                                    value="{{ old('custom_size_width', $order->custom_size_width) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>

                            <!-- Printed Name -->
                            <div class="md:col-span-2">
                                <label for="printed_name"
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300">Printed Name
                                    (Optional)</label>
                                <input type="text" name="printed_name" id="printed_name"
                                    value="{{ old('printed_name', $order->printed_name) }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-600 dark:text-slate-300"
                                    {{ $order->status === 'DELIVERED' ? 'disabled' : '' }}>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('orders.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-500 rounded-md font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                Back
                            </a>
                            @if ($order->status !== 'DELIVERED')
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-slate-800 dark:bg-slate-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-slate-800 uppercase tracking-widest hover:bg-slate-700 dark:hover:bg-white focus:bg-slate-700 dark:focus:bg-white active:bg-slate-900 dark:active:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Update Order
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

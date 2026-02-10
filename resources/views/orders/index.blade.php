<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Header & Actions -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Orders</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Manage, create, and import orders.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('orders.template') }}"
                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download Template
                    </a>
                    <a href="{{ route('orders.export-qrs') }}"
                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 6h2v4H6V6zm8 0h2v4h-2V6zM6 16h2v4H6v-4zm10 6v-2">
                            </path>
                        </svg>
                        Export QRs
                    </a>
                    <x-primary-button-link :href="route('orders.create')">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        New Order
                    </x-primary-button-link>
                </div>
            </div>

            <!-- Import Section -->
            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-xl sm:rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10 p-8">
                <div class="flex flex-col md:flex-row gap-8 items-center">
                    <div class="md:w-1/3">
                        <h4 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2">Bulk Import Orders</h4>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Upload a CSV or Excel file to import
                            multiple orders at once. Ensure your file matches the template.</p>
                    </div>
                    <div class="md:w-2/3 w-full">
                        <form action="{{ route('orders.import') }}" method="POST" enctype="multipart/form-data"
                            class="relative">
                            @csrf
                            <div class="flex items-center gap-4">
                                <div class="relative flex-grow group">
                                    <input type="file" name="file" id="file" accept=".csv, .xlsx, .xls"
                                        class="peer absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                        required>
                                    <div
                                        class="w-full bg-slate-50 dark:bg-slate-900/50 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl px-6 py-4 flex items-center justify-center gap-3 transition-all peer-hover:border-indigo-500 peer-focus:border-indigo-500 peer-focus:ring-4 peer-focus:ring-indigo-500/10">
                                        <div
                                            class="p-2 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg text-indigo-600 dark:text-indigo-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                <span
                                                    class="text-indigo-600 dark:text-indigo-400 font-semibold group-hover:underline">Click
                                                    to upload</span> or drag and drop
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">CSV, XLSX or XLS (MAX.
                                                10MB)</p>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="flex-shrink-0 inline-flex items-center justify-center px-6 py-4 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white font-medium rounded-xl shadow-lg shadow-slate-200 dark:shadow-none transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 whitespace-nowrap">
                                    Import Orders
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session('success'))
                <div
                    class="bg-emerald-100 border border-emerald-400 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-600 dark:text-emerald-300 px-4 py-3 rounded-lg relative">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div
                    class="bg-red-100 border border-red-400 text-red-700 dark:bg-red-900/30 dark:border-red-600 dark:text-red-300 px-4 py-3 rounded-lg relative">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('import_errors'))
                <div
                    class="bg-red-100 border border-red-400 text-red-700 dark:bg-red-900/30 dark:border-red-600 dark:text-red-300 px-4 py-3 rounded-lg relative">
                    <strong class="font-bold">The following rows were skipped due to errors:</strong>
                    <ul class="mt-2 text-sm list-disc list-inside">
                        @foreach (session('import_errors') as $failure)
                            <li>
                                Row {{ $failure->row() }} ({{ $failure->values()['full_name'] ?? 'Unknown' }}):
                                @foreach ($failure->errors() as $error)
                                    {{ $error }}
                                @endforeach
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Orders Table -->
            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700">
                <div class="p-0">
                    <div class="hidden md:block">
                        <x-table>
                            <x-slot name="head">
                                <x-th>Date</x-th>
                                <x-th>Customer</x-th>
                                <x-th>Item</x-th>
                                <x-th>Details</x-th>
                                <x-th>Payment</x-th>
                                <x-th>Status</x-th>
                            </x-slot>
                            <x-slot name="body">
                                @forelse ($orders as $order)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <x-td class="text-slate-500 whitespace-nowrap">
                                            {{ $order->created_at->format('M d, Y') }}
                                            <div class="text-xs">{{ $order->created_at->format('h:i A') }}</div>
                                        </x-td>
                                        <x-td>
                                            <div class="font-medium text-slate-900 dark:text-slate-100">
                                                {{ $order->full_name }}</div>
                                            <div class="text-xs text-slate-500">{{ $order->mobile_number }}</div>
                                        </x-td>
                                        <x-td>
                                            <div class="flex items-center gap-2">
                                                <span class="w-3 h-3 rounded-full border border-slate-300"
                                                    style="background-color: {{ strtolower($order->hoodie->color ?? '#ccc') }}"></span>
                                                <span
                                                    class="text-slate-700 dark:text-slate-300">{{ $order->hoodie->color ?? 'N/A' }}</span>
                                                <span class="text-slate-400 mx-1">/</span>
                                                <span
                                                    class="font-semibold text-slate-700 dark:text-slate-300">{{ $order->hoodie->size ?? 'N/A' }}</span>
                                            </div>
                                        </x-td>
                                        <x-td>
                                            @if ($order->printed_name)
                                                <div class="text-xs text-slate-500">Print: <span
                                                        class="text-slate-700 dark:text-slate-300 font-medium">{{ $order->printed_name }}</span>
                                                </div>
                                            @endif
                                            @if ($order->custom_size_length || $order->custom_size_width)
                                                <div class="text-xs text-slate-500">Custom:
                                                    {{ $order->custom_size_length }}x{{ $order->custom_size_width }}
                                                </div>
                                            @endif
                                        </x-td>
                                        <x-td>
                                            @if ($order->payment_proof_url)
                                                <a href="{{ $order->payment_proof_url }}" target="_blank"
                                                    class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 text-xs font-semibold underline">
                                                    View Proof
                                                </a>
                                            @else
                                                <span class="text-xs text-slate-400">N/A</span>
                                            @endif
                                        </x-td>
                                        <x-td>
                                            @if ($order->status === 'DELIVERED')
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                                    Active
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                                                    Pending
                                                </span>
                                            @endif
                                        </x-td>
                                    </tr>
                                @empty
                                    <tr>
                                        <x-td colspan="6" class="text-center py-8 text-slate-500">No orders
                                            found.</x-td>
                                    </tr>
                                @endforelse
                            </x-slot>
                        </x-table>
                    </div>

                    <!-- Mobile Card View -->
                    <div class="md:hidden p-4 grid grid-cols-1 gap-4">
                        @forelse ($orders as $order)
                            <div
                                class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
                                <!-- Top Row: Status & Date -->
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <span class="text-xs font-mono text-slate-400">#{{ $order->id }}</span>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            {{ $order->created_at->format('M d, h:i A') }}</div>
                                    </div>
                                    @if ($order->status === 'DELIVERED')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                                            Pending
                                        </span>
                                    @endif
                                </div>

                                <!-- Customer Info -->
                                <div class="mb-3 pb-3 border-b border-slate-100 dark:border-slate-700/50">
                                    <h4 class="font-bold text-slate-800 dark:text-slate-100">{{ $order->full_name }}
                                    </h4>
                                    <div
                                        class="flex items-center gap-2 mt-1 text-sm text-slate-600 dark:text-slate-400">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                        {{ $order->mobile_number }}
                                    </div>
                                </div>

                                <!-- Item Details -->
                                <div class="space-y-2 mb-4">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-slate-500 dark:text-slate-400">Item:</span>
                                        <div class="flex items-center gap-2">
                                            <span class="w-3 h-3 rounded-full border border-slate-300"
                                                style="background-color: {{ strtolower($order->hoodie->color ?? '#ccc') }}"></span>
                                            <span class="font-medium text-slate-700 dark:text-slate-200">
                                                {{ $order->hoodie->color ?? 'N/A' }} /
                                                {{ $order->hoodie->size ?? 'N/A' }}
                                            </span>
                                        </div>
                                    </div>
                                    @if ($order->printed_name)
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-slate-500 dark:text-slate-400">Print:</span>
                                            <span
                                                class="text-slate-700 dark:text-slate-300 font-medium">{{ $order->printed_name }}</span>
                                        </div>
                                    @endif
                                    @if ($order->custom_size_length || $order->custom_size_width)
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-slate-500 dark:text-slate-400">Custom Size:</span>
                                            <span
                                                class="text-slate-700 dark:text-slate-300">{{ $order->custom_size_length }}x{{ $order->custom_size_width }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="pt-2 flex justify-end">
                                    @if ($order->payment_proof_url)
                                        <a href="{{ $order->payment_proof_url }}" target="_blank"
                                            class="inline-flex items-center px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-sm font-medium rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition-colors">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                            View Proof
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div
                                class="text-center py-12 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700">
                                <p class="text-slate-500 dark:text-slate-400">No orders found.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                <!-- Pagination -->
                <div class="p-4 border-t border-slate-200 dark:border-slate-700">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

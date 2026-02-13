<x-app-layout>
    <div class="py-6 md:py-12 px-4 md:px-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Header & Actions -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Orders</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Manage, create, and import orders.</p>
                </div>
                <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                    <a href="{{ route('orders.template') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 w-full md:w-auto">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download Template
                    </a>
                    <a href="{{ route('orders.export-qrs') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 w-full md:w-auto">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 6h2v4H6V6zm8 0h2v4h-2V6zM6 16h2v4H6v-4zm10 6v-2">
                            </path>
                        </svg>
                        Export QRs
                    </a>
                    <a href="{{ route('orders.email') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full md:w-auto">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        Send Email
                    </a>
                    <a href="{{ route('orders.create') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-slate-800 dark:bg-slate-200 border border-transparent rounded-lg font-semibold text-xs text-white dark:text-slate-800 uppercase tracking-widest hover:bg-slate-700 dark:hover:bg-white focus:bg-slate-700 dark:focus:bg-white active:bg-slate-900 dark:active:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full md:w-auto">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        New Order
                    </a>
                </div>
            </div>


            <!-- Search & Filters -->
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-5 mb-6">
                <form action="{{ route('orders.index') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <!-- Search (Takes up more space) -->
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
                                    placeholder="Search Name, Phone, or Order ID...">
                            </div>
                        </div>

                        <!-- Status Filter -->
                        <div class="md:col-span-4 lg:col-span-2">
                            <select name="status"
                                class="block w-full py-3 px-4 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm cursor-pointer font-medium">
                                <option value="">Order Status: All</option>
                                <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="DELIVERED" {{ request('status') === 'DELIVERED' ? 'selected' : '' }}>
                                    Delivered</option>
                            </select>
                        </div>

                        <!-- Email Status Filter -->
                        <div class="md:col-span-4 lg:col-span-2">
                            <select name="email_status"
                                class="block w-full py-3 px-4 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm cursor-pointer font-medium">
                                <option value="">Email: All</option>
                                <option value="sent" {{ request('email_status') === 'sent' ? 'selected' : '' }}>Sent
                                </option>
                                <option value="failed" {{ request('email_status') === 'failed' ? 'selected' : '' }}>
                                    Failed</option>
                                <option value="pending" {{ request('email_status') === 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                            </select>
                        </div>

                        <!-- Size Filter -->
                        <div class="md:col-span-4 lg:col-span-2">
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
                        <div class="md:col-span-4 lg:col-span-2">
                            <select name="color"
                                class="block w-full py-3 px-4 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm cursor-pointer font-medium">
                                <option value="">Color: All</option>
                                @foreach ($colors as $color)
                                    <option value="{{ $color }}"
                                        {{ request('color') == $color ? 'selected' : '' }}>{{ $color }}
                                    </option>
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
                            @if (request()->anyFilled(['search', 'status', 'size', 'color']))
                                <a href="{{ route('orders.index') }}"
                                    class="flex-shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-bold py-3 px-4 rounded-xl shadow-sm hover:shadow transition-all flex items-center justify-center">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <!-- Import Section -->
            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-xl sm:rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10 p-5 md:p-8">
                <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start md:items-center">
                    <div class="w-full md:w-1/3">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-slate-800 dark:text-slate-100">Bulk Import</h4>
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                            Upload your Excel file to import multiple orders instantly.
                            <br class="hidden md:inline">Ensure columns match the template.
                        </p>
                    </div>

                    <div class="w-full md:w-2/3">
                        <form action="{{ route('orders.import') }}" method="POST" enctype="multipart/form-data"
                            class="relative">
                            @csrf
                            <div class="flex flex-col md:flex-row gap-4">
                                <!-- File Drop Zone -->
                                <div class="relative flex-grow group">
                                    <input type="file" name="file" id="file" accept=".csv, .xlsx, .xls"
                                        class="peer absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                        required>
                                    <div
                                        class="w-full bg-slate-50 dark:bg-slate-900/50 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl px-4 py-8 md:py-4 flex flex-col md:flex-row items-center justify-center gap-3 transition-all peer-hover:border-indigo-500 peer-hover:bg-indigo-50/30 peer-focus:border-indigo-500 peer-focus:ring-2 peer-focus:ring-indigo-500/20">

                                        <div class="text-center md:text-left">
                                            <p class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                <span
                                                    class="text-indigo-600 dark:text-indigo-400 font-bold group-hover:underline">Click
                                                    to upload</span>
                                                <span class="text-slate-400">or drag file</span>
                                            </p>
                                            <p class="text-xs text-slate-400 mt-1">.XLSX, .CSV (Max 10MB)</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <button type="submit"
                                    class="w-full md:w-auto flex-shrink-0 inline-flex items-center justify-center px-6 py-3.5 bg-slate-900 dark:bg-indigo-600 hover:bg-slate-800 dark:hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg transition-all transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 whitespace-nowrap gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    <span>Import Now</span>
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
                                <x-th>Email</x-th>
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
                                            @if ($order->email_status === 'sent')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                    Sent
                                                </span>
                                            @elseif ($order->email_status === 'failed')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Failed
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                                    Pending
                                                </span>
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
                                    <div class="grid grid-cols-2 gap-4 mb-3">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Size</span>
                                            <span class="text-xl font-bold text-slate-800 dark:text-slate-100">
                                                {{ $order->hoodie->size ?? 'N/A' }}
                                            </span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span
                                                class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Color</span>
                                            <div class="flex items-center gap-2">
                                                <span class="w-4 h-4 rounded-full border border-slate-300 shadow-sm"
                                                    style="background-color: {{ strtolower($order->hoodie->color ?? '#ccc') }}"></span>
                                                <span class="font-bold text-slate-700 dark:text-slate-200">
                                                    {{ $order->hoodie->color ?? 'N/A' }}
                                                </span>
                                            </div>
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

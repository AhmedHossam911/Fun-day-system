<x-app-layout>
    <div class="py-12" x-data="{ qrModalOpen: false, qrUrl: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header & Actions -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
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
                                <option value="">Email Status: All</option>
                                <option value="sent" {{ request('email_status') === 'sent' ? 'selected' : '' }}>Sent
                                </option>
                                <option value="failed" {{ request('email_status') === 'failed' ? 'selected' : '' }}>
                                    Failed</option>
                                <option value="pending" {{ request('email_status') === 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                            </select>
                        </div>

                        <!-- Has Email Filter -->
                        <div class="md:col-span-4 lg:col-span-2">
                            <select name="has_email"
                                class="block w-full py-3 px-4 rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm cursor-pointer font-medium">
                                <option value="">Has Email: All</option>
                                <option value="yes" {{ request('has_email') === 'yes' ? 'selected' : '' }}>Yes
                                </option>
                                <option value="no" {{ request('has_email') === 'no' ? 'selected' : '' }}>No
                                </option>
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
                            @if (request()->anyFilled(['search', 'status', 'email_status', 'has_email', 'size', 'color']))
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
                                <div class="relative flex-grow group" x-data="{ fileName: null }">
                                    <input type="file" name="file" id="file" accept=".csv, .xlsx, .xls"
                                        class="peer absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                        @change="fileName = $event.target.files[0] ? $event.target.files[0].name : null"
                                        required>
                                    <div
                                        class="w-full bg-slate-50 dark:bg-slate-900/50 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl px-4 py-8 md:py-4 flex flex-col md:flex-row items-center justify-center gap-3 transition-all peer-hover:border-indigo-500 peer-hover:bg-indigo-50/30 peer-focus:border-indigo-500 peer-focus:ring-2 peer-focus:ring-indigo-500/20">

                                        <div class="text-center md:text-left">
                                            <p class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                <span
                                                    class="text-indigo-600 dark:text-indigo-400 font-bold group-hover:underline"
                                                    x-text="fileName ? fileName : 'Click to upload'"></span>
                                                <span class="text-slate-400" x-show="!fileName">or drag file</span>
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
                    <!-- Desktop Table View -->
                    <div class="hidden md:block">
                        <x-table>
                            <x-slot name="head">
                                <x-th>Order ID</x-th>
                                <x-th>Customer</x-th>
                                <x-th>Items</x-th>
                                <x-th>Status</x-th>
                                <x-th>Payment</x-th>
                                <x-th class="text-right">Actions</x-th>
                            </x-slot>
                            <x-slot name="body">
                                @forelse ($orders as $order)
                                    <tr
                                        class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors border-b border-slate-100 dark:border-slate-700/50">
                                        <x-td class="align-middle">
                                            <div class="font-bold text-slate-800 dark:text-slate-200">
                                                #{{ $order->id }}</div>
                                            <div class="text-xs text-slate-500">
                                                {{ $order->created_at->format('M d, h:i A') }}</div>
                                        </x-td>

                                        <x-td class="align-middle">
                                            <div class="font-bold text-slate-900 dark:text-slate-100">
                                                {{ $order->full_name }}</div>
                                            <div class="flex flex-col gap-0.5 mt-0.5">
                                                <a href="https://wa.me/+2{{ preg_replace('/[^0-9]/', '', $order->mobile_number) }}"
                                                    target="_blank"
                                                    class="text-xs text-slate-500 hover:text-green-600 hover:underline flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path
                                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.884.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.982zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                                    </svg>
                                                    {{ $order->mobile_number }}
                                                </a>
                                                @if ($order->email)
                                                    <div class="text-xs text-slate-400">{{ $order->email }}</div>
                                                @endif
                                            </div>
                                        </x-td>

                                        <x-td class="align-middle">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                                    {{ $order->hoodie->size }}
                                                </span>
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold text-white shadow-sm border border-black/10"
                                                    style="background-color: {{ strtolower($order->hoodie->color) }};">
                                                    {{ $order->hoodie->color }}
                                                </span>
                                            </div>
                                            @if ($order->printed_name)
                                                <div class="text-[11px] text-slate-500">
                                                    <span
                                                        class="font-medium text-slate-700 dark:text-slate-300">Print:</span>
                                                    {{ $order->printed_name }}
                                                </div>
                                            @endif
                                            @if ($order->custom_size_length || $order->custom_size_width)
                                                <div class="text-[11px] text-slate-500">
                                                    <span
                                                        class="font-medium text-slate-700 dark:text-slate-300">Custom:</span>
                                                    {{ $order->custom_size_length }}x{{ $order->custom_size_width }}
                                                </div>
                                            @endif
                                        </x-td>

                                        <x-td class="align-middle">
                                            @if ($order->status == 'DELIVERED')
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                                                    DELIVERED
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                                                    PENDING
                                                </span>
                                            @endif
                                        </x-td>

                                        <x-td class="align-middle">
                                            @if ($order->payment_proof_url)
                                                <a href="{{ $order->payment_proof_url }}" target="_blank"
                                                    class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                    View Proof
                                                </a>
                                            @else
                                                <span class="text-xs text-slate-400">-</span>
                                            @endif
                                        </x-td>

                                        <x-td class="align-middle text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <button
                                                    @click="qrModalOpen = true; qrUrl = '{{ route('orders.qr', $order->id) }}'"
                                                    class="p-1.5 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                                                    title="Show QR">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 6h2v4H6V6zm8 0h2v4h-2V6zM6 16h2v4H6v-4zm10 6v-2">
                                                        </path>
                                                    </svg>
                                                </button>
                                                <a href="{{ route('orders.edit', $order->id) }}"
                                                    class="p-1.5 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200 hover:bg-indigo-50 dark:hover:bg-indigo-900/50 rounded-lg transition-colors"
                                                    title="Edit Order">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            </div>
                                        </x-td>
                                    </tr>
                                @empty
                                    <tr>
                                        <x-td colspan="6" class="text-center py-12 text-slate-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <svg class="w-12 h-12 text-slate-300 mb-3" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                    </path>
                                                </svg>
                                                <p>No orders found matching your criteria.</p>
                                            </div>
                                        </x-td>
                                    </tr>
                                @endforelse
                            </x-slot>
                        </x-table>
                    </div>

                    <!-- Mobile Card View (Premium App-Like) -->
                    <div class="md:hidden space-y-4">
                        @forelse ($orders as $order)
                            <div
                                class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                                <!-- Card Header -->
                                <div
                                    class="px-5 py-4 flex justify-between items-start border-b border-slate-100 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/50">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-sm font-bold text-slate-800 dark:text-slate-100">#{{ $order->id }}</span>
                                            <span class="text-slate-300 dark:text-slate-600">|</span>
                                            <span
                                                class="text-xs text-slate-500">{{ $order->created_at->format('M d, h:i A') }}</span>
                                        </div>
                                    </div>
                                    @if ($order->status == 'DELIVERED')
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                                            Delivered
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                                            Pending
                                        </span>
                                    @endif
                                </div>

                                <!-- Card Body -->
                                <div class="p-5 space-y-4">
                                    <!-- Customer -->
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-bold text-slate-900 dark:text-white text-lg leading-tight">
                                                {{ $order->full_name }}</h4>
                                            @if ($order->email)
                                                <div class="text-xs text-slate-400 mt-1">{{ $order->email }}</div>
                                            @endif
                                        </div>
                                        <a href="https://wa.me/+2{{ preg_replace('/[^0-9]/', '', $order->mobile_number) }}"
                                            target="_blank"
                                            class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-full bg-green-50 text-green-600 hover:bg-green-100 transition-colors">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.884.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.982zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                            </svg>
                                        </a>
                                    </div>

                                    <!-- Item Specs -->
                                    <div
                                        class="bg-slate-50 dark:bg-slate-700/30 rounded-xl p-3 flex justify-between items-center">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-[10px] uppercase font-bold text-slate-400 mb-1">Size</span>
                                            <span
                                                class="text-xl font-bold text-slate-800 dark:text-slate-100">{{ $order->hoodie->size }}</span>
                                        </div>
                                        <div class="h-8 w-px bg-slate-200 dark:bg-slate-600"></div>
                                        <div class="flex flex-col items-end">
                                            <span
                                                class="text-[10px] uppercase font-bold text-slate-400 mb-1">Color</span>
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $order->hoodie->color }}</span>
                                                <span class="w-4 h-4 rounded-full border border-black/10 shadow-sm"
                                                    style="background-color: {{ strtolower($order->hoodie->color) }};"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Extra Details -->
                                    @if ($order->printed_name || $order->custom_size_length || $order->custom_size_width)
                                        <div
                                            class="px-3 py-2 border border-dashed border-slate-200 dark:border-slate-600 rounded-lg">
                                            @if ($order->printed_name)
                                                <div class="flex justify-between items-center text-sm py-1">
                                                    <span class="text-slate-500">Print Name</span>
                                                    <span
                                                        class="font-medium text-slate-800 dark:text-slate-200">{{ $order->printed_name }}</span>
                                                </div>
                                            @endif
                                            @if ($order->custom_size_length || $order->custom_size_width)
                                                <div class="flex justify-between items-center text-sm py-1">
                                                    <span class="text-slate-500">Custom Size</span>
                                                    <span
                                                        class="font-medium text-slate-800 dark:text-slate-200">{{ $order->custom_size_length }}x{{ $order->custom_size_width }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Card Footer Actions -->
                                <div
                                    class="grid grid-cols-2 gap-px bg-slate-100 dark:bg-slate-700 border-t border-slate-100 dark:border-slate-700">
                                    <button
                                        @click="qrModalOpen = true; qrUrl = '{{ route('orders.qr', $order->id) }}'"
                                        class="py-3 flex items-center justify-center gap-2 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium text-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 6h2v4H6V6zm8 0h2v4h-2V6zM6 16h2v4H6v-4zm10 6v-2">
                                            </path>
                                        </svg>
                                        Show QR
                                    </button>
                                    <a href="{{ route('orders.edit', $order->id) }}"
                                        class="py-3 flex items-center justify-center gap-2 bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        Edit Order
                                    </a>
                                </div>
                                @if ($order->payment_proof_url)
                                    <div
                                        class="bg-indigo-50 dark:bg-indigo-900/30 py-2 flex justify-center border-t border-indigo-100 dark:border-indigo-800/50">
                                        <a href="{{ $order->payment_proof_url }}" target="_blank"
                                            class="text-xs font-bold text-indigo-700 dark:text-indigo-300 flex items-center gap-1 hover:underline">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                            View Payment Proof
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div
                                class="text-center py-12 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700">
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

        <!-- QR Modal -->
        <div x-show="qrModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <!-- Backdrop -->
                <div x-show="qrModalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75"
                    @click="qrModalOpen = false" aria-hidden="true"></div>

                <!-- Spacer -->
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal Panel -->
                <div x-show="qrModalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">

                    <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4 relative">
                        <!-- Close Button -->
                        <button @click="qrModalOpen = false"
                            class="absolute top-4 right-4 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 z-10">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div class="w-full bg-slate-100 dark:bg-slate-900 rounded-lg overflow-hidden flex justify-center items-center"
                            style="min-height: 50vh;">
                            <iframe :src="qrUrl" class="w-full h-full min-h-[500px] border-0"
                                title="QR Receipt"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>

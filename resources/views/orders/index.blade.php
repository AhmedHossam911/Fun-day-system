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
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                <h4 class="text-sm font-semibold text-slate-500 dark:text-slate-400 mb-4 uppercase tracking-wider">Bulk
                    Import Orders</h4>
                <form action="{{ route('orders.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-col sm:flex-row gap-4 items-center">
                    @csrf
                    <div class="flex-grow w-full">
                        <input type="file" name="file" accept=".csv, .xlsx, .xls"
                            class="block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900/20 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900/30 transition-colors"
                            required>
                    </div>
                    <button type="submit"
                        class="w-full sm:w-auto bg-slate-800 dark:bg-slate-700 text-white px-6 py-2.5 rounded-lg hover:bg-slate-700 dark:hover:bg-slate-600 text-sm whitespace-nowrap font-medium transition-colors shadow-sm">
                        Import CSV
                    </button>
                </form>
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

            <!-- Orders Table -->
            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700">
                <div class="p-0">
                    <x-table>
                        <x-slot name="head">
                            <x-th>Date</x-th>
                            <x-th>Customer</x-th>
                            <x-th>Item</x-th>
                            <x-th>Details</x-th>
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
                                                {{ $order->custom_size_length }}x{{ $order->custom_size_width }}</div>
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
                                    <x-td colspan="5" class="text-center py-8 text-slate-500">No orders found.</x-td>
                                </tr>
                            @endforelse
                        </x-slot>
                    </x-table>
                </div>
                <!-- Pagination -->
                <div class="p-4 border-t border-slate-200 dark:border-slate-700">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

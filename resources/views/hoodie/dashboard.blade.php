<x-app-layout>


    <div class="py-6 md:py-12 px-4 md:px-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100">Hoodie Delivery Dashboard</h2>
                <span class="text-sm text-slate-500 dark:text-slate-400">Welcome back, {{ auth()->user()->name }}</span>
            </div>

            <!-- Stats Cards with Icons -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Orders -->
                <div
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 p-6 relative group transition-all hover:shadow-md">
                    <div class="text-slate-500 dark:text-slate-400 text-sm font-semibold uppercase tracking-wide">Total
                        Orders</div>
                    <div class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-2">
                        {{ $stats['total_orders'] }}</div>
                    <div
                        class="absolute right-6 top-6 text-indigo-100 dark:text-indigo-900/40 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
                <!-- Delivered -->
                <div
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 p-6 relative group transition-all hover:shadow-md">
                    <div class="text-slate-500 dark:text-slate-400 text-sm font-semibold uppercase tracking-wide">
                        Delivered</div>
                    <div class="text-4xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">
                        {{ $stats['delivered'] }}</div>
                    <div
                        class="absolute right-6 top-6 text-emerald-100 dark:text-emerald-900/40 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <!-- Pending -->
                <div
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 p-6 relative group transition-all hover:shadow-md">
                    <div class="text-slate-500 dark:text-slate-400 text-sm font-semibold uppercase tracking-wide">
                        Pending</div>
                    <div class="text-4xl font-extrabold text-amber-500 dark:text-amber-400 mt-2">
                        {{ $stats['pending'] }}</div>
                    <div
                        class="absolute right-6 top-6 text-amber-100 dark:text-amber-900/40 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-6">Quick Actions</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Scanner -->
                    <a href="{{ route('hoodies.scan') }}"
                        class="flex items-center justify-center gap-3 bg-indigo-600 text-white px-4 py-4 rounded-xl hover:bg-indigo-700 transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                        Open Scanner
                    </a>

                    @if (auth()->user()->role === 'admin')
                        <!-- Manage Inventory -->
                        <a href="{{ route('inventory.index') }}"
                            class="flex items-center justify-center gap-3 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 px-4 py-4 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition shadow-sm hover:shadow-md font-medium">
                            <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Manage Inventory
                        </a>

                        <!-- Manage Users -->
                        <a href="{{ route('users.index') }}"
                            class="flex items-center justify-center gap-3 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 px-4 py-4 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition shadow-sm hover:shadow-md font-medium">
                            <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                            Manage Users
                        </a>
                    @endif
                </div>

                <!-- Flash Messages -->
                @if (session('success'))
                    <div
                        class="mt-6 bg-emerald-100 border border-emerald-400 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-600 dark:text-emerald-300 px-4 py-3 rounded-lg relative">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="mt-6 bg-red-100 border border-red-400 text-red-700 dark:bg-red-900/30 dark:border-red-600 dark:text-red-300 px-4 py-3 rounded-lg relative">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Inventory Table -->
                <div
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 flex flex-col h-full">
                    <div
                        class="p-6 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">Inventory Status</h3>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('inventory.index') }}"
                                class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">View
                                All</a>
                        @endif
                    </div>

                    <div class="p-0">
                        <div class="hidden md:block">
                            <x-table class="border-0 rounded-none shadow-none">
                                <x-slot name="head">
                                    <x-th>Size</x-th>
                                    <x-th>Color</x-th>
                                    <x-th>Stock</x-th>
                                </x-slot>
                                <x-slot name="body">
                                    @forelse ($inventory as $size => $items)
                                        @foreach ($items as $item)
                                            <tr
                                                class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border-b border-slate-100 dark:border-slate-700/50 last:border-0">
                                                <x-td class="font-medium text-slate-900 dark:text-slate-100">
                                                    {{ $size }}
                                                </x-td>
                                                <x-td>
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2.5 h-2.5 rounded-full border border-slate-200"
                                                            style="background-color: {{ strtolower($item->color) }}"></span>
                                                        {{ $item->color }}
                                                    </div>
                                                </x-td>
                                                <x-td>
                                                    <span
                                                        class="{{ $item->stock_quantity < 5 ? 'text-red-600 dark:text-red-400 font-bold' : 'text-slate-700 dark:text-slate-300' }}">
                                                        {{ $item->stock_quantity }}
                                                    </span>
                                                </x-td>
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr>
                                            <x-td colspan="3" class="text-center py-8 text-slate-500">No inventory
                                                data.</x-td>
                                        </tr>
                                    @endforelse
                                </x-slot>
                            </x-table>
                        </div>
                        <!-- Mobile View -->
                        <div class="md:hidden p-4 grid grid-cols-1 gap-3">
                            @forelse ($inventory as $size => $items)
                                @foreach ($items as $item)
                                    <div
                                        class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4 border border-slate-100 dark:border-slate-700/50 flex flex-col gap-3">
                                        <div class="flex flex-row gap-4">
                                            <div class="flex flex-col min-w-[3rem]">
                                                <span
                                                    class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Size</span>
                                                <span
                                                    class="text-2xl font-black text-slate-800 dark:text-slate-100">{{ $size }}</span>
                                            </div>
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Color</span>
                                                <div class="flex items-center gap-2">
                                                    <span class="w-3 h-3 rounded-full border border-slate-200"
                                                        style="background-color: {{ strtolower($item->color) }}"></span>
                                                    <span
                                                        class="font-bold text-base text-slate-900 dark:text-slate-100">{{ $item->color }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center pt-3 border-t border-slate-200 dark:border-slate-700/50">
                                            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Stock
                                                Quantity</span>
                                            <span
                                                class="text-lg font-bold {{ $item->stock_quantity < 5 ? 'text-red-600 dark:text-red-400' : 'text-slate-700 dark:text-slate-300' }}">
                                                {{ $item->stock_quantity }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            @empty
                                <div class="text-center py-8 text-slate-500">No inventory data.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Recent Logs -->
                <div
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700 flex flex-col h-full">
                    <div
                        class="p-6 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">Live Deliveries</h3>
                    </div>
                    <div class="p-0">
                        <div class="hidden md:block">
                            <x-table class="border-0 rounded-none shadow-none">
                                <x-slot name="head">
                                    <x-th>Order</x-th>
                                    <x-th>Staff</x-th>
                                    <x-th>Time</x-th>
                                </x-slot>
                                <x-slot name="body">
                                    @forelse ($logs as $log)
                                        <tr
                                            class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border-b border-slate-100 dark:border-slate-700/50 last:border-0">
                                            <x-td class="font-medium text-slate-900 dark:text-slate-100">
                                                {{ $log->order->full_name ?? 'Unknown' }}
                                            </x-td>
                                            <x-td class="text-slate-500 dark:text-slate-400">
                                                {{ $log->user->name ?? 'System' }}
                                            </x-td>
                                            <x-td class="text-sm text-slate-400 dark:text-slate-500">
                                                {{ $log->created_at->diffForHumans() }}
                                            </x-td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <x-td colspan="3" class="text-center py-8 text-slate-500">No recent
                                                activity.</x-td>
                                        </tr>
                                    @endforelse
                                </x-slot>
                            </x-table>
                        </div>
                        <!-- Mobile View -->
                        <div class="md:hidden p-4 grid grid-cols-1 gap-3">
                            @forelse ($logs as $log)
                                <div
                                    class="bg-indigo-50 dark:bg-indigo-900/10 rounded-lg p-3 border border-indigo-100 dark:border-indigo-900/30">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="font-bold text-slate-900 dark:text-slate-100 text-sm">
                                            {{ $log->order->full_name ?? 'Unknown' }}
                                        </span>
                                        <span class="text-xs text-indigo-600 dark:text-indigo-400 font-medium">
                                            {{ $log->created_at->diffForHumans(null, true) }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center text-xs">
                                        <div class="text-slate-500 dark:text-slate-400">
                                            by <span
                                                class="font-semibold text-slate-700 dark:text-slate-300">{{ $log->user->name ?? 'System' }}</span>
                                        </div>
                                        <div
                                            class="px-2 py-0.5 rounded bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                            #{{ $log->order_id }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-slate-500">No recent activity.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

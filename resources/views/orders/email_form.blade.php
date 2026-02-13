<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 dark:text-white leading-tight">
                {{ __('Send Announcement') }}
            </h2>
            <a href="{{ route('orders.index') }}"
                class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Orders
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 dark:bg-slate-900 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                    class="mb-8 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 px-6 py-4 rounded-2xl flex items-center shadow-sm">
                    <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div
                class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden ring-1 ring-slate-900/5 dark:ring-white/10">
                <div class="p-8 sm:p-12">

                    <div class="text-center mb-10">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">Compose Email</h3>
                        <p class="text-slate-500 dark:text-slate-400 mt-2 max-w-lg mx-auto">Send pickup QR codes and
                            updates to your customers directly.</p>
                    </div>

                    <form method="POST" action="{{ route('orders.email.send') }}" x-data="{
                        recipientType: 'all',
                        search: '',
                        selectedCustomer: null,
                        customers: {{ Js::from($customers) }},
                        get filteredCustomers() {
                            if (this.search === '') return [];
                            return this.customers.filter(c =>
                                c.full_name.toLowerCase().includes(this.search.toLowerCase()) ||
                                c.mobile_number.includes(this.search) ||
                                c.id.toString().includes(this.search)
                            ).slice(0, 5);
                        },
                        selectCustomer(customer) {
                            this.selectedCustomer = customer;
                            this.search = customer.full_name;
                            $refs.hiddenId.value = customer.id;
                        }
                    }">
                        @csrf

                        <!-- Recipient Selection Cards -->
                        <div class="mb-10">
                            <label
                                class="block text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4">Who
                                are you sending this to?</label>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- All Customers Option -->
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="recipient_type" value="all" x-model="recipientType"
                                        class="peer sr-only">
                                    <div class="p-6 rounded-2xl border-2 transition-all duration-200 flex items-start gap-4"
                                        :class="recipientType === 'all'
                                            ?
                                            'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20 ring-2 ring-indigo-500 ring-opacity-50' :
                                            'border-slate-200 dark:border-slate-700 hover:border-indigo-300 dark:hover:border-indigo-700 hover:bg-slate-50 dark:hover:bg-slate-700/50'">

                                        <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center transition-colors"
                                            :class="recipientType === 'all' ? 'bg-indigo-600 text-white' :
                                                'bg-slate-100 dark:bg-slate-700 text-slate-400'">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span
                                                class="block font-bold text-lg text-slate-800 dark:text-white mb-1">All
                                                Customers</span>
                                            <span
                                                class="block text-sm font-medium text-slate-500 dark:text-slate-400">Send
                                                to every customer with a valid email.</span>
                                        </div>
                                        <div x-show="recipientType === 'all'"
                                            class="absolute top-6 right-6 text-indigo-600 dark:text-indigo-400">
                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>
                                </label>

                                <!-- Specific Customer Option -->
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="recipient_type" value="specific" x-model="recipientType"
                                        class="peer sr-only">
                                    <div class="p-6 rounded-2xl border-2 transition-all duration-200 flex items-start gap-4"
                                        :class="recipientType === 'specific'
                                            ?
                                            'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20 ring-2 ring-indigo-500 ring-opacity-50' :
                                            'border-slate-200 dark:border-slate-700 hover:border-indigo-300 dark:hover:border-indigo-700 hover:bg-slate-50 dark:hover:bg-slate-700/50'">

                                        <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center transition-colors"
                                            :class="recipientType === 'specific' ? 'bg-indigo-600 text-white' :
                                                'bg-slate-100 dark:bg-slate-700 text-slate-400'">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span
                                                class="block font-bold text-lg text-slate-800 dark:text-white mb-1">Specific
                                                Customer</span>
                                            <span
                                                class="block text-sm font-medium text-slate-500 dark:text-slate-400">Search
                                                and select one person.</span>
                                        </div>
                                        <div x-show="recipientType === 'specific'"
                                            class="absolute top-6 right-6 text-indigo-600 dark:text-indigo-400">
                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Specific Customer Search -->
                        <div x-show="recipientType === 'specific'" x-transition class="mb-10">
                            <label
                                class="block text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Search
                                Customer</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" x-model="search" placeholder="Search by name, mobile, or ID..."
                                    class="pl-11 block w-full rounded-2xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-4 shadow-sm text-lg transition-shadow">

                                <input type="hidden" name="order_id" x-ref="hiddenId">

                                <!-- Results Dropdown -->
                                <div x-show="search.length > 0 && filteredCustomers.length > 0 && !selectedCustomer"
                                    @click.away="search = selectedCustomer ? selectedCustomer.full_name : ''"
                                    class="absolute z-10 w-full mt-2 bg-white dark:bg-slate-800 rounded-2xl shadow-xl ring-1 ring-black/5 dark:ring-white/10 overflow-hidden">
                                    <ul>
                                        <template x-for="customer in filteredCustomers" :key="customer.id">
                                            <li @click="selectCustomer(customer)"
                                                class="px-6 py-4 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 cursor-pointer border-b border-slate-100 dark:border-slate-700 last:border-0 transition-colors group">
                                                <div class="flex justify-between items-center">
                                                    <div>
                                                        <span
                                                            class="block font-bold text-slate-800 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400"
                                                            x-text="customer.full_name"></span>
                                                        <span class="block text-sm text-slate-500 dark:text-slate-400"
                                                            x-text="customer.mobile_number"></span>
                                                    </div>
                                                    <span
                                                        class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-xs font-mono text-slate-500 dark:text-slate-400"
                                                        x-text="'#' + customer.id"></span>
                                                </div>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Content Fields -->
                        <div class="space-y-6">
                            <div>
                                <label for="subject"
                                    class="block text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Subject</label>
                                <input type="text" name="subject" id="subject" value="Hoodie Pickup QR Code"
                                    class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-3 px-4"
                                    required>
                            </div>

                            <div>
                                <label for="content"
                                    class="block text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Message
                                    Content</label>
                                <textarea name="content" id="content" rows="8"
                                    class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-3 px-4 resize-y"
                                    required>Your order is ready! Please find your pickup QR code below.</textarea>

                                <p class="mt-3 text-sm flex items-center gap-2 text-slate-500 dark:text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span x-show="recipientType === 'all'">Includes the unique QR code for each
                                        customer.</span>
                                    <span x-show="recipientType === 'specific'">Includes the unique QR code for
                                        <strong><span
                                                x-text="selectedCustomer ? selectedCustomer.full_name : 'the selected customer'"></span></strong>.</span>
                                </p>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="mt-12">
                            <button type="submit"
                                class="w-full py-4 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold text-lg rounded-xl shadow-lg shadow-indigo-500/30 transform transition-all active:scale-95 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 flex items-center justify-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Send Announcement
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

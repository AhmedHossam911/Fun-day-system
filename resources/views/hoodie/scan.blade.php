<x-app-layout>
    <div class="py-12" x-data="scannerApp()">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8 text-center">
                <h2 class="text-3xl font-bold text-slate-800 dark:text-slate-100">Scan Hoodie QR</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2">Use the camera or enter details manually to deliver
                    orders.</p>
            </div>

            <!-- Scanner Card -->
            <div
                class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden ring-1 ring-slate-900/5 dark:ring-white/10 mb-8 relative group">
                <div
                    class="relative bg-black aspect-square max-h-[400px] mx-auto w-full flex items-center justify-center overflow-hidden">
                    <div id="reader" class="w-full h-full object-cover"></div>

                    <!-- Scanner Overlay UI -->
                    <div class="absolute inset-0 pointer-events-none" x-show="cameraActive">
                        <div class="absolute inset-0 border-[40px] border-black/50"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-64 h-64 border-2 border-indigo-500/50 rounded-3xl relative">
                                <div
                                    class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-indigo-500 rounded-tl-xl -mt-1 -ml-1">
                                </div>
                                <div
                                    class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-indigo-500 rounded-tr-xl -mt-1 -mr-1">
                                </div>
                                <div
                                    class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-indigo-500 rounded-bl-xl -mb-1 -ml-1">
                                </div>
                                <div
                                    class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-indigo-500 rounded-br-xl -mb-1 -mr-1">
                                </div>
                                <div class="absolute inset-0 bg-indigo-500/10 animate-pulse"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Idle State -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-900"
                        x-show="!cameraActive">
                        <svg class="w-20 h-20 text-slate-300 dark:text-slate-600 mb-4" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 6h2v4H6V6zm8 0h2v4h-2V6zM6 16h2v4H6v-4zm10 6v-2">
                            </path>
                        </svg>
                        <p class="text-slate-500 dark:text-slate-400 font-medium">Camera is inactive</p>
                    </div>
                </div>

                <div class="p-6 border-t border-slate-100 dark:border-slate-700/50">
                    <button @click="toggleCamera"
                        class="w-full py-3.5 px-6 rounded-xl font-semibold shadow-lg transition-all transform active:scale-95 flex items-center justify-center gap-2"
                        :class="cameraActive ? 'bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400' :
                            'bg-indigo-600 text-white hover:bg-indigo-500 shadow-indigo-500/30'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            x-show="!cameraActive">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            x-show="cameraActive">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span x-text="cameraActive ? 'Stop Camera' : 'Start Camera'"></span>
                    </button>
                </div>
            </div>

            <!-- Manual Search -->
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg ring-1 ring-slate-900/5 dark:ring-white/10 p-6">
                <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Manual Search
                </h3>
                <div class="flex flex-col gap-4">
                    <label class="sr-only" for="manualToken">Order ID / Phone</label>
                    <input type="text" id="manualToken" x-model="manualToken" @keydown.enter="manualVerify"
                        placeholder="Search by ID, Name or Phone..."
                        class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent px-4 py-3.5 text-base shadow-sm">
                    <button @click="manualVerify"
                        class="w-full px-6 py-3.5 bg-slate-800 dark:bg-slate-700 text-white font-bold rounded-xl hover:bg-slate-700 dark:hover:bg-slate-600 transition-all shadow-lg active:scale-95 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                        Verify Order
                    </button>
                </div>
            </div>

            <!-- Multiple Matches Modal -->
            <div x-show="showMatchesModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 transition-opacity bg-slate-900/75 backdrop-blur-sm"
                        @click="showMatchesModal = false"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                    <div
                        class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full ring-1 ring-white/10">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Select Correct Order</h3>
                            <p class="text-slate-500 dark:text-slate-400 mb-6 text-sm">Multiple orders matched your
                                search. Please tap the correct one to proceed.</p>

                            <div class="space-y-3 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                                <template x-for="match in matches" :key="match.id">
                                    <button @click="selectMatch(match)"
                                        class="w-full text-left p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-all group">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400"
                                                    x-text="match.full_name"></h4>
                                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1"
                                                    x-text="match.mobile_number"></p>
                                            </div>
                                            <span
                                                class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-mono font-medium text-slate-600 dark:text-slate-400">
                                                #<span x-text="match.id"></span>
                                            </span>
                                        </div>
                                        <div
                                            class="mt-3 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-500">
                                            <span
                                                class="w-3 h-3 rounded-full border border-slate-300 dark:border-slate-600"
                                                :style="'background-color: ' + (match.hoodie?.color || '#ccc')"></span>
                                            <span x-text="match.hoodie?.color + ' / ' + match.hoodie?.size"></span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-800/50 p-4 flex justify-end">
                            <button @click="showMatchesModal = false"
                                class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 font-medium text-sm">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Order Confirmation Modal -->
            <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 transition-opacity bg-slate-900/75 backdrop-blur-sm"
                        @click="showModal = false"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                    <div
                        class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full ring-1 ring-white/10">

                        <!-- Success/Warning Header -->
                        <div class="p-6 text-center border-b border-slate-100 dark:border-slate-700/50"
                            :class="errorMsg ? 'bg-amber-50 dark:bg-amber-900/20' : 'bg-indigo-50 dark:bg-indigo-900/20'">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full mb-4"
                                :class="errorMsg ? 'bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400' :
                                    'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400'">
                                <svg class="h-8 w-8" x-show="!errorMsg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <svg class="h-8 w-8" x-show="errorMsg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white">
                                <span x-text="errorMsg ? 'Already Delivered!' : 'Ready for Delivery'"></span>
                            </h3>
                            <p class="text-sm mt-1"
                                :class="errorMsg ? 'text-amber-600 dark:text-amber-400' : 'text-slate-500 dark:text-slate-400'">
                                <span x-text="errorMsg || 'Please verify order details below'"></span>
                            </p>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-5 space-y-4">
                                <div class="flex flex-col gap-1">
                                    <span
                                        class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Customer
                                        Name</span>
                                    <span class="font-bold text-lg text-slate-800 dark:text-slate-200 break-words"
                                        x-text="order.full_name"></span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span
                                        class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Mobile
                                        Number</span>
                                    <span class="font-mono font-medium text-lg text-slate-800 dark:text-slate-200"
                                        x-text="order.mobile_number"></span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span
                                        class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Order
                                        ID</span>
                                    <span class="font-mono font-medium text-lg text-slate-800 dark:text-slate-200"
                                        x-text="'#' + order.id"></span>
                                </div>
                                <div class="pt-2 border-t border-slate-200 dark:border-slate-700">
                                    <div class="flex flex-col gap-4 mt-2">
                                        <div class="flex flex-col gap-1">
                                            <span
                                                class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Size</span>
                                            <div class="font-black text-3xl text-slate-800 dark:text-white"
                                                x-text="order.hoodie?.size"></div>
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <span
                                                class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Color</span>
                                            <div class="flex items-center gap-2">
                                                <div class="w-6 h-6 rounded-full border border-slate-200 shadow-sm"
                                                    :style="'background-color: ' + (order.hoodie?.color?.toLowerCase() ||
                                                        '#ccc')">
                                                </div>
                                                <div class="font-bold text-xl text-slate-800 dark:text-slate-200"
                                                    x-text="order.hoodie?.color"></div>
                                            </div>
                                        </div>
                                        <div class="text-sm font-medium text-slate-600 dark:text-slate-400"
                                            x-show="order.printed_name">
                                            Print: <span x-text="order.printed_name"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-slate-800/50 px-6 py-4 flex gap-3">
                            <button @click="showModal = false" type="button"
                                class="flex-1 py-3 px-4 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-xl font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 shadow-sm transition-colors">
                                Cancel
                            </button>
                            <button @click="confirmDelivery" type="button" x-show="!errorMsg"
                                class="flex-1 py-3 px-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-green-500/30 hover:shadow-green-500/40 hover:from-green-500 hover:to-emerald-500 transform active:scale-95 transition-all">
                                Confirm Pickup
                            </button>
                            <button @click="showModal = false" type="button" x-show="errorMsg"
                                class="flex-1 py-3 px-4 bg-amber-600 text-white font-bold rounded-xl shadow-lg shadow-amber-500/30 hover:bg-amber-500 transition-colors">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div x-show="toast.visible" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                class="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-slate-800/90 dark:bg-white/90 backdrop-blur-sm text-white dark:text-slate-900 px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 z-50">
                <span x-text="toast.message" class="font-medium text-sm"></span>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        function scannerApp() {
            return {
                cameraActive: false,
                html5QrcodeScanner: null,
                showModal: false,
                showMatchesModal: false,
                order: {},
                matches: [],
                manualToken: '',
                errorMsg: '',
                toast: {
                    visible: false,
                    message: ''
                },

                init() {
                    // Cleaner init
                },

                toggleCamera() {
                    if (this.cameraActive) {
                        this.stopCamera();
                        this.manualToken = ''; // Clear manual entry to avoid confusion
                    } else {
                        this.startCamera();
                    }
                },

                startCamera() {
                    this.cameraActive = true;
                    const html5QrCode = new Html5Qrcode("reader");
                    this.html5QrcodeScanner = html5QrCode;

                    const config = {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        },
                        aspectRatio: 1.0
                    };

                    html5QrCode.start({
                            facingMode: "environment"
                        }, config, (decodedText, decodedResult) => {
                            console.log(`Code matched = ${decodedText}`, decodedResult);
                            this.stopCamera();
                            this.verifyOrder(decodedText);
                        }, (errorMessage) => {
                            // ignore parsing errors
                        })
                        .catch(err => {
                            console.log(`Unable to start scanning, error: ${err}`);
                            this.showToast('Error starting camera: ' + err);
                            this.cameraActive = false;
                        });
                },

                stopCamera() {
                    if (this.html5QrcodeScanner) {
                        this.html5QrcodeScanner.stop().then(() => {
                            this.html5QrcodeScanner.clear();
                            this.cameraActive = false;
                        }).catch(err => {
                            console.log("Failed to stop qr scanner.");
                        });
                    } else {
                        this.cameraActive = false;
                    }
                },

                manualVerify() {
                    if (!this.manualToken) return;
                    this.verifyOrder(this.manualToken);
                },

                verifyOrder(token) {
                    // Show loading state if needed
                    fetch('{{ route('hoodies.scan') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: token
                            })
                        })
                        .then(response => response.json().then(data => ({
                            status: response.status,
                            body: data
                        })))
                        .then(({
                            status,
                            body
                        }) => {
                            if (status === 200 && body.success) {
                                if (body.multiple) {
                                    // Handle multiple matches
                                    this.matches = body.matches;
                                    this.showMatchesModal = true;
                                } else {
                                    // Single match success
                                    this.order = body.order;
                                    this.errorMsg = '';
                                    this.showModal = true;
                                }
                            } else {
                                // Error or Warning
                                if (body.order) {
                                    // Warning (Already Delivered)
                                    this.order = body.order;
                                    this.errorMsg = body.error;
                                    this.showModal = true;
                                } else {
                                    // Pure Error
                                    this.showToast(body.error || 'Scan failed');
                                }
                            }
                        })
                        .catch(error => {
                            this.showToast('Network error');
                        });
                },

                selectMatch(match) {
                    this.order = match;
                    this.matches = [];
                    this.showMatchesModal = false;

                    // Check Stock First
                    if (match.hoodie && match.hoodie.stock_quantity <= 0) {
                        this.errorMsg = 'No Stock Available for this item!';
                    } else if (match.status === 'DELIVERED') {
                        this.errorMsg = 'Warning: Order matches, but it has ALREADY been delivered!';
                    } else {
                        this.errorMsg = '';
                    }

                    this.showModal = true;
                },

                confirmDelivery() {
                    if (!this.order.id) return;

                    fetch('{{ route('hoodies.deliver') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                order_id: this.order.id
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.showToast('Delivery Confirmed Successfully!');
                                this.showModal = false;
                                this.order = {};
                            } else {
                                this.errorMsg = data.error;
                            }
                        })
                        .catch(error => {
                            this.showToast('Delivery failed: Network error');
                        });
                },

                showToast(message) {
                    this.toast.message = message;
                    this.toast.visible = true;
                    setTimeout(() => {
                        this.toast.visible = false;
                    }, 3000);
                }
            }
        }
    </script>
</x-app-layout>

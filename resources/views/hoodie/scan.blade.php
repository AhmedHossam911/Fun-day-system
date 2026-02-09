<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan Hoodie QR') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="scannerApp()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Scanner Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6 text-center">
                <div id="reader" class="w-full max-w-md mx-auto" style="min-height: 300px;"></div>
                <p class="mt-4 text-gray-500 text-sm">Point camera at the QR code to scan.</p>

                <div class="mt-4">
                    <button @click="toggleCamera"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                        <span x-text="cameraActive ? 'Stop Camera' : 'Start Camera'"></span>
                    </button>
                </div>
            </div>

            <!-- Manual Entry Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Manual Entry (Fallback)</h3>
                <div class="flex gap-4">
                    <input type="text" x-model="manualToken" placeholder="Enter QR Token or Order ID"
                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full">
                    <button @click="manualVerify"
                        class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">Verify</button>
                </div>
            </div>

            <!-- Order Modal -->
            <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showModal = false">
                        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                    </div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div
                        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Order Confirmation
                                    </h3>
                                    <div class="mt-2 text-sm text-gray-500 text-left space-y-2">
                                        <p><strong>Name:</strong> <span x-text="order.full_name"></span></p>
                                        <p><strong>Hoodie:</strong> <span
                                                x-text="order.hoodie?.color + ' - ' + order.hoodie?.size"></span></p>
                                        <p><strong>Status:</strong> <span x-text="order.status"></span></p>
                                        <div x-show="errorMsg" class="text-red-600 font-bold mt-2" x-text="errorMsg">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="confirmDelivery" type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                Confirm Delivery
                            </button>
                            <button @click="showModal = false" type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div x-show="toast.visible" x-transition
                class="fixed bottom-4 right-4 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg"
                x-text="toast.message" style="display: none;">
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
                order: {},
                manualToken: '',
                errorMsg: '',
                toast: {
                    visible: false,
                    message: ''
                },

                init() {
                    // Pre-request permissions if possible? No, requires gesture via click.
                },

                toggleCamera() {
                    if (this.cameraActive) {
                        this.stopCamera();
                    } else {
                        this.startCamera();
                    }
                },

                startCamera() {
                    this.cameraActive = true;
                    // Use HTML5Qrcode class for more control
                    const html5QrCode = new Html5Qrcode("reader");
                    this.html5QrcodeScanner = html5QrCode;

                    const config = {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        }
                    };

                    html5QrCode.start({
                            facingMode: "environment"
                        }, config, (decodedText, decodedResult) => {
                            console.log(`Code matched = ${decodedText}`, decodedResult);
                            this.stopCamera(); // Auto-stop on scan
                            this.verifyOrder(decodedText);
                        }, (errorMessage) => {
                            // parse error, ignore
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
                    }
                },

                manualVerify() {
                    if (!this.manualToken) return;
                    this.verifyOrder(this.manualToken);
                },

                verifyOrder(token) {
                    // If token is JSON, parse it to get ID. Or just send as is.
                    // Implementation Plan says: QR contains JSON {id, name, ...}
                    // Backend expects 'qr_token' in DB to match what is sent.
                    // If QR contains JSON, we probably stored just the UUID in 'qr_token' column
                    // and the QR is `{"id": "uuid", ...}`.
                    // So we need to extract `id` if it's JSON logic.
                    // Let's assume simplest case: verify handles both or we try to parse.

                    let cleanToken = token;
                    try {
                        const json = JSON.parse(token);
                        if (json.id) cleanToken = json.id; // Assume 'id' is the token
                    } catch (e) {
                        // Not JSON, assume raw token
                    }

                    fetch('{{ route('hoodies.scan') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                qr_token: cleanToken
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
                                this.order = body.order;
                                this.errorMsg = '';
                                this.showModal = true;
                            } else {
                                this.showToast(body.error || 'Scan failed');
                                // If it's a warning (already delivered), we might still want to show the order
                                if (body.order) {
                                    this.order = body.order;
                                    this.errorMsg = body.error;
                                    this.showModal = true;
                                }
                            }
                        })
                        .catch(error => {
                            this.showToast('Network error');
                        });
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
                                this.showToast('Delivery Successful!');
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

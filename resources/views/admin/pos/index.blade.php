<x-app-layout>
    {{-- Custom Style สำหรับลูกเล่นเพิ่มเติม --}}
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                POS <span class="text-gray-400 font-normal text-lg ml-2">| สร้างรายการขาย</span>
            </h2>
            <div class="text-sm font-medium text-gray-500 bg-white px-4 py-2 rounded-full shadow-sm">
                🕒 <span id="live-clock">--:--:--</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form id="pos-form" class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- LEFT COLUMN: INPUTS (2/3 width) --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- 1. ส่วนเลือกลูกค้า --}}
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border border-gray-100">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                    <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center text-sm">1</span>
                                    ข้อมูลลูกค้า
                                </h3>
                                <!-- <button type="button" id="add-customer-btn" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold hover:underline">
                                    + เพิ่มลูกค้าใหม่
                                </button> -->
                            </div>

                            <select id="customer-select" class="block w-full pl-10 pr-4 py-3 rounded-lg border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                                <option value="">-- ค้นหาลูกค้า (ชื่อ / เบอร์โทร) --</option>

                                @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-phone="{{ $customer->phone }}"
                                    data-address="{{ $customer->address ?? '-' }}">
                                    {{ $customer->name }} ({{ $customer->phone }})
                                </option>
                                @endforeach
                            </select>

                            {{-- Customer Card (Hidden by default) --}}
                            <div id="customer-card" class="hidden mt-4 bg-indigo-50 rounded-lg p-4 border border-indigo-100 flex items-start gap-4 animate-fade-in">
                                <div class="bg-white p-2 rounded-full shadow-sm text-indigo-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800" id="card-customer-name">User Name</h4>
                                    <p class="text-sm text-gray-600" id="card-customer-phone">08x-xxx-xxxx</p>
                                    <p class="text-xs text-gray-500 mt-1" id="card-customer-address">Address...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. ส่วนเลือกสินค้า (แบตเตอรี่) --}}
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border border-gray-100">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <span class="bg-yellow-100 text-yellow-700 w-8 h-8 rounded-full flex items-center justify-center text-sm">2</span>
                                ข้อมูลสินค้า
                            </h3>

                            <div class="relative">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1 block">สแกน Barcode / QR / Serial</label>
                                <div class="flex gap-2">
                                    <input type="text" id="battery-scan" placeholder="คลิกเพื่อสแกน..." class="flex-1 rounded-lg border-gray-300 focus:ring-yellow-500 focus:border-yellow-500 shadow-sm text-lg py-2">
                                    <button type="button" id="search-battery-btn" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 rounded-lg font-bold shadow-md transition-transform active:scale-95">
                                        ค้นหา
                                    </button>
                                </div>
                            </div>

                            {{-- Battery Result Card --}}
                            <div id="battery-details" class="hidden mt-6 animate-fade-in">
                                <div class="flex flex-col md:flex-row gap-6 items-center bg-gray-50 p-4 rounded-xl border border-gray-200 dashed-border">
                                    {{-- Product Image Placeholder --}}
                                    <div class="w-24 h-24 bg-white rounded-lg shadow-sm flex items-center justify-center text-gray-300 border border-gray-200">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 text-center md:text-left">
                                        <span class="inline-block px-2 py-1 text-xs font-semibold tracking-wide text-green-800 bg-green-100 rounded-full mb-2">พร้อมจำหน่าย</span>
                                        <h4 class="text-xl font-bold text-gray-900" id="battery-model">Model Name</h4>
                                        <p class="text-gray-500 text-sm">SN: <span id="battery-serial" class="font-mono text-gray-700">UNKNOWN</span></p>
                                        <div class="mt-3 flex gap-4 justify-center md:justify-start">
                                            <div class="text-center">
                                                <p class="text-xs text-gray-400">การรับประกัน</p>
                                                <p class="font-bold text-gray-800"><span id="battery-warranty">0</span> เดือน</p>
                                            </div>
                                            <div class="text-center border-l pl-4">
                                                <p class="text-xs text-gray-400">CCA</p>
                                                <p class="font-bold text-gray-800">450</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. การชำระเงิน --}}
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border border-gray-100">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <span class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center text-sm">3</span>
                                รายละเอียดการชำระเงิน
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">ราคาขาย (บาท)</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-gray-400">฿</span>
                                        <input type="number" id="sale-price" class="pl-8 block w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500 text-lg font-bold text-right" placeholder="0.00">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">ส่วนลด (บาท)</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-gray-400">-</span>
                                        <input type="number" id="discount-price" class="pl-6 block w-full rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500 text-red-600 text-right" placeholder="0">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">ช่องทางการชำระเงิน</label>
                                    <div class="grid grid-cols-3 gap-3">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="payment_method" value="cash" class="peer sr-only" checked>
                                            <div class="rounded-lg border border-gray-200 p-3 hover:bg-gray-50 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 text-center transition-all">
                                                💰 เงินสด
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="payment_method" value="transfer" class="peer sr-only">
                                            <div class="rounded-lg border border-gray-200 p-3 hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 text-center transition-all">
                                                📱 โอนเงิน
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="payment_method" value="card" class="peer sr-only">
                                            <div class="rounded-lg border border-gray-200 p-3 hover:bg-gray-50 peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-700 text-center transition-all">
                                                💳 บัตรเครดิต
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: SUMMARY RECEIPT (1/3 width) --}}
                <div class="lg:col-span-1">
                    <div class="sticky top-6">
                        <div class="bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden">
                            {{-- Receipt Header --}}
                            <div class="bg-gray-800 p-4 text-center">
                                <h4 class="text-white font-bold tracking-wider uppercase">สรุปรายการ</h4>
                                <p class="text-gray-400 text-xs mt-1">Receipt Preview</p>
                            </div>

                            {{-- Receipt Body --}}
                            <div class="p-6 bg-white relative">
                                {{-- Background Pattern --}}
                                <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(#4b5563 1px, transparent 1px); background-size: 20px 20px;"></div>

                                <div class="relative z-10 space-y-4">
                                    <div class="flex justify-between text-sm text-gray-600 border-b pb-2">
                                        <span>วันที่ติดตั้ง:</span>
                                        <span class="font-medium text-gray-900">{{ date('d/m/Y') }}</span>
                                    </div>

                                    {{-- Item List --}}
                                    <div class="py-2">
                                        <p class="text-xs text-gray-500 mb-1">รายการสินค้า</p>
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="text-gray-800 font-medium text-sm w-2/3 truncate" id="receipt-item-name">-</span>
                                            <span class="text-gray-900 font-bold text-sm" id="receipt-item-price">0.00</span>
                                        </div>
                                        <div class="flex justify-between items-center text-xs text-red-500">
                                            <span>ส่วนลด</span>
                                            <span id="receipt-discount">-0.00</span>
                                        </div>
                                    </div>

                                    <hr class="border-dashed border-gray-300 my-4">

                                    {{-- Total --}}
                                    <div class="flex justify-between items-end">
                                        <span class="text-gray-600 font-bold">ยอดสุทธิ</span>
                                        <span class="text-3xl font-extrabold text-indigo-600 leading-none" id="receipt-total">0.00</span>
                                    </div>
                                    <p class="text-right text-xs text-gray-400 mt-1">บาท (THB)</p>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="p-4 bg-gray-50 border-t border-gray-200 space-y-3">
                                <button type="button" id="save-sale-btn" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    บันทึกการขาย
                                </button>
                                <button type="button" id="print-receipt-btn" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-50 transition-colors hidden flex justify-center items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    พิมพ์ใบเสร็จ
                                </button>
                            </div>
                        </div>

                        {{-- Warranty Status --}}
                        <div id="warranty-badge" class="mt-4 bg-blue-600 text-white p-4 rounded-lg shadow-lg text-center hidden">
                            <p class="text-xs uppercase opacity-75">สถานะรับประกัน</p>
                            <p class="font-bold text-lg mt-1" id="warranty-badge-text">1 ปี</p>
                            <p class="text-xs mt-1 opacity-90">หมดอายุ: <span id="warranty-badge-end">--/--/----</span></p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Variables ---
            const els = {
                customerSelect: document.getElementById('customer-select'),
                customerCard: document.getElementById('customer-card'),
                batteryScan: document.getElementById('battery-scan'),
                batteryDetails: document.getElementById('battery-details'),
                salePrice: document.getElementById('sale-price'),
                discountPrice: document.getElementById('discount-price'),

                // Receipt Preview Elements
                receiptItemName: document.getElementById('receipt-item-name'),
                receiptItemPrice: document.getElementById('receipt-item-price'),
                receiptDiscount: document.getElementById('receipt-discount'),
                receiptTotal: document.getElementById('receipt-total'),

                // Warranty Badge
                warrantyBadge: document.getElementById('warranty-badge'),

                // Buttons
                saveBtn: document.getElementById('save-sale-btn'),
                printBtn: document.getElementById('print-receipt-btn')
            };

            // Mock Data (แทนที่ด้วย Ajax ของจริงภายหลัง)
            const batteryDB = {
                '12345': {
                    model: 'AMARON-115D31R',
                    serial: 'SN-AMR-001',
                    warranty: 12,
                    price: 3500
                },
                '67890': {
                    model: 'FB-GOLD-80D26L-SMF',
                    serial: 'SN-FBG-002',
                    warranty: 18,
                    price: 4200
                }
            };

            // --- 1. Real-time Clock ---
            setInterval(() => {
                const now = new Date();
                document.getElementById('live-clock').innerText = now.toLocaleTimeString('th-TH');
            }, 1000);

            // --- 2. Customer Selection Logic ---
            els.customerSelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                if (this.value) {
                    document.getElementById('card-customer-name').innerText = selected.dataset.name;
                    document.getElementById('card-customer-phone').innerText = selected.dataset.phone;
                    document.getElementById('card-customer-address').innerText = selected.dataset.address;
                    els.customerCard.classList.remove('hidden');
                } else {
                    els.customerCard.classList.add('hidden');
                }
            });

            // --- 3. Battery Scan Logic ---
            document.getElementById('search-battery-btn').addEventListener('click', findBattery);
            els.batteryScan.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    findBattery();
                }
            });

            function findBattery() {
                const code = els.batteryScan.value;
                const data = batteryDB[code];

                if (data) {
                    // Show Details
                    document.getElementById('battery-model').innerText = data.model;
                    document.getElementById('battery-serial').innerText = data.serial;
                    document.getElementById('battery-warranty').innerText = data.warranty;
                    els.batteryDetails.classList.remove('hidden');

                    // Auto-fill price
                    els.salePrice.value = data.price;
                    els.receiptItemName.innerText = data.model;

                    // Warranty Badge Logic
                    const endDate = new Date();
                    endDate.setMonth(endDate.getMonth() + data.warranty);
                    document.getElementById('warranty-badge-text').innerText = `${data.warranty} เดือน`;
                    document.getElementById('warranty-badge-end').innerText = endDate.toLocaleDateString('th-TH');
                    els.warrantyBadge.classList.remove('hidden');

                    calculateTotal();
                } else {
                    Swal.fire('ไม่พบข้อมูล', 'รหัสสินค้าไม่ถูกต้อง หรือไม่มีในระบบ', 'error');
                    els.batteryDetails.classList.add('hidden');
                    els.warrantyBadge.classList.add('hidden');
                }
            }

            // --- 4. Live Calculation Logic ---
            [els.salePrice, els.discountPrice].forEach(input => {
                input.addEventListener('input', calculateTotal);
            });

            function calculateTotal() {
                const price = parseFloat(els.salePrice.value) || 0;
                const discount = parseFloat(els.discountPrice.value) || 0;
                const total = Math.max(0, price - discount);

                // Update Receipt
                els.receiptItemPrice.innerText = price.toLocaleString('th-TH', {
                    minimumFractionDigits: 2
                });
                els.receiptDiscount.innerText = "-" + discount.toLocaleString('th-TH', {
                    minimumFractionDigits: 2
                });
                els.receiptTotal.innerText = total.toLocaleString('th-TH', {
                    minimumFractionDigits: 2
                });
            }

            // --- 5. Save Action ---
            els.saveBtn.addEventListener('click', () => {
                if (!els.customerSelect.value || !els.salePrice.value) {
                    Swal.fire('ข้อมูลไม่ครบ', 'กรุณาเลือกลูกค้าและระบุราคาขาย', 'warning');
                    return;
                }

                // Simulate Saving
                const btn = els.saveBtn;
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = `<svg class="animate-spin h-5 w-5 mr-3" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> กำลังบันทึก...`;

                setTimeout(() => {
                    Swal.fire({
                        title: 'บันทึกสำเร็จ!',
                        text: 'สร้างรายการขายเรียบร้อยแล้ว',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        btn.innerHTML = originalText;
                        btn.classList.add('hidden');
                        els.printBtn.classList.remove('hidden'); // Show print button
                    });
                }, 1000);
            });

            // --- 6. Add Customer Button (Placeholder) ---
            document.getElementById('add-customer-btn').addEventListener('click', () => {
                // เรียกใช้ฟังก์ชัน openCustomerModal() จากหน้าที่แล้วได้เลย ถ้า import script มา
                // หรือจะ Redirect ไปหน้าสร้างลูกค้า
                Swal.fire('Tip', 'คุณสามารถเชื่อมต่อ Modal เพิ่มลูกค้าจากหน้าที่แล้วมาใส่ตรงนี้ได้เลย', 'info');
            });
        });
    </script>
    @endpush
</x-app-layout>
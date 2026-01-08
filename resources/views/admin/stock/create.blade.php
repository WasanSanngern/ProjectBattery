<x-app-layout>
    {{-- Custom CSS for Animation --}}
    @push('styles')
    <style>
        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @endpush

    {{-- Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="p-2 bg-indigo-500 rounded-lg shadow-md">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('รับสินค้าเข้าสต็อก') }}
                </h2>
            </div>

            {{-- เอาปุ่มย้อนกลับตรงนี้ออกแล้ว --}}
        </div>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-50 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-indigo-500 p-6 sm:px-10">

                {{-- >>> ย้ายปุ่มมาไว้ตรงนี้ <<< --}}
                <div class="mb-6">
                    <a href="{{ route('admin.stock.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        ย้อนกลับ
                    </a>
                </div>

                <div class="flex items-center justify-between mb-8 border-b pb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">บันทึกแบตเตอรี่ล็อตใหม่</h3>
                        <p class="text-sm text-gray-500 mt-1">กรอกข้อมูลจำนวนเพื่อสร้างรายการ S/N อัตโนมัติ</p>
                    </div>
                    <div class="hidden sm:block">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                            ระบบพร้อมใช้งาน
                        </span>
                    </div>
                </div>

                @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r shadow-sm animate-pulse" role="alert">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm leading-5 font-medium text-red-800">พบข้อผิดพลาด</h3>
                            <ul class="mt-1 list-disc list-inside text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <form id="stock-in-form" method="POST" action="{{ route('admin.stock.store') }}">
                    @csrf
                    {{-- Input Section --}}
                    <div class="bg-indigo-50 rounded-xl p-6 mb-8 border border-indigo-100">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Battery Model --}}
                            <div class="relative group">
                                <label for="battery_model" class="block text-sm font-semibold text-gray-700 mb-1">รุ่นแบตเตอรี่</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="battery_model" id="battery_model"
                                        class="pl-10 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                                        placeholder="เช่น AMARON-115D31R" required value="{{ old('battery_model') }}">
                                </div>
                            </div>

                            {{-- Quantity --}}
                            <div class="relative group">
                                <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-1">จำนวน (ลูก)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                        </svg>
                                    </div>
                                    <input type="number" id="quantity"
                                        class="pl-10 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                                        placeholder="ระบุจำนวน" min="1" required>
                                </div>
                            </div>
                        </div>

                        {{-- Generate Button --}}
                        <div class="mt-6 flex justify-end">
                            <button type="button" id="generate-entries-btn"
                                class="w-full sm:w-auto bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                สร้างฟอร์มกรอก S/N
                            </button>
                        </div>
                    </div>

                    {{-- Dynamic fields Area --}}
                    <div id="battery-entries" class="space-y-4 min-h-[100px]">
                        {{-- JS will populate this area --}}
                        <div id="empty-state" class="text-center py-10 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">ยังไม่มีรายการ</h3>
                            <p class="mt-1 text-sm text-gray-500">กรุณาระบุจำนวนและกดปุ่มสร้างฟอร์ม</p>
                        </div>
                    </div>

                    {{-- Submit Button (Hidden initially) --}}
                    <div id="submit-section" class="hidden mt-8 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-end">
                            <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                </svg>
                                บันทึกเข้าสต็อก
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const generateBtn = document.getElementById('generate-entries-btn');
            const quantityInput = document.getElementById('quantity');
            const container = document.getElementById('battery-entries');
            const emptyState = document.getElementById('empty-state');
            const submitSection = document.getElementById('submit-section');

            generateBtn.addEventListener('click', function() {
                const quantity = parseInt(quantityInput.value, 10);

                if (isNaN(quantity) || quantity < 1) {
                    // Shake animation for error
                    quantityInput.classList.add('ring-2', 'ring-red-500', 'animate-pulse');
                    setTimeout(() => quantityInput.classList.remove('ring-2', 'ring-red-500', 'animate-pulse'), 500);
                    quantityInput.focus();
                    return;
                }

                // Clear previous entries and remove empty state
                container.innerHTML = '';
                emptyState.style.display = 'none';
                submitSection.classList.remove('hidden');

                // Generate entries with staggered animation
                for (let i = 0; i < quantity; i++) {
                    const div = document.createElement('div');
                    // Add delay style for staggered effect
                    div.style.animationDelay = `${i * 100}ms`;
                    div.className = 'fade-in-up bg-white p-5 rounded-xl shadow-sm border border-gray-200 relative overflow-hidden group hover:shadow-md transition-shadow';

                    div.innerHTML = `
                        <div class="absolute top-0 left-0 w-1 h-full bg-indigo-500"></div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="flex items-center gap-2 text-indigo-700 font-bold bg-indigo-50 px-3 py-1 rounded-full text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                แบตเตอรี่ลูกที่ ${i + 1}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="batteries_${i}_serial_number" class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Serial Number</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 17h.01M8 11h.01M12 11h.01M16 11h.01M20 11h.01M4 11h.01M20 7H4c-1.103 0-2 .897-2 2v9c0 1.103.897 2 2 2h16c1.103 0 2-.897 2-2V9c0-1.103-.897-2-2-2z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="batteries[${i}][serial_number]" id="batteries_${i}_serial_number" 
                                        class="pl-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" 
                                        placeholder="กรอก S/N" required>
                                </div>
                            </div>
                            <div>
                                <label for="batteries_${i}_rfid" class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">RFID Code</label>
                                <div class="flex rounded-md shadow-sm">
                                    <div class="relative flex-grow focus-within:z-10">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" name="batteries[${i}][rfid]" id="batteries_${i}_rfid" 
                                            class="pl-9 block w-full rounded-none rounded-l-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" 
                                            placeholder="กรอก/สแกน RFID">
                                    </div>
                                    <button type="button" class="-ml-px relative inline-flex items-center space-x-2 px-3 py-2 border border-gray-300 text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Scan</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    container.appendChild(div);
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
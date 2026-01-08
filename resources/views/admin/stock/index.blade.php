<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                {{ __('แดชบอร์ดสต็อกสินค้า') }}
            </h2>
            <span class="text-sm text-gray-500 mt-2 md:mt-0 bg-white px-3 py-1 rounded-full shadow-sm border border-gray-200">
                ข้อมูลล่าสุด: {{ now()->format('d/m/Y H:i') }}
            </span>
        </div>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Alert Messages --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r shadow-md flex justify-between items-center animate-fade-in-down">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="font-bold text-green-700">สำเร็จ!</p>
                            <p class="text-green-600 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-green-500 hover:text-green-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            @endif

            {{-- 1. Summary Cards with Icons & Hover Effects --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">จำนวนแบตเตอรี่ทั้งหมด</p>
                            <h3 class="text-3xl font-extrabold text-gray-900 mt-2 group-hover:text-indigo-600 transition-colors">{{ $totalBatteries }} <span class="text-sm font-medium text-gray-400">ลูก</span></h3>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-lg group-hover:bg-indigo-100 transition-colors">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-green-600">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        <span>Active Stock</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">รุ่นที่มีในระบบ</p>
                            <h3 class="text-3xl font-extrabold text-gray-900 mt-2 group-hover:text-blue-600 transition-colors">{{ $totalModels }} <span class="text-sm font-medium text-gray-400">รุ่น</span></h3>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg group-hover:bg-blue-100 transition-colors">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 text-sm text-gray-400">พร้อมจำหน่าย</div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 transform hover:-translate-y-1 group relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-1 bg-yellow-400"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">สินค้าใกล้หมด</p>
                            <h3 class="text-3xl font-extrabold text-gray-900 mt-2 group-hover:text-yellow-600 transition-colors">{{ $lowStockModels }} <span class="text-sm font-medium text-gray-400">รายการ</span></h3>
                        </div>
                        <div class="p-3 bg-yellow-50 rounded-lg group-hover:bg-yellow-100 transition-colors">
                            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 text-sm text-yellow-600 font-medium">ควรเติมสต็อกเร็วๆ นี้</div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 transform hover:-translate-y-1 group relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-1 bg-red-500"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">สินค้าหมด (0)</p>
                            <h3 class="text-3xl font-extrabold text-gray-900 mt-2 group-hover:text-red-600 transition-colors">{{ $outOfStockModels }} <span class="text-sm font-medium text-gray-400">รายการ</span></h3>
                        </div>
                        <div class="p-3 bg-red-50 rounded-lg group-hover:bg-red-100 transition-colors">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 text-sm text-red-600 font-medium">สูญเสียโอกาสการขาย</div>
                </div>
            </div>

            {{-- 2. Main Content Panel --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                
                {{-- Toolbar / Filter Section --}}
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex items-center space-x-2">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                            <input type="text" placeholder="ค้นหารุ่นแบตเตอรี่..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm w-64 shadow-sm">
                        </div>
                        <select class="border border-gray-300 rounded-lg py-2 px-3 text-sm text-gray-600 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option>สถานะทั้งหมด</option>
                            <option>มีสินค้า</option>
                            <option>ใกล้หมด</option>
                            <option>หมดสต็อก</option>
                        </select>
                    </div>

                    <a href="{{ route('admin.stock.create') }}" class="inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-2 px-5 rounded-lg shadow-md transition-all transform hover:scale-105 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        รับสินค้าเข้าสต็อก
                    </a>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider font-semibold">
                                <th scope="col" class="py-4 px-6 text-left">รุ่นแบตเตอรี่</th>
                                <th scope="col" class="py-4 px-6 text-left">ปริมาณสต็อก (Visual)</th>
                                <th scope="col" class="py-4 px-6 text-center">จำนวน (ลูก)</th>
                                <th scope="col" class="py-4 px-6 text-center">สถานะ</th>
                                <th scope="col" class="py-4 px-6 text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($batteryModels as $model)
                                <tr class="hover:bg-blue-50/30 transition-colors duration-150 group">
                                    {{-- Column: Model Name --}}
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">
                                                {{ substr($model->battery_model, 0, 1) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900">{{ $model->battery_model }}</div>
                                                <div class="text-xs text-gray-500">ID: {{ $model->id ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Column: Stock Visual Bar (Gimmick) --}}
                                    <td class="py-4 px-6 whitespace-nowrap align-middle w-1/4">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-200 overflow-hidden">
                                            {{-- คำนวณความยาวกราฟแบบง่ายๆ (สมมติเต็มที่ 20 ลูก เพื่อความสวยงาม) --}}
                                            @php
                                                $percent = min(($model->in_stock_count / 20) * 100, 100);
                                                $barColor = $model->in_stock_count == 0 ? 'bg-gray-300' : ($model->in_stock_count < 10 ? 'bg-yellow-400' : 'bg-green-500');
                                            @endphp
                                            <div class="{{ $barColor }} h-2.5 rounded-full transition-all duration-1000 ease-out" style="width: {{ $percent }}%"></div>
                                        </div>
                                    </td>

                                    {{-- Column: Count Number --}}
                                    <td class="py-4 px-6 whitespace-nowrap text-center">
                                        <span class="text-lg font-bold {{ $model->in_stock_count == 0 ? 'text-gray-400' : 'text-gray-700' }}">
                                            {{ $model->in_stock_count }}
                                        </span>
                                    </td>

                                    {{-- Column: Status Badge --}}
                                    <td class="py-4 px-6 whitespace-nowrap text-center">
                                        @if ($model->in_stock_count == 0)
                                            <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-50 text-red-600 border border-red-200">
                                                <span class="w-2 h-2 mr-1.5 bg-red-500 rounded-full"></span> หมดสต็อก
                                            </span>
                                        @elseif ($model->in_stock_count < 10)
                                            <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">
                                                <span class="w-2 h-2 mr-1.5 bg-yellow-500 rounded-full animate-pulse"></span> ใกล้หมด
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-50 text-green-700 border border-green-200">
                                                <span class="w-2 h-2 mr-1.5 bg-green-500 rounded-full"></span> มีสินค้า
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Column: Action --}}
                                    <td class="py-4 px-6 whitespace-nowrap text-center text-sm font-medium">
                                        <a href="{{ route('admin.stock.show', ['battery_model' => $model->battery_model]) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded transition-colors">
                                            ดูรายละเอียด
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-500">
                                            <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                            <p class="text-base font-medium">ไม่พบข้อมูลสต็อกแบตเตอรี่</p>
                                            <p class="text-sm">ลองเพิ่มสินค้าใหม่ดูสิ</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination Placeholder (ถ้ามี paginate ใส่ตรงนี้) --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-sm text-gray-500 flex justify-between items-center">
                   <span>แสดง {{ count($batteryModels) }} รายการ</span>
                   {{-- {{ $batteryModels->links() }} --}}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
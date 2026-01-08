<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-gray-800 tracking-wider">
            {{ __('ภาพรวมแดชบอร์ด') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- ########## START: Stat Cards ########## --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

                {{-- Card 1: อุปกรณ์ทั้งหมด --}}
                <div class="overflow-hidden bg-white rounded-lg shadow-md">
                    <div class="flex items-center justify-between p-6">
                        <div>
                            <h3 class="text-3xl font-bold text-blue-500">{{ $totalDevices }}</h3>
                            <p class="mt-1 text-sm text-gray-500">อุปกรณ์ทั้งหมด</p>
                        </div>
                        <div class="text-blue-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Card 2: แบตเตอรี่ปกติ --}}
                <div class="overflow-hidden bg-white rounded-lg shadow-md">
                    <div class="flex items-center justify-between p-6">
                        <div>
                            <h3 class="text-3xl font-bold text-green-500">{{ $normalBatteryDevices }}</h3>
                            <p class="mt-1 text-sm text-gray-500">แบตเตอรี่ปกติ</p>
                        </div>
                        <div class="text-green-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Card 3: แบตเตอรี่ต่ำ --}}
                <div class="overflow-hidden bg-white rounded-lg shadow-md">
                    <div class="flex items-center justify-between p-6">
                        <div>
                            <h3 class="text-3xl font-bold text-red-500">{{ $lowBatteryDevices }}</h3>
                            <p class="mt-1 text-sm text-gray-500">อุปกรณ์แบตเตอรี่ต่ำ</p>
                        </div>
                        <div class="text-red-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0 1.933-.513 3.734-1.393 5.273m-3.32-8.546A8.962 8.962 0 0012 5.5c-1.933 0-3.734.513-5.273 1.393m10.546 8.546A8.962 8.962 0 0112 18.5c-1.933 0-3.734-.513-5.273-1.393m0 0A8.962 8.962 0 015.5 12c0-1.933.513-3.734 1.393-5.273m0 10.546V21m0-11.137V3M12 21v-2.086m0-11.828V3" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
            {{-- ########## END: Stat Cards ########## --}}

            {{-- เพิ่มเติม: อาจจะเพิ่มตารางแสดงรายการอุปกรณ์ล่าสุด 5 รายการที่นี่ในอนาคต --}}
            <div class="p-6 mt-8 text-center text-gray-500 bg-white rounded-lg shadow-md">
                ดูรายละเอียดอุปกรณ์ทั้งหมดได้ที่เมนู <a href="{{ route('devices.index') }}" class="text-blue-500 underline">ข้อมูลแบตเตอรี่</a>
            </div>

        </div>
    </div>
</x-app-layout>

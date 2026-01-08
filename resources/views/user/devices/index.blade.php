<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            อุปกรณ์ของฉัน
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="p-6 text-gray-800">

                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">รายการอุปกรณ์ของคุณ</h3>
                </div>

                {{-- Grid for cards --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @forelse ($devices as $device)
                    <div class="overflow-hidden bg-white rounded-lg shadow-md">
                        <div class="p-4 font-mono text-lg text-white bg-gray-800">
                            {{ $device->uid }}
                        </div>
                        <div class="p-6 border-t border-gray-200">
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 uppercase">ยี่ห้อแบตเตอรี่</p>
                                <p class="text-xl text-gray-900">{{ $device->battery_brand ?? '-' }}</p>
                            </div>
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 uppercase">ความจุ (Ah)</p>
                                <p class="text-xl text-gray-900">{{ $device->capacity ?? '-' }}</p>
                            </div>
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 uppercase">แรงดันไฟฟ้า (V)</p>
                                <p class="text-xl text-gray-900">{{ $device->voltage ?? '-' }}</p>
                            </div>
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 uppercase">ทะเบียนรถ</p>
                                <p class="text-xl text-gray-900">{{ $device->car_license_plate ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <p class="text-sm text-gray-500">
                                วันเริ่มประกัน:
                                {{ $device->createAt ? \Carbon\Carbon::parse($device->createAt)->translatedFormat('d F Y') : '-' }}

                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3">
                        <div class="p-6 text-center text-gray-500 bg-white rounded-lg shadow-sm">
                            <p>คุณยังไม่มีข้อมูลอุปกรณ์ในระบบ</p>
                        </div>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

    {{-- 1. เปลี่ยน Header ให้เป็นของ User --}}
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            อุปกรณ์ของฉัน
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-800">

                    {{-- 2. เปลี่ยนหัวข้อ และลบปุ่ม "เพิ่มอุปกรณ์" ของ Admin ออกไป --}}
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">รายการอุปกรณ์ของคุณ</h3>
                    </div>

                    {{-- 3. ตารางแสดงผลที่ปรับให้เหมาะกับ User --}}
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-100">
                                    {{-- 4. เปลี่ยนหัวตารางให้แสดงข้อมูลที่ User สนใจ --}}
                                    <th class="p-3 text-left uppercase text-gray-600">UID</th>
                                    <th class="p-3 text-left uppercase text-gray-600">ยี่ห้อ</th>
                                    <th class="p-3 text-left uppercase text-gray-600">รุ่น</th>
                                    <th class="p-3 text-left uppercase text-gray-600">ความจุ</th>
                                    <th class="p-3 text-center uppercase text-gray-600">วันที่เพิ่มเข้าระบบ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($devices as $device)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    {{-- 5. แสดงข้อมูลจากคอลัมน์ที่ถูกต้อง --}}
                                    <td class="p-3 font-mono">{{ $device->uid }}</td>
                                    <td class="p-3">{{ $device->brand }}</td>
                                    <td class="p-3">{{ $device->model }}</td>
                                    <td class="p-3">{{ $device->capacity ?? '-' }}</td>
                                    <td class="p-3 text-center">{{ $device->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr id="no-devices-row">
                                    {{-- 6. เปลี่ยนข้อความเมื่อไม่พบข้อมูล --}}
                                    <td colspan="5" class="p-6 text-center text-gray-400">คุณยังไม่มีข้อมูลอุปกรณ์ในระบบ</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- 7. ไม่ต้องมีส่วน @push('scripts') หรือ @section('scripts') เพราะเราไม่ได้ใช้ Real-time หรือ JS ที่ซับซ้อน --}}
</x-app-layout>
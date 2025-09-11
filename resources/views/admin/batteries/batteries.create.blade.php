<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                จัดการข้อมูลอุปกรณ์ (Devices)
            </h2>
            {{-- ปุ่มนี้จะใช้ในส่วนที่ 2 --}}
            <a href="#" class="bg-yellow-400 text-black font-bold py-2 px-4 rounded-lg hover:bg-yellow-500 transition">
                + เพิ่มอุปกรณ์ใหม่
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">รายการอุปกรณ์ทั้งหมด</h3>

                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-3 text-left">ID</th>
                                <th class="p-3 text-left">UID</th>
                                <th class="p-3 text-left">สร้างเมื่อ (createAt)</th>
                                <th class="p-3 text-left">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($devices as $device)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3">{{ $device->id }}</td>
                                    <td class="p-3">{{ $device->uid }}</td>
                                    <td class="p-3">{{ $device->createAt ? \Carbon\Carbon::parse($device->createAt)->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td class="p-3">
                                        <a href="#" class="text-blue-600 hover:underline">แก้ไข</a>
                                        <a href="#" class="text-red-600 hover:underline ml-4">ลบ</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center p-6 text-gray-500">
                                        ไม่พบข้อมูลอุปกรณ์ในระบบ
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
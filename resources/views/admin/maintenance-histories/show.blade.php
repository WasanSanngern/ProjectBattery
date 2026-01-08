<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wide">
            {{ __('รายละเอียดประวัติการซ่อม') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-10">

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-1 font-semibold text-gray-600">อุปกรณ์ (UID)</div>
                            <div class="md:col-span-2 text-gray-900">{{ $maintenanceHistory->device->uid }}</div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-1 font-semibold text-gray-600">วันที่ซ่อม</div>
                            <div class="md:col-span-2 text-gray-900">{{ $maintenanceHistory->maintenance_date }}</div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-1 font-semibold text-gray-600">รายละเอียด</div>
                            <div class="md:col-span-2 text-gray-900 whitespace-pre-wrap">{{ $maintenanceHistory->description }}</div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-1 font-semibold text-gray-600">สถานะ</div>
                            <div class="md:col-span-2 text-gray-900">{{ $maintenanceHistory->status }}</div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.maintenance-histories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg shadow-md mr-4">
                            กลับไปที่รายการ
                        </a>
                        <a href="{{ route('admin.maintenance-histories.edit', $maintenanceHistory->id) }}" class="inline-flex items-center bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg shadow-md">
                            แก้ไข
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

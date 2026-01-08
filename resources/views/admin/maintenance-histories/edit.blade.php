<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wide">
            {{ __('แก้ไขประวัติการซ่อม') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-10">

                    <form action="{{ route('admin.maintenance-histories.update', $maintenanceHistory->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">

                            {{-- Device --}}
                            <div>
                                <label for="device_id" class="block text-sm font-medium text-gray-700">อุปกรณ์ (UID)</label>
                                <select name="device_id" id="device_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" required>
                                    @foreach ($devices as $device)
                                        <option value="{{ $device->id }}" {{ $maintenanceHistory->device_id == $device->id ? 'selected' : '' }}>
                                            {{ $device->uid }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Maintenance Date --}}
                            <div>
                                <label for="maintenance_date" class="block text-sm font-medium text-gray-700">วันที่ซ่อม</label>
                                <input type="date" name="maintenance_date" id="maintenance_date" value="{{ $maintenanceHistory->maintenance_date }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                            </div>

                            {{-- Description --}}
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">รายละเอียด</label>
                                <textarea name="description" id="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>{{ $maintenanceHistory->description }}</textarea>
                            </div>

                            {{-- Status --}}
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">สถานะ</label>
                                <input type="text" name="status" id="status" value="{{ $maintenanceHistory->status }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                            </div>

                        </div>

                        {{-- Form Actions --}}
                        <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.maintenance-histories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg shadow-md mr-4">
                                ยกเลิก
                            </a>
                            <button type="submit" class="inline-flex items-center bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-transform transform hover:scale-105">
                                อัปเดตประวัติ
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

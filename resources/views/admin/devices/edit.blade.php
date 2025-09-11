<x-app-layout>
    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            แก้ไขข้อมูลอุปกรณ์
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-100">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="mb-6 text-2xl font-bold text-gray-900">
                        แก้ไขอุปกรณ์: {{ $device->uid }}
                    </h3>

                    {{-- Form สำหรับแก้ไขข้อมูล --}}
                    <form method="POST" action="{{ route('admin.devices.update', $device->id) }}">
                        @csrf
                        @method('PUT') {{-- ใช้ PUT สำหรับการอัปเดต --}}

                        {{-- ฟิลด์ UID --}}
                        <div class="mb-4">
                            <label for="uid" class="block mb-2 text-sm font-bold text-gray-700">UID:</label>
                            <input type="text" id="uid" name="uid" value="{{ old('uid', $device->uid) }}"
    class="w-full px-3 py-2 leading-tight text-gray-800 bg-gray-200 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('uid') border-red-500 @enderror" readonly>
                            @error('uid')
                                <p class="mt-1 text-xs italic text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ฟิลด์ ยี่ห้อ (Brand) --}}
                        <div class="mb-4">
                            <label for="brand" class="block mb-2 text-sm font-bold text-gray-700">ยี่ห้อ:</label>
                            <input type="text" id="brand" name="brand" value="{{ old('brand', $device->brand) }}"
                                   class="w-full px-3 py-2 leading-tight text-gray-800 bg-gray-200 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('brand') border-red-500 @enderror">
                            @error('brand')
                                <p class="mt-1 text-xs italic text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ฟิลด์ รุ่น (Model) --}}
                        <div class="mb-4">
                            <label for="model" class="block mb-2 text-sm font-bold text-gray-700">รุ่น:</label>
                            <input type="text" id="model" name="model" value="{{ old('model', $device->model) }}"
                                   class="w-full px-3 py-2 leading-tight text-gray-800 bg-gray-200 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('model') border-red-500 @enderror">
                            @error('model')
                                <p class="mt-1 text-xs italic text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ฟิลด์ ความจุ (Capacity) --}}
                        <div class="mb-6">
                            <label for="capacity" class="block mb-2 text-sm font-bold text-gray-700">ความจุ:</label>
                            <input type="text" id="capacity" name="capacity" value="{{ old('capacity', $device->capacity) }}"
                                   class="w-full px-3 py-2 leading-tight text-gray-800 bg-gray-200 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('capacity') border-red-500 @enderror">
                            @error('capacity')
                                <p class="mt-1 text-xs italic text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ปุ่ม Submit และ Cancel --}}
                        <div class="flex items-center justify-start">
                            <button type="submit"
                                    class="px-4 py-2 font-bold text-white transition bg-gray-800 rounded-lg hover:bg-gray-700 focus:outline-none focus:shadow-outline">
                                บันทึกการแก้ไข
                            </button>
                            <a href="{{ route('admin.devices.index') }}"
                               class="inline-block ml-4 text-sm font-bold text-gray-600 align-baseline hover:text-gray-900">
                                ยกเลิก
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

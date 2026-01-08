<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
            </div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-wide">
                {{ __('ประวัติการซ่อมบำรุง') }}
            </h2>
        </div>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Card Container --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 relative">

                {{-- Decorative Top Bar --}}
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

                <div class="p-6 sm:px-8 py-8">

                    {{-- Card Header & Actions --}}
                    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">

                        {{-- Left: Title & Search --}}
                        <div class="w-full md:w-auto flex flex-col sm:flex-row items-center gap-4">
                            <h3 class="text-xl font-bold text-gray-800 whitespace-nowrap">
                                รายการซ่อมทั้งหมด <span class="text-sm font-normal text-gray-500">({{ $maintenanceHistories->total() }} รายการ)</span>
                            </h3>

                            {{-- Search Input (Optional UI) --}}
                            <div class="relative w-full sm:w-64">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </span>
                                <input type="text" placeholder="ค้นหาตามรหัสอุปกรณ์..." class="w-full py-2 pl-10 pr-4 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:bg-white transition-colors">
                            </div>
                        </div>

                        {{-- Right: Add Button --}}
                        <a href="{{ route('admin.maintenance-histories.create') }}"
                            class="group relative inline-flex items-center justify-center px-6 py-2.5 text-white font-bold transition-all duration-200 ease-in-out bg-gray-900 rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-gray-800 overflow-hidden whitespace-nowrap shrink-0">

                            {{-- Gradient Overlay Effect --}}
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-indigo-600 to-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>

                            {{-- Button Content --}}
                            <span class="relative flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                เพิ่มรายการซ่อม
                            </span>
                        </a>
                    </div>

                    {{-- Maintenance Histories Table --}}
                    <div class="overflow-hidden border border-gray-200 rounded-xl shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">อุปกรณ์ (UID)</th>
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">วันที่แจ้งซ่อม</th>
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">รายละเอียดปัญหา</th>
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">สถานะ</th>
                                    <th scope="col" class="py-4 px-6 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse ($maintenanceHistories as $history)
                                <tr class="group hover:bg-indigo-50/50 transition-colors duration-200">
                                    {{-- Device UID --}}
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="p-2 mr-3 bg-gray-100 rounded-md text-gray-500 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-semibold text-gray-900">{{ $history->device->uid }}</span>
                                        </div>
                                    </td>

                                    {{-- Date --}}
                                    <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($history->maintenance_date)->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    {{-- Description --}}
                                    <td class="py-4 px-6 text-sm text-gray-600">
                                        <div class="max-w-xs truncate" title="{{ $history->description }}">
                                            {{ $history->description }}
                                        </div>
                                    </td>

                                    {{-- Status Badge (Logic for coloring) --}}
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        @php
                                        $statusClass = match($history->status) {
                                        'Completed', 'เสร็จสิ้น', 'ปกติ' => 'bg-green-100 text-green-700 border-green-200',
                                        'Pending', 'รอซ่อม', 'รอตรวจสอบ' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'In Progress', 'กำลังซ่อม' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'Broken', 'เสีย', 'ยกเลิก' => 'bg-red-100 text-red-700 border-red-200',
                                        default => 'bg-gray-100 text-gray-700 border-gray-200',
                                        };
                                        @endphp
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $statusClass }}">
                                            {{ $history->status }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="py-4 px-6 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center space-x-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity duration-200">

                                            {{-- View Button --}}
                                            <a href="{{ route('admin.maintenance-histories.show', $history->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition-colors" title="ดูรายละเอียด">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>

                                            {{-- Edit Button --}}
                                            <a href="{{ route('admin.maintenance-histories.edit', $history->id) }}" class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 hover:text-yellow-700 transition-colors" title="แก้ไข">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>

                                            {{-- Delete Button --}}
                                            <form action="{{ route('admin.maintenance-histories.destroy', $history->id) }}" method="POST" class="inline" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 transition-colors" title="ลบ">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                {{-- Empty State --}}
                                <tr>
                                    <td colspan="5" class="text-center py-16">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="bg-gray-50 rounded-full p-4 mb-4">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-medium text-gray-900">ไม่พบข้อมูลประวัติการซ่อม</h3>
                                            <p class="text-gray-500 mt-1 mb-6">ยังไม่มีการบันทึกรายการซ่อมในขณะนี้</p>
                                            <a href="{{ route('admin.maintenance-histories.create') }}" class="text-indigo-600 font-medium hover:text-indigo-800 hover:underline">
                                                สร้างรายการใหม่ +
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-8 border-t border-gray-100 pt-6">
                        {{ $maintenanceHistories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
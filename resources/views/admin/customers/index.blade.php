<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wide">
            {{ __('จัดการข้อมูลลูกค้า') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Alert สำหรับแสดงข้อความ Success --}}
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                    <strong class="font-bold">สำเร็จ!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-10">
                    
                    {{-- ส่วนหัวของการ์ด --}}
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <h3 class="text-2xl font-bold text-gray-900">
                            รายชื่อลูกค้าทั้งหมด
                        </h3>
                        {{-- ปุ่มเพิ่มลูกค้าใหม่ --}}
                        <a href="{{-- {{ route('admin.customers.create') }} --}}" class="inline-flex items-center bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-transform transform hover:scale-105">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            เพิ่มลูกค้าใหม่
                        </a>
                    </div>

                    {{-- ตารางข้อมูลลูกค้า --}}
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">ชื่อ</th>
                                    <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">เบอร์โทร</th>
                                    <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">ที่อยู่</th>
                                    <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">อีเมล</th>
                                    <th scope="col" class="py-3.5 px-4 text-center text-sm font-semibold text-gray-600 uppercase tracking-wider">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($customers as $customer)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="py-4 px-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $customer->name }}</td>
                                        <td class="py-4 px-4 whitespace-nowrap text-sm text-gray-600">{{ $customer->phone ?? 'ไม่มีข้อมูล' }}</td>
                                        <td class="py-4 px-4 whitespace-nowrap text-sm text-gray-600 truncate max-w-xs">{{ $customer->address ?? 'ไม่มีข้อมูล' }}</td>
                                        <td class="py-4 px-4 whitespace-nowrap text-sm text-gray-600">{{ $customer->email }}</td>
                                        <td class="py-4 px-4 whitespace-nowrap text-center text-sm">
                                            <div class="flex items-center justify-center space-x-2">
                                                {{-- ปุ่มแก้ไข --}}
                                                <a href="{{-- {{ route('admin.customers.edit', $customer) }} --}}" class="inline-block px-3 py-1 bg-blue-500 text-white font-semibold rounded-md shadow-sm hover:bg-blue-600 transition-transform transform hover:scale-105">แก้ไข</a>
                                                {{-- ปุ่มลบ --}}
                                                <form method="POST" action="{{-- {{ route('admin.customers.destroy', $customer) }} --}}" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white font-semibold rounded-md shadow-sm hover:bg-red-700 transition-transform transform hover:scale-105">ลบ</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-10 text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                <p>ไม่พบข้อมูลลูกค้า</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

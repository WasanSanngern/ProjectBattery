<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wider">
            {{ __('แดชบอร์ดผู้ดูแลระบบ') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ########## START: Stat Cards ########## --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Card 1: อุปกรณ์ทั้งหมด --}}
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-blue-500">{{ $totalDevices }}</h3>
                            <p class="text-sm text-gray-500 mt-1">อุปกรณ์ทั้งหมด</p>
                        </div>
                        <div class="text-blue-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Card 2: ลูกค้าทั้งหมด --}}
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-green-500">{{ $totalCustomers }}</h3>
                            <p class="text-sm text-gray-500 mt-1">ลูกค้าทั้งหมด</p>
                        </div>
                        <div class="text-green-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
            {{-- ########## END: Stat Cards ########## --}}


            {{-- ########## START: Recent Customers Table ########## --}}
            <div class="mt-8">
                <h3 class="text-lg font-medium text-gray-700 mb-4">ลูกค้ารายล่าสุด</h3>
                <div class="bg-white rounded-lg shadow-md overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ชื่อ
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    อีเมล
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    วันที่ลงทะเบียน
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($recentCustomers as $customer)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $customer->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $customer->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $customer->created_at->timezone('Asia/Bangkok')->format('d M Y, H:i') }}
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">
                                    ไม่พบข้อมูลลูกค้ารายล่าสุด
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- ########## END: Recent Customers Table ########## --}}

        </div>
    </div>
</x-app-layout>
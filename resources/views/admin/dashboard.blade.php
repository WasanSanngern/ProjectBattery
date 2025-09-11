<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wider">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12">
        <div class="sm:px-6 lg:px-8">

            {{-- Success Alert (คงไว้เหมือนเดิม) --}}
            @if (session('success'))
            {{-- โค้ดส่วน Alert ของคุณ --}}
            @endif

            {{-- ########## START: ส่วนเนื้อหาหลัก ########## --}}

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-yellow-500">$30200</h3>
                            <p class="text-sm text-gray-500 mt-1">Total Batteries</p>
                        </div>
                        <div class="text-yellow-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.83 1M9 14a4 4 0 01-1-7.747" />
                            </svg>
                        </div>
                    </div>
                    <div class="bg-yellow-500 px-6 py-3 text-white text-sm">
                        <span>10% changes on profit</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-red-500">145</h3>
                            <p class="text-sm text-gray-500 mt-1">Task</p>
                        </div>
                        <div class="text-red-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="bg-red-500 px-6 py-3 text-white text-sm">
                        <span>28% task performance</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-green-500">290+</h3>
                            <p class="text-sm text-gray-500 mt-1">Page Views</p>
                        </div>
                        <div class="text-green-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="bg-green-500 px-6 py-3 text-white text-sm">
                        <span>10k daily views</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-blue-500">500</h3>
                            <p class="text-sm text-gray-500 mt-1">Downloads</p>
                        </div>
                        <div class="text-blue-500 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.085a2 2 0 00-1.736.92L5.5 8m7 2v5m0 0v5m0-5h-5" />
                            </svg>
                        </div>
                    </div>
                    <div class="bg-blue-500 px-6 py-3 text-white text-sm">
                        <span>1k download in App store</span>
                    </div>
                </div>

            </div>
            {{-- ########## END: ส่วนเนื้อหาหลัก ########## --}}

        </div>
    </div>
</x-app-layout>
<nav class="fixed top-0 left-0 h-screen w-64 bg-gray-900 border-r border-gray-800 flex flex-col">
    {{-- Logo --}}
    <div class="shrink-0 flex items-center justify-center h-20 border-b border-gray-800">
        <a href="{{ route('home') }}">
            <x-application-logo class="block h-10 w-auto fill-current text-white" />
        </a>
    </div>

    {{-- ส่วนของเมนูหลัก: ใช้ flex-grow เพื่อดันส่วน logout ไปด้านล่าง --}}
    <div class="flex-grow">
        <div class="flex flex-col space-y-2 mt-4 px-4">
            @auth
                @if (Auth::user()->usertype == 'admin')
                    {{-- เมนูสำหรับ Admin --}}
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        <span>{{ __('แดชบอร์ด') }}</span>
                    </a>
                    <a href="{{ route('admin.pos.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.pos.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        <span>{{ __('สร้างรายการขาย') }}</span>
                    </a>
                    <a href="{{ route('admin.stock.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.stock.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4M4 7s-2 2-2 4" /></svg>
                        <span>{{ __('จัดการสต็อก') }}</span>
                    </a>
                    <a href="{{ route('admin.devices.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.devices.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 10V6a2 2 0 00-2-2H8a2 2 0 00-2 2v4h12zM18 10a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4a2 2 0 012-2h12z" /></svg>
                        <span>{{ __('จัดการอุปกรณ์') }}</span>
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21a6 6 0 00-9-5.197M15 11a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        <span>{{ __('จัดการลูกค้า') }}</span>
                    </a>
                     <a href="{{ route('admin.employees.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.employees.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.122-1.28-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.122-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        <span>{{ __('จัดการพนักงาน') }}</span>
                    </a>
                    <a href="{{ route('admin.maintenance-histories.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.maintenance-histories.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        <span>{{ __('ประวัติการซ่อม') }}</span>
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('admin.profile.edit') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ __('โปรไฟล์') }}</span>
                    </a>
                @else
                    {{-- เมนูสำหรับ User ทั่วไป --}}
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        <span>{{ __('แดชบอร์ด') }}</span>
                    </a>
                    <a href="{{ route('devices.index') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('devices.index') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 10V6a2 2 0 00-2-2H8a2 2 0 00-2 2v4h12zM18 10a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4a2 2 0 012-2h12z" /></svg>
                        <span>{{ __('ข้อมูลแบตเตอรี่') }}</span>
                    </a>
                    {{-- [ADD] Add Profile link for regular users --}}
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('profile.edit') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ __('โปรไฟล์') }}</span>
                    </a>
                @endif
            @endauth
        </div>
    </div>

    {{-- ส่วน Logout: จะถูกดันไปอยู่ล่างสุดเสมอ --}}
    <div class="px-4 pb-4">
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-red-500 hover:text-white transition-colors">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span>{{ __('ออกจากระบบ') }}</span>
                </button>
            </form>
        @endauth
    </div>
</nav>

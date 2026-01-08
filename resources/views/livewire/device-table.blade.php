<div>
    <!-- Notification Modal -->
    <div x-data="{ showNotification: @entangle('showNotification') }" x-show="showNotification" style="display: none;"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
        <div @click.away="showNotification = false" class="bg-white rounded-lg shadow-xl transform transition-all sm:max-w-lg sm:w-full p-6">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100">
                    <svg class="h-8 w-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                </div>
                <h3 class="text-2xl leading-6 font-bold text-gray-900 mt-4">มีอุปกรณ์ใหม่เข้าสู่ระบบ</h3>
                @if ($notificationDevice)
                    <div class="mt-4 px-7 py-3">
                        <p class="text-lg text-gray-700">UID: <span class="font-mono bg-gray-100 p-1 rounded">{{ $notificationDevice['uid'] }}</span></p>
                    </div>
                @endif
                <div class="items-center px-4 py-3 mt-4">
                    <button @click="showNotification = false" class="px-6 py-3 bg-yellow-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-300">รับทราบ</button>
                </div>
            </div>
        </div>
    </div>

    <div class="-mx-4 sm:-mx-8 px-4 sm:px-8 py-4 overflow-x-auto">
        <div class="inline-block min-w-full shadow rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">UID</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">สร้างเมื่อ</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-gray-600 uppercase">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($devices as $device)
                        <tr wire:key="{{ $device->id }}">
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $device->uid }}</td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $device->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                                <form action="{{ route('admin.devices.destroy', $device) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">ไม่พบข้อมูลอุปกรณ์ในระบบ</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-5 bg-white border-t">
                {{ $devices->links() }}
            </div>
        </div>
    </div>
</div>

<x-app-layout>
    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            จัดการข้อมูลอุปกรณ์ (Real-time)
        </h2>
    </x-slot>

    {{-- Toast Notification --}}
    <div x-data="{
            show: false,
            uid: '',
            init() {
                window.addEventListener('show-notification', event => {
                    this.uid = event.detail.uid;
                    this.show = true;
                    setTimeout(() => this.show = false, 5000);
                });
            }
        }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-x-8"
        x-transition:enter-end="opacity-100 transform translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 transform translate-x-0"
        x-transition:leave-end="opacity-0 transform translate-x-8"
        class="fixed top-20 right-5 z-50 p-4 bg-green-500 border border-green-600 rounded-lg shadow-lg text-white"
        style="display: none;">
        <div>
            <strong class="font-bold">Device Update!</strong>
            <p>UID: <span x-text="uid"></span></p>
        </div>
    </div>

    <div class="py-12 bg-gray-100" x-data="deviceManager">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-800">

                    {{-- ตารางอุปกรณ์ --}}
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">รายการอุปกรณ์ทั้งหมด</h3>
                        <a href="{{ route('admin.devices.create') }}"
                            class="px-4 py-2 font-bold text-white transition bg-gray-800 rounded-lg hover:bg-gray-700 shadow-md">
                            + เพิ่มอุปกรณ์ใหม่
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-100">
                                    <th class="p-3 text-left uppercase text-gray-600">ID</th>
                                    <th class="p-3 text-left uppercase text-gray-600">UID</th>
                                    <th class="p-3 text-center uppercase text-gray-600">วันหมดอายุ</th>
                                    <th class="p-3 text-center uppercase text-gray-600">สร้างเมื่อ</th>
                                    <th class="p-3 text-left uppercase text-gray-600">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody id="devices-tbody">
                                @forelse ($devices as $device)
                                <tr id="device-{{ $device->uid }}" class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="p-3">{{ $device->id }}</td>
                                    <td class="p-3 font-mono">{{ $device->uid }}</td>
                                    <td class="p-3 text-center">{{ \Carbon\Carbon::parse($device->createAt)->addMonths(6)->format('d/m/Y') }}</td>
                                    <td class="p-3 text-center">{{ \Carbon\Carbon::parse($device->createAt)->format('d/m/Y H:i') }}</td>
                                    <td class="p-3 whitespace-nowrap">
                                        <button type="button" @click="openModal = true; device = {{ $device->toJson() }}; editAction = '{{ route('admin.devices.update', $device->id) }}';" class="text-blue-500 hover:underline">
                                            แก้ไข
                                        </button>
                                        <form action="{{ route('admin.devices.destroy', $device->id) }}" method="POST" class="inline-block delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-4 text-red-500 hover:underline">ลบ</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr id="no-devices-row">
                                    <td colspan="5" class="p-6 text-center text-gray-400">ไม่พบข้อมูลอุปกรณ์ในระบบ</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Content --}}
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" style="display: none;">
            {{-- ... โค้ด Modal ของคุณ ... --}}
        </div>
    </div>

    @push('scripts')
    <script type="module">
        document.addEventListener('DOMContentLoaded', function() {
            if (window.Echo) {
                window.Echo.private('admin-dashboard')
                    .listen('DeviceUpdated', (e) => {
                        // Toast notification เฉพาะ UID
                        window.dispatchEvent(new CustomEvent('show-notification', {
                            detail: {
                                uid: e.uid
                            }
                        }));

                        const tableBody = document.getElementById('devices-tbody');
                        const existingRow = document.getElementById(`device-${e.uid}`);
                        const noDeviceRow = document.getElementById('no-devices-row');

                        if (noDeviceRow) noDeviceRow.remove();

                        if (!existingRow) {
                            const newRow = tableBody.insertRow(0);
                            newRow.id = `device-${e.uid}`;
                            newRow.className = 'border-b border-gray-200 hover:bg-gray-50 bg-green-100';
                            setTimeout(() => newRow.classList.remove('bg-green-100'), 2500);

                            const now = new Date();
                            const formattedNow = `${now.getDate().toString().padStart(2,'0')}/${(now.getMonth()+1).toString().padStart(2,'0')}/${now.getFullYear()} ${now.getHours().toString().padStart(2,'0')}:${now.getMinutes().toString().padStart(2,'0')}`;
                            const expireDate = new Date(e.expireAt);
                            const formattedExpire = `${expireDate.getDate().toString().padStart(2,'0')}/${(expireDate.getMonth()+1).toString().padStart(2,'0')}/${expireDate.getFullYear()}`;

                            newRow.innerHTML = `
                                <td class="p-3">New</td>
                                <td class="p-3 font-mono">${e.uid}</td>
                                <td class="p-3 text-center">${formattedExpire}</td>
                                <td class="p-3 text-center">${formattedNow}</td>
                                <td class="p-3 whitespace-nowrap">
                                    <a href="#" class="text-gray-400 cursor-not-allowed">แก้ไข</a>
                                    <span class="ml-4 text-gray-400">ลบ</span>
                                </td>
                            `;
                        }
                    });
            } else {
                console.error("Laravel Echo not found. Run 'npm install' และ 'npm run dev'.");
            }
        });
    </script>
    @endpush

    @section('scripts')
    <script src="{{ mix('js/app.js') }}"></script>
    @endsection
</x-app-layout>
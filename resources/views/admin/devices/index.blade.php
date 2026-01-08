<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-lg shadow-lg text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                </svg>
            </div>
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight tracking-wide">
                {{ __('จัดการข้อมูลอุปกรณ์') }}
                <span class="text-sm font-medium text-indigo-500 ml-2 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100">Smart Device Control</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen"> <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100"> <div class="p-6 text-gray-900">
                    <div x-data="deviceManager({{ json_encode($devices) }}, {{ json_encode($users) }})" x-init="init()" class="container mx-auto px-4 sm:px-8">

                        <div x-show="showNotification"
                             style="display: none;"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-gray-900 bg-opacity-60 backdrop-blur-sm overflow-y-auto h-full w-full flex items-center justify-center z-50"> <div class="bg-white rounded-2xl shadow-2xl transform transition-all sm:max-w-lg sm:w-full border border-gray-100"
                                 @click.away="showNotification = false; resetForm()"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                                
                                <form @submit.prevent="saveDeviceDetails">
                                    <div class="relative bg-gradient-to-r from-indigo-500 to-purple-600 h-24 rounded-t-2xl flex items-center justify-center">
                                        <div class="absolute -bottom-8 bg-white p-2 rounded-full shadow-lg">
                                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-yellow-50 border-2 border-yellow-100">
                                                <svg class="h-8 w-8 text-yellow-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pt-12 px-8 pb-8">
                                        <div class="text-center">
                                            <h3 class="text-2xl font-extrabold text-gray-800" x-text="modalTitle"></h3>
                                            <p class="mt-2 text-sm text-gray-500">
                                                รหัสอุปกรณ์ (UID): <span x-text="notificationUid" class="font-mono text-indigo-600 font-bold bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100"></span>
                                            </p>
                                        </div>

                                        <div class="mt-6 space-y-4">
                                            <div class="group">
                                                <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-1">ผู้ใช้งาน</label>
                                                <select x-model="formData.user_id" id="user_id" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all duration-200 hover:border-indigo-300">
                                                    <option value="">-- เลือกผู้ใช้งาน --</option>
                                                    <template x-for="user in users" :key="user.id">
                                                        <option :value="user.id" x-text="user.name"></option>
                                                    </template>
                                                </select>
                                            </div>
                                            
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label for="battery_brand" class="block text-sm font-semibold text-gray-700 mb-1">ยี่ห้อแบตเตอรี่</label>
                                                    <input type="text" x-model="formData.battery_brand" id="battery_brand" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all duration-200 hover:border-indigo-300" placeholder="ระบุยี่ห้อ">
                                                </div>
                                                <div>
                                                    <label for="capacity" class="block text-sm font-semibold text-gray-700 mb-1">ความจุ (Ah)</label>
                                                    <input type="text" x-model="formData.capacity" id="capacity" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all duration-200 hover:border-indigo-300" placeholder="เช่น 100">
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label for="voltage" class="block text-sm font-semibold text-gray-700 mb-1">แรงดันไฟฟ้า (V)</label>
                                                    <input type="text" x-model="formData.voltage" id="voltage" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all duration-200 hover:border-indigo-300" placeholder="เช่น 12">
                                                </div>
                                                <div>
                                                    <label for="car_license_plate" class="block text-sm font-semibold text-gray-700 mb-1">ทะเบียนรถยนต์</label>
                                                    <input type="text" x-model="formData.car_license_plate" id="car_license_plate" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all duration-200 hover:border-indigo-300" placeholder="กข 1234">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-gray-100">
                                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg border border-transparent shadow-md px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-base font-medium text-white hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto transition-all duration-200 transform hover:scale-105 active:scale-95">
                                            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            บันทึกข้อมูล
                                        </button>
                                        <button type="button" @click="showNotification = false; resetForm()" class="mt-3 w-full inline-flex items-center justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 sm:mt-0 sm:ml-3 sm:w-auto transition-all duration-200">
                                            ยกเลิก
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>


                        <div class="py-4">
                            <div class="flex flex-row mb-4 justify-between w-full items-center border-b border-gray-100 pb-4">
                                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                                    <span class="bg-indigo-100 text-indigo-600 p-2 rounded-full mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                        </svg>
                                    </span>
                                    รายการอุปกรณ์ทั้งหมด
                                </h2>
                                <span class="text-xs font-semibold text-gray-400 bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
                                    Live Update
                                </span>
                            </div>

                            <div class="-mx-4 sm:-mx-8 px-4 sm:px-8 py-4 overflow-x-auto">
                                <div class="inline-block min-w-full shadow-lg rounded-xl overflow-hidden border border-gray-200">
                                    <table class="min-w-full leading-normal">
                                        <thead>
                                            <tr>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">UID</th>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ยี่ห้อแบตเตอรี่</th>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ความจุ (Ah)</th>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">แรงดัน (V)</th>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ทะเบียนรถยนต์</th>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">วันเริ่มประกัน</th>
                                                <th class="px-5 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">จัดการ</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white">
                                            <template x-for="(device, index) in devices" :key="device.id">
                                                <tr class="hover:bg-indigo-50 transition-colors duration-150 ease-in-out group">
                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm font-medium text-gray-700">
                                                        <div class="flex items-center">
                                                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-100 text-indigo-500 flex items-center justify-center mr-3 font-bold text-xs" x-text="index + 1"></div>
                                                            <span x-text="device.uid" class="font-mono text-indigo-600"></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm font-medium text-gray-600" x-text="device.battery_brand || '-'"></td>
                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm" x-text="device.capacity || '-'"></td>
                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm" x-text="device.voltage || '-'"></td>
                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm">
                                                        <span class="px-2 py-1 bg-gray-100 rounded text-gray-600 font-semibold text-xs" x-text="device.car_license_plate || '-'"></span>
                                                    </td>
                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800" x-text="device.updateAt">
                                                        </span>
                                                    </td>

                                                    <td class="px-5 py-4 border-b border-gray-100 text-sm text-center">
                                                        <div class="flex justify-center items-center space-x-3 opacity-80 group-hover:opacity-100 transition-opacity">
                                                            <button @click="editDevice(device)" type="button" class="text-yellow-500 hover:text-yellow-600 transform hover:scale-110 transition-transform duration-200 bg-yellow-50 p-2 rounded-full hover:bg-yellow-100 shadow-sm">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                </svg>
                                                            </button>
                                                            <form :action="`/admin/devices/${device.id}`" method="POST" @submit.prevent="confirmDelete($event)" class="inline-block">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-red-500 hover:text-red-600 transform hover:scale-110 transition-transform duration-200 bg-red-50 p-2 rounded-full hover:bg-red-100 shadow-sm">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template x-if="devices.length === 0">
                                                <tr>
                                                    <td colspan="7" class="px-5 py-10 border-b border-gray-200 bg-white text-center">
                                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                                            <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            <span class="text-lg font-medium">ไม่พบข้อมูลอุปกรณ์ในระบบ</span>
                                                            <span class="text-sm mt-1">รอการเชื่อมต่อจากอุปกรณ์ใหม่...</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>

                                    <div class="px-5 py-5 bg-gray-50 border-t border-gray-200 flex flex-col xs:flex-row items-center xs:justify-between">
                                        <div x-html="paginationLinks" class="flex items-center space-x-1"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function deviceManager(initialDevices, users) {
            const formatDate = (dateString) => {
                if (!dateString) return 'N/A';
                return new Date(dateString).toLocaleDateString('th-TH', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                });
            };

            const processDevices = (devices) => {
                return devices.map(device => ({
                    ...device,
                    expires_at_formatted: formatDate(device.expires_at)
                }));
            };
            
            return {
                devices: processDevices(initialDevices.data) || [],
                users: users || [],
                paginationLinks: initialDevices.links ? initialDevices.links.map(link => {
                    const label = isNaN(link.label) ? link.label.replace('&laquo;', '«').replace('&raquo;', '»') : link.label;
                    return `<a href="${link.url || '#'}" 
                           class="text-sm ${ link.active ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-100 text-gray-800'} font-semibold py-2 px-4 ${ link.url ? '' : 'opacity-50 cursor-not-allowed'}"
                           @click.prevent="fetchDevices(link.url)" 
                           ${!link.url ? 'disabled' : ''} >${label}</a>`;
                }).join('') : '',
                showNotification: false,
                notificationUid: '',
                notificationDeviceId: null,
                modalTitle: 'เพิ่มข้อมูลอุปกรณ์',
                formData: {
                    user_id: '',
                    battery_brand: '',
                    capacity: '',
                    voltage: '',
                    car_license_plate: ''
                },

                fetchDevices(url) {
                    if (!url) return;
                    fetch(url)
                        .then(response => response.json())
                        .then(data => {
                            this.devices = processDevices(data.data);
                            this.paginationLinks = data.links.map(link => {
                                const label = isNaN(link.label) ? link.label.replace('&laquo;', '«').replace('&raquo;', '»') : link.label;
                                return `<a href="${link.url || '#'}" 
                                       class="text-sm ${ link.active ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-100 text-gray-800'} font-semibold py-2 px-4 ${ link.url ? '' : 'opacity-50 cursor-not-allowed'}" 
                                       @click.prevent="fetchDevices(link.url)" 
                                       ${!link.url ? 'disabled' : ''} >${label}</a>`;
                            }).join('');
                        });
                },

                saveDeviceDetails() {
                    fetch(`/admin/devices/${this.notificationDeviceId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify(this.formData)
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => {
                                    throw err;
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            const index = this.devices.findIndex(d => d.id === this.notificationDeviceId);
                            if (index !== -1) {
                                this.devices.splice(index, 1, processDevices([data.data])[0]);
                            }
                            this.showNotification = false;
                            this.resetForm();
                            Swal.fire({
                                title: 'สำเร็จ!',
                                text: 'บันทึกข้อมูลอุปกรณ์เรียบร้อยแล้ว',
                                icon: 'success',
                                confirmButtonText: 'ตกลง'
                            });
                        })
                        .catch(error => {
                            console.error('There has been a problem with your fetch operation:', error);
                            Swal.fire({
                                title: 'เกิดข้อผิดพลาด!',
                                text: 'ไม่สามารถบันทึกข้อมูลได้: ' + (error.message || 'Unknown error'),
                                icon: 'error',
                                confirmButtonText: 'ตกลง'
                            });
                        });
                },

                resetForm() {
                    this.formData = {
                        user_id: '',
                        battery_brand: '',
                        capacity: '',
                        voltage: '',
                        car_license_plate: ''
                    };
                },

                editDevice(device) {
                    this.modalTitle = 'แก้ไขข้อมูลอุปกรณ์';
                    this.notificationDeviceId = device.id;
                    this.notificationUid = device.uid;
                    this.formData.user_id = device.user_id;
                    this.formData.battery_brand = device.battery_brand;
                    this.formData.capacity = device.capacity;
                    this.formData.voltage = device.voltage;
                    this.formData.car_license_plate = device.car_license_plate;
                    this.showNotification = true;
                },

                confirmDelete(event) {
                    Swal.fire({
                        title: 'คุณแน่ใจหรือไม่?',
                        text: "คุณจะไม่สามารถกู้คืนข้อมูลนี้ได้!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'ใช่, ลบเลย!',
                        cancelButtonText: 'ยกเลิก'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            event.target.submit();
                        }
                    })
                },

                init() {
                    const meta = document.createElement('meta');
                    meta.name = "csrf-token";
                    meta.content = "{{ csrf_token() }}";
                    document.head.appendChild(meta);

                    setInterval(() => {
                        let latestId = this.devices.length > 0 ? this.devices[0].id : 0;
                        fetch(`/admin/devices/latest?since=${latestId}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data && data.data && Array.isArray(data.data) && data.data.length > 0) {
                                    const currentIds = new Set(this.devices.map(d => d.id));
                                    const newDevices = data.data.filter(d => !currentIds.has(d.id));
                                    if (newDevices.length > 0) {
                                        this.devices.unshift(...processDevices(newDevices));

                                        this.modalTitle = 'เพิ่มข้อมูลอุปกรณ์';
                                        this.notificationUid = newDevices[0].uid;
                                        this.notificationDeviceId = newDevices[0].id;
                                        this.resetForm();
                                        this.showNotification = true;
                                    }
                                }
                            });
                    }, 5000);
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
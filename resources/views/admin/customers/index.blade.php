<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-extrabold text-2xl text-indigo-800 drop-shadow-sm leading-tight tracking-wide">
                {{ __('✨ จัดการข้อมูลลูกค้า') }}
            </h2>
            <span class="text-sm font-medium text-gray-500 bg-white px-3 py-1 rounded-full shadow-sm border border-gray-100 whitespace-nowrap">
                ระบบจัดการฐานข้อมูล V.1
            </span>
        </div>
    </x-slot>

    @push('styles')
    <style>
        /* Custom Font for nice reading */
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Sarabun', sans-serif;
        }

        /* --- SweetAlert Customization (Playful Theme) --- */
        .swal-form-group {
            margin-bottom: 1rem;
        }

        .swal-form-group label {
            display: block;
            text-align: left;
            margin-bottom: 0.35rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: #4B5563;
        }

        .swal2-popup {
            border-radius: 1.5rem !important;
            /* โค้งมนกว่าเดิม */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        }

        .swal2-html-container {
            overflow: visible !important;
        }

        .swal-form .swal2-input,
        .swal-form .swal2-textarea,
        .swal-form .swal2-select {
            border: 2px solid #E5E7EB !important;
            /* ขอบหนาขึ้นนิดหน่อย */
            border-radius: 0.75rem !important;
            padding: 0.6rem 1rem !important;
            font-size: 0.95rem !important;
            width: 100% !important;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background-color: #F9FAFB;
        }

        /* Custom Dropdown Arrow */
        .swal-form .swal2-select {
            background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="%236366f1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>');
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.25rem;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .swal-form .swal2-input:focus,
        .swal-form .swal2-textarea:focus,
        .swal-form .swal2-select:focus {
            border-color: #6366F1 !important;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
            outline: none !important;
        }

        .swal2-styled.swal2-confirm {
            background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%) !important;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
            border-radius: 0.5rem !important;
            padding: 0.7rem 2rem !important;
            font-weight: 600 !important;
        }

        .swal2-styled.swal2-confirm:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 8px -1px rgba(79, 70, 229, 0.4);
        }

        .swal2-styled.swal2-cancel {
            background-color: #F3F4F6 !important;
            color: #4B5563 !important;
            border-radius: 0.5rem !important;
            padding: 0.7rem 1.5rem !important;
            font-weight: 600 !important;
        }

        .swal2-styled.swal2-cancel:hover {
            background-color: #E5E7EB !important;
        }

        .swal2-title {
            font-size: 1.75rem !important;
            color: #1F2937 !important;
            margin-bottom: 1.5rem !important;
        }

        /* Table Row Animation */
        tr.hover-scale:hover td {
            background-color: #EEF2FF;
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
    </style>
    @endpush

    {{-- Page Content --}}
    <div class="py-12 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-2xl sm:rounded-3xl border border-white/50 relative">

                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"></div>

                <div class="p-8 sm:px-12 relative z-10">

                    {{-- Card Header --}}
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="p-3 bg-indigo-100 rounded-xl text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">รายชื่อลูกค้า</h3>
                                <p class="text-sm text-gray-500">จัดการข้อมูลและที่อยู่ลูกค้าทั้งหมด</p>
                            </div>
                        </div>

                        <button id="create-customer-btn" disabled
                            class="group relative inline-flex items-center justify-center px-6 py-3 text-base font-bold text-white transition-all duration-200 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg hover:shadow-indigo-500/30 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden">
                            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                            <span class="relative flex items-center">
                                <svg class="w-5 h-5 mr-2 animate-spin" id="loading-icon" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span id="btn-text">กำลังโหลดระบบ...</span>
                            </span>
                        </button>
                    </div>

                    {{-- Customers Table --}}
                    <div class="overflow-hidden bg-white border border-gray-100 rounded-2xl shadow-sm ring-1 ring-black ring-opacity-5">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ลูกค้า</th>
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ติดต่อ</th>
                                    <th scope="col" class="py-4 px-6 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ที่อยู่</th>
                                    <th scope="col" class="py-4 px-6 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100" id="customer-table-body">
                                @forelse ($customers as $customer)
                                <tr class="transition-all duration-200 hover:bg-indigo-50/40 group" id="customer-row-{{ $customer->id }}">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-full border-2 border-white shadow-sm"
                                                    src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&color=7F9CF5&background=EBF4FF"
                                                    alt="{{ $customer->name }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900 group-hover:text-indigo-700 transition-colors">{{ $customer->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $customer->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-4 px-6 whitespace-nowrap">
                                        @if($customer->phone)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            {{ $customer->phone }}
                                        </span>
                                        @else
                                        <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-600">
                                        <div class="max-w-xs truncate flex items-center" title="{{ $customer->address }}">
                                            <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            {{ $customer->address ?? 'ไม่ระบุ' }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-6 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex items-center justify-center space-x-3 opacity-80 group-hover:opacity-100 transition-opacity">
                                            <button class="edit-customer-btn text-amber-500 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 p-2 rounded-lg transition-all transform hover:scale-110 shadow-sm"
                                                title="แก้ไข"
                                                data-show-url="{{ route('admin.customers.show', $customer) }}"
                                                data-update-url="{{ route('admin.customers.update', $customer) }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            <button class="delete-customer-btn text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 p-2 rounded-lg transition-all transform hover:scale-110 shadow-sm"
                                                title="ลบ"
                                                data-url="{{ route('admin.customers.destroy', $customer) }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-16">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="bg-gray-50 rounded-full p-4 mb-4 shadow-inner">
                                                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-medium text-gray-900">ยังไม่มีข้อมูลลูกค้า</h3>
                                            <p class="text-gray-500 mt-1">เริ่มต้นด้วยการเพิ่มลูกค้าคนแรกของคุณ</p>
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

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = '{{ csrf_token() }}';
            let addressData = [];

            // --- เริ่มต้นทำงาน ---
            const init = () => {
                document.getElementById('create-customer-btn').addEventListener('click', () => openCustomerModal());

                // จัดการคลิกในตาราง (แก้ไข/ลบ)
                document.getElementById('customer-table-body').addEventListener('click', function(event) {
                    const editButton = event.target.closest('.edit-customer-btn');
                    if (editButton) {
                        fetch(editButton.dataset.showUrl)
                            .then(response => response.json())
                            .then(customer => openCustomerModal(customer))
                            .catch(() => showError('ไม่สามารถโหลดข้อมูลลูกค้าได้'));
                    }
                    const deleteButton = event.target.closest('.delete-customer-btn');
                    if (deleteButton) {
                        const deleteUrl = deleteButton.dataset.url;
                        Swal.fire({
                            title: 'คุณแน่ใจหรือไม่?',
                            text: "คุณจะไม่สามารถกู้คืนข้อมูลนี้ได้!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#DC2626',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: 'ใช่, ลบเลย!',
                            cancelButtonText: 'ยกเลิก'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                fetch(deleteUrl, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-Requested-With': 'XMLHttpRequest',
                                            'X-CSRF-TOKEN': csrfToken
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => data.success ? showSuccess(data.message) : showError(data.message));
                            }
                        });
                    }
                });

                // เปิดปุ่มใช้งาน (ปรับปรุง UI ให้เข้ากับปุ่มใหม่)
                const createBtn = document.getElementById('create-customer-btn');
                createBtn.disabled = false;
                // เปลี่ยนเนื้อหาข้างในปุ่ม
                createBtn.innerHTML = `
                    <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                    <span class="relative flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        เพิ่มลูกค้าใหม่
                    </span>`;
            }

            // --- โหลดข้อมูล JSON ---
            fetch('{{ asset("data/thailand-provinces.json") }}')
                .then(response => response.json())
                .then(data => {
                    addressData = data;
                    init();
                })
                .catch(error => {
                    console.error("Error:", error);
                    showError('ไม่สามารถโหลดไฟล์ข้อมูลที่อยู่ได้ (thailand-provinces.json)');
                });

            // --- Helper Functions ---
            const showSuccess = (msg) => Swal.fire({
                title: 'สำเร็จ!',
                text: msg,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            }).then(() => location.reload());
            const showError = (msg) => Swal.fire('ผิดพลาด!', msg, 'error');

            // ฟังก์ชันช่วยหา Array ใน Object (แก้ปัญหาชื่อ key ไม่ตรง)
            const findArrayInObject = (obj) => {
                if (!obj) return [];
                // ลองหา key ปกติก่อน
                if (obj.amphure) return obj.amphure;
                if (obj.districts) return obj.districts;
                if (obj.tambon) return obj.tambon;
                if (obj.subdistricts) return obj.subdistricts;

                // ถ้าไม่เจอ ให้วนหา key ไหนก็ได้ที่เป็น Array
                for (const key in obj) {
                    if (Array.isArray(obj[key])) return obj[key];
                }
                return [];
            };

            // --- Modal Logic ---
            const openCustomerModal = (customerData = null) => {
                const isEdit = customerData !== null;
                const url = isEdit ? document.querySelector(`.edit-customer-btn[data-show-url*="${customerData.id}"]`).dataset.updateUrl : '{{ route("admin.customers.store") }}';

                Swal.fire({
                    title: isEdit ? '📝 แก้ไขข้อมูลลูกค้า' : '🆕 เพิ่มลูกค้าใหม่',
                    customClass: {
                        popup: 'swal-form'
                    },
                    width: '34rem',
                    padding: '2rem',
                    html: getFormHtml(customerData),
                    showCancelButton: true,
                    confirmButtonText: isEdit ? 'อัปเดตข้อมูล' : 'บันทึกข้อมูล',
                    cancelButtonText: 'ยกเลิก',
                    showLoaderOnConfirm: true,
                    didOpen: () => {
                        document.getElementById('swal-province').addEventListener('change', () => handleProvinceChange());
                        document.getElementById('swal-district').addEventListener('change', () => handleDistrictChange());
                        document.getElementById('swal-subdistrict').addEventListener('change', handleSubdistrictChange);

                        populateProvinces();

                        if (isEdit && customerData.address) {
                            const parts = customerData.address.split(' ').filter(Boolean);
                            const zipcode = !isNaN(parts[parts.length - 1]) ? parts.pop() : '';
                            const province = parts.pop();
                            const district = parts.pop();
                            const subdistrict = parts.pop();
                            document.getElementById('swal-address-detail').value = parts.join(' ');

                            if (province) {
                                document.getElementById('swal-province').value = province;
                                setTimeout(() => {
                                    handleProvinceChange(district, subdistrict);
                                    if (zipcode) document.getElementById('swal-zipcode').value = zipcode;
                                }, 100);
                            }
                        }
                    },
                    preConfirm: () => {
                        const form = document.getElementById('customer-form');
                        if (!form.checkValidity()) {
                            Swal.showValidationMessage('กรุณากรอกข้อมูลให้ครบ');
                            return false;
                        }
                        const inputs = ['address-detail', 'subdistrict', 'district', 'province', 'zipcode'];
                        const addr = inputs.map(id => document.getElementById('swal-' + id).value).join(' ').trim().replace(/\s+/g, ' ');
                        document.getElementById('swal-address-full').value = addr;

                        const formData = new FormData(form);
                        if (isEdit) formData.append('_method', 'PUT');

                        return fetch(url, {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': csrfToken
                                }
                            })
                            .then(async res => {
                                if (!res.ok) {
                                    const data = await res.json();
                                    Swal.showValidationMessage(data.message || 'เกิดข้อผิดพลาด');
                                    return false;
                                }
                                return res.json();
                            })
                            .catch(err => {
                                Swal.showValidationMessage(`Error: ${err}`);
                                return false;
                            });
                    }
                }).then((result) => {
                    if (result.value && result.isConfirmed) showSuccess(result.value.message);
                });
            };

            const getFormHtml = (data) => {
                const {
                    name = '', email = '', phone = ''
                } = data || {};
                return `
                <form id="customer-form" novalidate>
                    <input type="hidden" name="address" id="swal-address-full">
                    <div class="swal-form-group"><label>ชื่อ-นามสกุล</label><input type="text" name="name" id="swal-name" class="swal2-input" placeholder="กรอกชื่อลูกค้า" value="${name}" required></div>
                    <div class="swal-form-group"><label>อีเมล</label><input type="email" name="email" id="swal-email" class="swal2-input" placeholder="example@email.com" value="${email}" required></div>
                    <div class="swal-form-group"><label>เบอร์โทรศัพท์</label><input type="text" name="phone" id="swal-phone" class="swal2-input" placeholder="08x-xxx-xxxx" value="${phone}"></div>
                    
                    <div class="border-t border-gray-200 my-4 pt-3">
                        <p class="text-left font-bold text-indigo-600 mb-3 flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg> ที่อยู่จัดส่ง</p>
                        <div class="swal-form-group"><label>บ้านเลขที่ / หมู่บ้าน / ซอย</label><textarea name="address_detail" id="swal-address-detail" rows="2" class="swal2-textarea" placeholder="กรอกรายละเอียดที่อยู่..."></textarea></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                            <div class="swal-form-group"><label>จังหวัด</label><select name="province" id="swal-province" class="swal2-select"><option value="">-- เลือกจังหวัด --</option></select></div>
                            <div class="swal-form-group"><label>อำเภอ/เขต</label><select name="district" id="swal-district" class="swal2-select" disabled><option value="">-- เลือกอำเภอ --</option></select></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 mt-2">
                             <div class="swal-form-group"><label>ตำบล/แขวง</label><select name="subdistrict" id="swal-subdistrict" class="swal2-select" disabled><option value="">-- เลือกตำบล --</option></select></div>
                             <div class="swal-form-group"><label>รหัสไปรษณีย์</label><input type="text" name="zipcode" id="swal-zipcode" class="swal2-input bg-gray-100" readonly></div>
                        </div>
                    </div>
                </form>`;
            };

            // ============================================================
            //  Logic ที่อยู่ (แบบ Smart Detect)
            // ============================================================

            const populateProvinces = () => {
                const select = document.getElementById('swal-province');
                select.innerHTML = '<option value="">-- เลือกจังหวัด --</option>';
                addressData.forEach(p => {
                    const name = p.name_th || p.province;
                    if (name) select.add(new Option(name, name));
                });
            };

            const handleProvinceChange = (selDistrict = null, selSubdistrict = null) => {
                const pSelect = document.getElementById('swal-province');
                const dSelect = document.getElementById('swal-district');
                const sSelect = document.getElementById('swal-subdistrict');
                const zInput = document.getElementById('swal-zipcode');

                dSelect.innerHTML = '<option value="">-- เลือกอำเภอ --</option>';
                sSelect.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                dSelect.disabled = true;
                sSelect.disabled = true;
                zInput.value = '';

                const pData = addressData.find(p => (p.name_th || p.province) === pSelect.value);
                if (pData) {
                    dSelect.disabled = false;
                    // ใช้ Smart Detect หา List อำเภอ
                    const districts = findArrayInObject(pData);
                    districts.forEach(d => {
                        const name = d.name_th || d.district;
                        if (name) dSelect.add(new Option(name, name));
                    });

                    if (selDistrict) {
                        dSelect.value = selDistrict;
                        handleDistrictChange(selSubdistrict);
                    }
                }
            };

            const handleDistrictChange = (selSubdistrict = null) => {
                const pSelect = document.getElementById('swal-province');
                const dSelect = document.getElementById('swal-district');
                const sSelect = document.getElementById('swal-subdistrict');
                const zInput = document.getElementById('swal-zipcode');

                sSelect.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                sSelect.disabled = true;
                zInput.value = '';

                const pData = addressData.find(p => (p.name_th || p.province) === pSelect.value);
                const districts = findArrayInObject(pData);
                const dData = districts.find(d => (d.name_th || d.district) === dSelect.value);

                if (dData) {
                    sSelect.disabled = false;
                    // ใช้ Smart Detect หา List ตำบล
                    const subdistricts = findArrayInObject(dData);
                    subdistricts.forEach(s => {
                        const name = s.name_th || s.subdistrict;
                        if (name) sSelect.add(new Option(name, name));
                    });

                    if (selSubdistrict) {
                        sSelect.value = selSubdistrict;
                        handleSubdistrictChange();
                    }
                }
            };

            const handleSubdistrictChange = () => {
                const pVal = document.getElementById('swal-province').value;
                const dVal = document.getElementById('swal-district').value;
                const sVal = document.getElementById('swal-subdistrict').value;

                const pData = addressData.find(p => (p.name_th || p.province) === pVal);
                const districts = findArrayInObject(pData);
                const dData = districts.find(d => (d.name_th || d.district) === dVal);
                const subdistricts = findArrayInObject(dData);
                const sData = subdistricts.find(s => (s.name_th || s.subdistrict) === sVal);

                if (sData) {
                    document.getElementById('swal-zipcode').value = sData.zip_code || sData.zipcode || '';
                }
            };
        });
    </script>
    @endpush
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wide">
            {{ __('แก้ไขข้อมูลพนักงาน') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-10">

                    <form action="{{ route('admin.employees.update', $employee->id) }}" method="POST" class="space-y-6" id="employee-form">
                        @csrf
                        @method('PUT')

                        {{-- ข้อมูลส่วนตัว --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">ข้อมูลส่วนตัว</h3>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">ชื่อ</label>
                                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">อีเมล</label>
                                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">เบอร์โทร</label>
                                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ส่วนที่อยู่แบบ Dropdown --}}
                        <div class="pt-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">แก้ไขที่อยู่</h3>

                            {{-- รายละเอียดบ้านเลขที่ --}}
                            <div class="mb-4">
                                <label for="address_detail" class="block text-sm font-medium text-gray-700">บ้านเลขที่ / หมู่บ้าน / ถนน</label>
                                <input type="text" id="address_detail" name="address_detail" value="{{ old('address_detail', $employee->address_detail ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="เช่น 123/4 หมู่ 5 ซอย 1">
                            </div>

                            {{-- Dropdown Grid --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="province" class="block text-sm font-medium text-gray-700">จังหวัด</label>
                                    <select name="province" id="province" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">กำลังโหลด...</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="district" class="block text-sm font-medium text-gray-700">อำเภอ/เขต</label>
                                    <select name="district" id="district" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" disabled>
                                        <option value="">-- เลือกอำเภอ --</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="subdistrict" class="block text-sm font-medium text-gray-700">ตำบล/แขวง</label>
                                    <select name="subdistrict" id="subdistrict" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" disabled>
                                        <option value="">-- เลือกตำบล --</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="zipcode" class="block text-sm font-medium text-gray-700">รหัสไปรษณีย์</label>
                                    <input type="text" name="zipcode" id="zipcode" value="{{ old('zipcode', $employee->zipcode ?? '') }}" class="mt-1 block w-full bg-gray-50 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="full_address" id="full-address">

                        <div class="flex justify-end space-x-4 pt-6 border-t mt-6">
                            <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase hover:bg-gray-50 transition">
                                ยกเลิก
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase hover:bg-indigo-700 transition">
                                อัปเดตข้อมูล
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. รับค่าเดิมและ TRIM ช่องว่างออก (สำคัญมาก)
            const oldData = {
                province: "{{ old('province', $employee->province ?? '') }}".trim(),
                district: "{{ old('district', $employee->district ?? '') }}".trim(),
                subdistrict: "{{ old('subdistrict', $employee->subdistrict ?? '') }}".trim(),
                zipcode: "{{ old('zipcode', $employee->zipcode ?? '') }}".trim()
            };

            // Debug: ดูค่าที่รับมาใน Console (กด F12 -> Console)
            console.log("Original Data:", oldData);

            let addressData = [];
            
            const els = {
                province: document.getElementById('province'),
                district: document.getElementById('district'),
                subdistrict: document.getElementById('subdistrict'),
                zipcode: document.getElementById('zipcode'),
                detail: document.getElementById('address_detail'),
                fullAddress: document.getElementById('full-address'),
                form: document.getElementById('employee-form')
            };

            // Helper: Find Array
            const findArrayInObject = (obj) => {
                if (!obj) return [];
                if (obj.amphure) return obj.amphure;
                if (obj.districts) return obj.districts;
                if (obj.tambon) return obj.tambon;
                if (obj.subdistricts) return obj.subdistricts;
                return [];
            };

            // --- เริ่มโหลดข้อมูล ---
            fetch('{{ asset("data/thailand-provinces.json") }}')
                .then(response => response.json())
                .then(data => {
                    addressData = data;
                    initProvinces();
                })
                .catch(error => console.error("Error loading provinces:", error));

            // Function: Init Provinces
            const initProvinces = () => {
                els.province.innerHTML = '<option value="">-- เลือกจังหวัด --</option>';
                addressData.forEach(p => {
                    const name = p.name_th || p.province;
                    els.province.add(new Option(name, name));
                });

                // **AUTO SELECT:**
                if (oldData.province) {
                    els.province.value = oldData.province;
                    // เช็คว่าเลือกติดไหม
                    if (els.province.value === "") {
                        console.warn("ไม่พบจังหวัด: " + oldData.province + " ใน JSON");
                    } else {
                        loadDistricts(oldData.province);
                    }
                }
            };

            // Function: Load Districts
            const loadDistricts = (provinceName) => {
                const pData = addressData.find(p => (p.name_th || p.province) === provinceName);
                if (!pData) return;

                els.district.innerHTML = '<option value="">-- เลือกอำเภอ --</option>';
                els.district.disabled = false;
                
                const districts = findArrayInObject(pData);
                districts.forEach(d => {
                    const name = d.name_th || d.district;
                    els.district.add(new Option(name, name));
                });

                // **AUTO SELECT:**
                if (oldData.district) {
                    els.district.value = oldData.district;
                    if (els.district.value !== "") {
                         loadSubdistricts(provinceName, oldData.district);
                    } else {
                        console.warn("ไม่พบอำเภอ: " + oldData.district);
                    }
                }
            };

            // Function: Load Subdistricts
            const loadSubdistricts = (provinceName, districtName) => {
                const pData = addressData.find(p => (p.name_th || p.province) === provinceName);
                const districts = findArrayInObject(pData);
                const dData = districts.find(d => (d.name_th || d.district) === districtName);
                
                if (!dData) return;

                els.subdistrict.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                els.subdistrict.disabled = false;

                const subdistricts = findArrayInObject(dData);
                subdistricts.forEach(s => {
                    const name = s.name_th || s.subdistrict;
                    els.subdistrict.add(new Option(name, name));
                });

                // **AUTO SELECT:**
                if (oldData.subdistrict) {
                    els.subdistrict.value = oldData.subdistrict;
                    
                    // ถ้าใน DB ไม่มี Zipcode ให้ดึงจาก JSON มาใส่
                    if(!els.zipcode.value || els.zipcode.value === '') {
                        const sData = subdistricts.find(s => (s.name_th || s.subdistrict) === oldData.subdistrict);
                        if(sData) {
                            els.zipcode.value = sData.zip_code || sData.zipcode || '';
                        }
                    }
                }
            };

            // --- Event Listeners (สำหรับการเปลี่ยนค่าด้วยมือ) ---
            els.province.addEventListener('change', function() {
                // เคลียร์ค่า oldData เพื่อไม่ให้กระทบการเลือกใหม่
                oldData.district = null; 
                oldData.subdistrict = null;
                
                els.district.innerHTML = '<option value="">-- เลือกอำเภอ --</option>';
                els.subdistrict.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                els.district.disabled = true;
                els.subdistrict.disabled = true;
                els.zipcode.value = '';
                
                loadDistricts(this.value);
            });

            els.district.addEventListener('change', function() {
                oldData.subdistrict = null;
                
                els.subdistrict.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                els.subdistrict.disabled = true;
                els.zipcode.value = '';

                loadSubdistricts(els.province.value, this.value);
            });

            els.subdistrict.addEventListener('change', function() {
                const pData = addressData.find(p => (p.name_th || p.province) === els.province.value);
                const districts = findArrayInObject(pData);
                const dData = districts.find(d => (d.name_th || d.district) === els.district.value);
                const subdistricts = findArrayInObject(dData);
                const sData = subdistricts.find(s => (s.name_th || s.subdistrict) === this.value);

                if (sData) {
                    els.zipcode.value = sData.zip_code || sData.zipcode || '';
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wide">
            {{ __('เพิ่มพนักงานใหม่') }}
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-10">

                    <form action="{{ route('admin.employees.store') }}" method="POST" class="space-y-6" id="employee-form">
                        @csrf
                        
                        {{-- Hidden Input สำหรับรวมที่อยู่ส่งเข้า Database --}}
                        <input type="hidden" name="address" id="full-address">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- ชื่อ --}}
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">ชื่อ</label>
                                <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                            </div>

                            {{-- อีเมล --}}
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">อีเมล</label>
                                <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                            </div>

                            {{-- เบอร์โทร --}}
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">เบอร์โทร</label>
                                <input type="text" name="phone" id="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <hr class="border-gray-200">

                        {{-- ส่วนที่อยู่ (Address Section) --}}
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">ข้อมูลที่อยู่</h3>
                            
                            {{-- บ้านเลขที่/ซอย --}}
                            <div class="mb-4">
                                <label for="address_detail" class="block text-sm font-medium text-gray-700">บ้านเลขที่ / หมู่บ้าน / ซอย / ถนน</label>
                                <textarea id="address_detail" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- จังหวัด --}}
                                <div>
                                    <label for="province" class="block text-sm font-medium text-gray-700">จังหวัด</label>
                                    <select id="province" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">-- เลือกจังหวัด --</option>
                                    </select>
                                </div>

                                {{-- อำเภอ --}}
                                <div>
                                    <label for="district" class="block text-sm font-medium text-gray-700">อำเภอ/เขต</label>
                                    <select id="district" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" disabled>
                                        <option value="">-- เลือกอำเภอ --</option>
                                    </select>
                                </div>

                                {{-- ตำบล --}}
                                <div>
                                    <label for="subdistrict" class="block text-sm font-medium text-gray-700">ตำบล/แขวง</label>
                                    <select id="subdistrict" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" disabled>
                                        <option value="">-- เลือกตำบล --</option>
                                    </select>
                                </div>

                                {{-- รหัสไปรษณีย์ --}}
                                <div>
                                    <label for="zipcode" class="block text-sm font-medium text-gray-700">รหัสไปรษณีย์</label>
                                    <input type="text" id="zipcode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50" readonly>
                                </div>
                            </div>
                        </div>

                        {{-- ปุ่ม Action --}}
                        <div class="flex justify-end space-x-4 pt-4">
                            <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
                                ยกเลิก
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
                                บันทึก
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
            let addressData = [];
            
            // Elements
            const els = {
                province: document.getElementById('province'),
                district: document.getElementById('district'),
                subdistrict: document.getElementById('subdistrict'),
                zipcode: document.getElementById('zipcode'),
                detail: document.getElementById('address_detail'),
                fullAddress: document.getElementById('full-address'),
                form: document.getElementById('employee-form')
            };

            // 1. โหลดข้อมูล JSON
            fetch('{{ asset("data/thailand-provinces.json") }}')
                .then(response => response.json())
                .then(data => {
                    addressData = data;
                    populateProvinces();
                })
                .catch(error => console.error("Error loading provinces:", error));

            // 2. ฟังก์ชัน Smart Detect หา Array (เหมือนหน้าลูกค้า)
            const findArrayInObject = (obj) => {
                if (!obj) return [];
                if (obj.amphure) return obj.amphure;
                if (obj.districts) return obj.districts;
                if (obj.tambon) return obj.tambon;
                if (obj.subdistricts) return obj.subdistricts;
                for (const key in obj) {
                    if (Array.isArray(obj[key])) return obj[key];
                }
                return [];
            };

            // 3. Populate Provinces
            const populateProvinces = () => {
                els.province.innerHTML = '<option value="">-- เลือกจังหวัด --</option>';
                addressData.forEach(p => {
                    const name = p.name_th || p.province;
                    if(name) els.province.add(new Option(name, name));
                });
            };

            // 4. Event Listeners
            els.province.addEventListener('change', function() {
                const pVal = this.value;
                els.district.innerHTML = '<option value="">-- เลือกอำเภอ --</option>';
                els.subdistrict.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                els.district.disabled = true;
                els.subdistrict.disabled = true;
                els.zipcode.value = '';

                const pData = addressData.find(p => (p.name_th || p.province) === pVal);
                if (pData) {
                    els.district.disabled = false;
                    const districts = findArrayInObject(pData);
                    districts.forEach(d => {
                        const name = d.name_th || d.district;
                        if(name) els.district.add(new Option(name, name));
                    });
                }
            });

            els.district.addEventListener('change', function() {
                const pVal = els.province.value;
                const dVal = this.value;
                
                els.subdistrict.innerHTML = '<option value="">-- เลือกตำบล --</option>';
                els.subdistrict.disabled = true;
                els.zipcode.value = '';

                const pData = addressData.find(p => (p.name_th || p.province) === pVal);
                const districts = findArrayInObject(pData);
                const dData = districts.find(d => (d.name_th || d.district) === dVal);

                if (dData) {
                    els.subdistrict.disabled = false;
                    const subdistricts = findArrayInObject(dData);
                    subdistricts.forEach(s => {
                        const name = s.name_th || s.subdistrict;
                        if(name) els.subdistrict.add(new Option(name, name));
                    });
                }
            });

            els.subdistrict.addEventListener('change', function() {
                const pVal = els.province.value;
                const dVal = els.district.value;
                const sVal = this.value;

                const pData = addressData.find(p => (p.name_th || p.province) === pVal);
                const districts = findArrayInObject(pData);
                const dData = districts.find(d => (d.name_th || d.district) === dVal);
                const subdistricts = findArrayInObject(dData);
                const sData = subdistricts.find(s => (s.name_th || s.subdistrict) === sVal);

                if (sData) {
                    els.zipcode.value = sData.zip_code || sData.zipcode || '';
                }
            });

            // 5. ก่อนกด Submit ให้รวมที่อยู่เป็นก้อนเดียว
            els.form.addEventListener('submit', function(e) {
                // รวมข้อความ: บ้านเลขที่ ตำบล อำเภอ จังหวัด รหัสไปรษณีย์
                const fullAddr = [
                    els.detail.value,
                    els.subdistrict.value !== "" ? 'ต.' + els.subdistrict.value : '',
                    els.district.value !== "" ? 'อ.' + els.district.value : '',
                    els.province.value !== "" ? 'จ.' + els.province.value : '',
                    els.zipcode.value
                ].filter(Boolean).join(' '); // filter(Boolean) ช่วยตัดค่าว่างทิ้ง
                
                // ใส่ค่าลงใน Hidden Input "address"
                els.fullAddress.value = fullAddr;
            });
        });
    </script>
    @endpush
</x-app-layout>
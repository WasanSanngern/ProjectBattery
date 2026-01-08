<x-modal name="confirm-import" focusable>
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">
            ยืนยันการนำเข้าข้อมูล
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            พบอุปกรณ์ใหม่ <span x-text="newDevices.length"></span> รายการ คุณต้องการนำเข้าหรือไม่?
        </p>

        <div class="mt-4 max-h-60 overflow-y-auto border rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UID</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">วันหมดอายุ</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="device in newDevices" :key="device.id">
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap font-mono" x-text="device.uid"></td>
                            <td class="px-4 py-3 whitespace-nowrap" x-text="device.expires_at"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <x-secondary-button x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-primary-button class="ml-3" @click="$dispatch('do-import')">
                ยืนยันการนำเข้า
            </x-primary-button>
        </div>
    </div>
</x-modal>

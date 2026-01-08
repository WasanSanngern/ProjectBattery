<!-- Create Device Modal -->
<div x-show="openCreateModal" @keydown.escape.window="openCreateModal = false" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black bg-opacity-50" style="display: none;">
    <div @click.away="openCreateModal = false" class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                 <h3 class="text-2xl font-bold text-gray-900">เพิ่มอุปกรณ์ใหม่</h3>
                 <button @click="openCreateModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <form @submit.prevent="createDevice">
                <div>
                    <label for="new_device_id" class="block text-sm font-medium text-gray-700">Device ID</label>
                    <input type="text" x-model="newDevice.device_id" id="new_device_id" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                    <template x-if="errors.device_id">
                        <p class="text-sm text-red-600 mt-2" x-text="errors.device_id[0]"></p>
                    </template>
                </div>
                <div class="flex items-center justify-end mt-6">
                    <button type="button" @click="openCreateModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">ยกเลิก</button>
                    <button type="submit" class="px-4 py-2 ml-3 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

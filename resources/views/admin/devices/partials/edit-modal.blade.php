<!-- Edit Device Modal -->
<div x-show="openEditModal" @keydown.escape.window="openEditModal = false" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black bg-opacity-50" style="display: none;">
    <div @click.away="openEditModal = false" class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-900">แก้ไขข้อมูลอุปกรณ์</h3>
                <button @click="openEditModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <form @submit.prevent="updateDevice">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Device ID</label>
                        <input type="text" :value="editingDevice.device_id" class="block w-full mt-1 bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm" disabled>
                    </div>
                    <div>
                        <label for="edit_brand" class="block text-sm font-medium text-gray-700">Brand</label>
                        <input type="text" x-model="editForm.brand" id="edit_brand" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                        <template x-if="errors.brand">
                            <p class="text-sm text-red-600 mt-2" x-text="errors.brand[0]"></p>
                        </template>
                    </div>
                    <div>
                        <label for="edit_model" class="block text-sm font-medium text-gray-700">Model</label>
                        <input type="text" x-model="editForm.model" id="edit_model" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                         <template x-if="errors.model">
                            <p class="text-sm text-red-600 mt-2" x-text="errors.model[0]"></p>
                        </template>
                    </div>
                    <div>
                        <label for="edit_capacity" class="block text-sm font-medium text-gray-700">Capacity</label>
                        <input type="text" x-model="editForm.capacity" id="edit_capacity" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                         <template x-if="errors.capacity">
                            <p class="text-sm text-red-600 mt-2" x-text="errors.capacity[0]"></p>
                        </template>
                    </div>
                </div>
                <div class="flex items-center justify-end mt-6">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">ยกเลิก</button>
                    <button type="submit" class="px-4 py-2 ml-3 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">บันทึกการเปลี่ยนแปลง</button>
                </div>
            </form>
        </div>
    </div>
</div>

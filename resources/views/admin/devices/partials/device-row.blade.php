<tr id="device-row-{{ $device->id }}" class="border-b border-gray-200 hover:bg-gray-50">
    <td class="p-3">{{ $device->id }}</td>
    <td class="p-3 font-mono">{{ $device->device_id }}</td>
    <td class="p-3 text-center">{{ \Carbon\Carbon::parse($device->createAt)->addMonths(6)->format('d/m/Y') }}</td>
    <td class="p-3 text-center">{{ \Carbon\Carbon::parse($device->createAt)->format('d/m/Y H:i') }}</td>
    <td class="p-3 whitespace-nowrap">
        <a href="#" class="text-blue-500 hover:underline">แก้ไข</a>
        <form action="{{ route('admin.devices.destroy', $device->id) }}" method="POST" class="inline-block ml-4" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบอุปกรณ์นี้?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:underline">ลบ</button>
        </form>
    </td>
</tr>

<form method="POST" action="{{ route('register') }}">
    @csrf
    {{-- Name --}}
    <div class="mb-4">
        <label for="reg_name" class="block mb-2 text-sm font-medium text-gray-800">ชื่อ</label>
        <input type="text" name="name" id="reg_name" class="w-full p-2 border rounded-md text-black" value="{{ old('name') }}" required>
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    {{-- Email --}}
    <div class="mb-4">
        <label for="reg_email" class="block mb-2 text-sm font-medium text-gray-800">อีเมล</label>
        <input type="email" name="email" id="reg_email" class="w-full p-2 border rounded-md text-black" value="{{ old('email') }}" required>
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    {{-- Password --}}
    <div class="mb-4">
        <label for="reg_password" class="block mb-2 text-sm font-medium text-gray-800">รหัสผ่าน</label>
        <input type="password" name="password" id="reg_password" class="w-full p-2 border rounded-md text-black" required>
        @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    {{-- Confirm Password --}}
    <div class="mb-4">
        <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-800">ยืนยันรหัสผ่าน</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full p-2 border rounded-md text-black" required>
        @error('password_confirmation')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    {{-- Submit Button --}}
    <button type="submit" class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-700">
        ลงทะเบียน
    </button>
</form>
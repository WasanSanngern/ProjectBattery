<form method="POST" action="{{ route('login') }}">
    @csrf
    {{-- Email --}}
    <div class="mb-4">
        <label for="email" class="block mb-2 text-sm font-medium text-gray-800">อีเมล</label>
        <input type="email" name="email" id="email" class="w-full p-2 border rounded-md text-black" value="{{ old('email') }}" required autofocus>
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    {{-- Password --}}
    <div class="mb-4">
        <label for="password" class="block mb-2 text-sm font-medium text-gray-800">รหัสผ่าน</label>
        <input type="password" name="password" id="password" class="w-full p-2 border rounded-md text-black" required>
        @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    {{-- Submit Button --}}
    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700">
        เข้าสู่ระบบ
    </button>
</form>
<x-guest-layout> {{-- หรือ Layout เดิมที่คุณใช้ --}}
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        {{-- ลบ <form> เก่าทั้งหมดออก แล้วใส่ @include แทน --}}
        @include('auth.partials._login-form')

    </x-authentication-card>
</x-guest-layout>
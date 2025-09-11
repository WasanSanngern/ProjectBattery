<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        {{-- ลบ <form> เก่าทั้งหมดออก แล้วใส่ @include แทน --}}
        @include('auth.partials._register-form')

    </x-authentication-card>
</x-guest-layout>
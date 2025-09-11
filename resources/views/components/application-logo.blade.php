{{-- resources/views/components/application-logo.blade.php --}}
@props(['class' => 'h-9 w-auto'])

<img src="{{ asset('images/logo.png') }}" alt="Logo" class="{{ $class }}">
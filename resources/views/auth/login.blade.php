@extends('layouts.public', ['title' => 'Log in'])

@section('content')
    <x-public.container class="grid items-center gap-14 py-14 md:py-20 lg:grid-cols-2 lg:gap-20">
        <div class="max-w-lg">
            <h1 class="t-page">Log in</h1>
            <form method="POST" action="{{ route('login') }}" class="mt-10 space-y-6">
                @csrf
                <x-public.auth-field name="phone" label="Phone number" type="tel" autocomplete="username" placeholder="0911 234 567" />
                <x-public.auth-field name="password" label="Password" type="password" autocomplete="current-password" />
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="remember" value="1" class="size-5 shrink-0 accent-[var(--accent)]">
                    <span>Keep me logged in on this device</span>
                </label>
                <x-public.button type="submit" size="lg">Log in</x-public.button>
            </form>
            <p class="mt-10">New here? <a class="link" href="{{ route('register') }}">Create an account</a></p>
            <p class="mt-2 text-soft">Forgot your password? <a class="link" href="{{ route('contact') }}">Contact the academy</a> and we will set a new one.</p>
        </div>
        <img src="{{ asset('images/demo/belt.jpg') }}" alt="" class="photo hidden max-h-[40rem] rounded-md lg:block">
    </x-public.container>
@endsection

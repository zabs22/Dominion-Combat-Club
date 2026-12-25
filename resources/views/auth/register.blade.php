@extends('layouts.public', ['title' => 'Create an account'])

@section('content')
    <x-public.container class="grid items-center gap-14 py-14 md:py-20 lg:grid-cols-2 lg:gap-20">
        <div class="max-w-lg">
            <h1 class="t-page">Create an account</h1>
            <p class="t-lead mt-6">See your class, your schedule and your payments in one place.</p>
            <form method="POST" action="{{ route('register') }}" class="mt-10 space-y-6">
                @csrf
                <x-public.auth-field name="name" label="Full name" autocomplete="name" />
                <x-public.auth-field name="phone" label="Phone number" type="tel" autocomplete="username" placeholder="0911 234 567" hint="You log in with this number." />
                <x-public.auth-field name="password" label="Password" type="password" autocomplete="new-password" hint="At least 8 characters." />
                <x-public.auth-field name="password_confirmation" label="Password again" type="password" autocomplete="new-password" />
                <x-public.button type="submit" size="lg">Create account</x-public.button>
            </form>
            <p class="mt-10">Already have an account? <a class="link" href="{{ route('login') }}">Log in</a></p>
        </div>
        <img src="{{ asset('images/demo/belt.jpg') }}" alt="" class="photo hidden max-h-[48rem] rounded-md lg:block">
    </x-public.container>
@endsection

@extends('layouts.app')

@section('body')
    <x-public.navbar />

    <main id="main">
        @yield('content')
    </main>

    <x-public.footer />
@endsection

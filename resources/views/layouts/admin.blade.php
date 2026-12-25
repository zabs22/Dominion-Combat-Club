{{-- The section arrives escaped, and the public layout escapes the title again --}}
@extends('layouts.public', ['title' => htmlspecialchars_decode($__env->yieldContent('page-title'), ENT_QUOTES)])

@php
    $tabs = [
        ['Dashboard', 'dashboard', 'dashboard'],
        ['Schedule', 'sessions.index', 'sessions.*'],
        ['Classes', 'classes.index', 'classes.*'],
        ['Programs', 'programs.index', 'programs.*'],
        ['Coaches', 'instructors.index', 'instructors.*'],
        ['Clients', 'students.index', 'students.*'],
    ];
@endphp

@section('content')
    <section class="page-head flood">
        @if (request()->routeIs('admin.dashboard'))<div class="stage" data-belt="wave"></div>@endif
        <x-public.container class="pointer-events-none relative z-[2] pt-14 md:pt-20">
            <h1 class="t-page max-w-[62rem] break-words">@yield('page-title')</h1>
            <nav aria-label="Admin" class="pointer-events-auto mt-10 flex w-fit flex-wrap gap-x-7 gap-y-1 pb-5 md:mt-14">
                @foreach ($tabs as [$label, $route, $match])
                    <a href="{{ route("admin.{$route}") }}" class="nav-link" @if (request()->routeIs("admin.{$match}")) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </x-public.container>
    </section>

    <x-public.container class="py-12 md:py-16">
        <x-public.notice />
        @yield('page')
    </x-public.container>
@endsection

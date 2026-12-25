@extends('layouts.app')

@php
    $studentNav = [
        ['label' => 'Dashboard', 'route' => 'student.dashboard', 'match' => 'student.dashboard',
            'icon' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>'],
        ['label' => 'My Reservations', 'route' => 'student.reservations.index', 'match' => 'student.reservations.*',
            'icon' => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
        ['label' => 'Attendance', 'route' => 'student.attendance', 'match' => 'student.attendance*',
            'icon' => '<path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9"/>'],
        ['label' => 'My Profile', 'route' => 'student.profile.edit', 'match' => 'student.profile.*',
            'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.5-6 8-6s7 2 8 6"/>'],
    ];
    $studentNav = array_map(fn ($item) => $item + [
        'url' => Route::has($item['route']) ? route($item['route']) : null,
        'active' => request()->routeIs($item['match']),
    ], $studentNav);
@endphp

@section('body')
    <div x-data="{ nav: false }" @keydown.escape.window="nav = false" class="flex min-h-screen lg:h-screen lg:overflow-hidden">
        {{-- Sidebar (desktop) / drawer (mobile) --}}
        <div x-show="nav" x-cloak x-transition.opacity.duration.300ms @click="nav = false"
             class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

        <aside id="student-nav"
               class="fixed inset-y-0 left-0 z-50 flex w-[272px] shrink-0 -translate-x-full flex-col border-r border-border bg-background-secondary transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] lg:static lg:translate-x-0"
               :style="nav ? 'transform: translateX(0)' : ''">
            <div class="border-b border-border p-6">
                <a href="{{ Route::has('student.dashboard') ? route('student.dashboard') : url('/') }}" class="flex items-center gap-3 ring-d">
                    <span class="block h-7 w-1.5 bg-accent" aria-hidden="true"></span>
                    <span class="font-display text-[1.75rem] leading-none tracking-wide">{{ config('academy.name', 'BJJ Academy') }}</span>
                </a>
                <p class="mt-3 text-[10px] font-semibold uppercase tracking-[0.28em] text-foreground-muted">Student Portal</p>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-5" aria-label="Student navigation">
                @foreach ($studentNav as $item)
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="group relative flex items-center gap-3 px-3 py-3 text-sm font-medium transition-colors duration-300 ring-d {{ $item['active'] ? 'bg-surface text-foreground' : 'text-foreground-muted hover:bg-surface/60 hover:text-foreground' }}">
                            <span class="absolute inset-y-2 left-0 w-0.5 origin-center bg-accent transition-transform duration-500 {{ $item['active'] ? 'scale-y-100' : 'scale-y-0 group-hover:scale-y-50' }}" aria-hidden="true"></span>
                            <svg class="h-[18px] w-[18px] {{ $item['active'] ? 'text-accent-hover' : '' }}" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">{!! $item['icon'] !!}</svg>
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span aria-disabled="true" class="flex cursor-not-allowed items-center gap-3 px-3 py-3 text-sm font-medium text-foreground-muted/45">
                            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">{!! $item['icon'] !!}</svg>
                            {{ $item['label'] }}
                            <span class="ml-auto text-[9px] uppercase tracking-[0.16em]">Soon</span>
                        </span>
                    @endif
                @endforeach
            </nav>

            <div class="border-t border-border p-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-3 text-sm text-foreground-muted transition-colors hover:text-foreground ring-d">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/></svg>
                    Back to website
                </a>
                @if (Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 px-3 py-3 text-sm text-foreground-muted transition-colors hover:bg-surface/60 hover:text-[#FF8A80] ring-d">
                            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17l5-5-5-5M20 12H9M12 21H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h7"/></svg>
                            Logout
                        </button>
                    </form>
                @else
                    <span class="flex cursor-not-allowed items-center gap-3 px-3 py-3 text-sm text-foreground-muted/45" aria-disabled="true">
                        Logout
                    </span>
                @endif
                <x-public.belt-stripe class="mt-3 opacity-70" />
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col lg:overflow-y-auto">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-border bg-background/85 px-5 backdrop-blur-md md:h-20 md:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="nav = true"
                            class="inline-flex h-10 w-10 items-center justify-center text-foreground transition-colors hover:bg-white/5 ring-d lg:hidden"
                            aria-controls="student-nav" :aria-expanded="nav ? 'true' : 'false'" aria-label="Open navigation">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h10"/></svg>
                    </button>
                    <h1 class="font-display text-3xl leading-none tracking-wide text-foreground">@yield('page-title', 'Student Portal')</h1>
                </div>
                @auth
                    <div class="flex items-center gap-3">
                        <span class="hidden text-right sm:block">
                            <span class="block text-sm font-medium text-foreground">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] uppercase tracking-[0.18em] text-foreground-muted">Student</span>
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center border border-border bg-surface font-display text-lg text-foreground" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'S', 0, 1)) }}
                        </span>
                    </div>
                @endauth
            </header>

            <main id="main" class="flex-1 bg-background">
                @yield('content')
            </main>
        </div>
    </div>
@endsection

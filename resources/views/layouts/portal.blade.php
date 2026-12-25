@extends('layouts.app')

{{-- Shell for the student and admin portals. Expects $portalNav, $portalLabel, $portalHome and $portalRole --}}
@php
    $portalNav = array_map(fn ($item) => $item + [
        'url' => Route::has($item['route']) ? route($item['route']) : null,
        'active' => request()->routeIs($item['match']),
    ], $portalNav);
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
                <a href="{{ route($portalHome) }}" class="flex items-center gap-3 ring-d">
                    <span class="block h-7 w-1.5 bg-accent" aria-hidden="true"></span>
                    <span class="font-display text-[1.75rem] leading-none tracking-wide">{{ config('academy.name', 'BJJ Academy') }}</span>
                </a>
                <p class="mt-3 text-[10px] font-semibold uppercase tracking-[0.28em] text-foreground-muted">{{ $portalLabel }}</p>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-5" aria-label="{{ $portalLabel }}">
                @foreach ($portalNav as $item)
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
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-border bg-background/85 px-5 backdrop-blur-md md:h-20 md:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="nav = true"
                            class="inline-flex h-10 w-10 items-center justify-center text-foreground transition-colors hover:bg-white/5 ring-d lg:hidden"
                            aria-controls="student-nav" :aria-expanded="nav ? 'true' : 'false'" aria-label="Open navigation">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h10"/></svg>
                    </button>
                    <h1 class="font-display text-3xl leading-none tracking-wide text-foreground">@yield('page-title', $portalLabel)</h1>
                </div>
                @auth
                    <div class="flex items-center gap-3">
                        <span class="hidden text-right sm:block">
                            <span class="block text-sm font-medium text-foreground">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] uppercase tracking-[0.18em] text-foreground-muted">{{ $portalRole }}</span>
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center border border-border bg-surface font-display text-lg text-foreground" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'S', 0, 1)) }}
                        </span>
                    </div>
                @endauth
            </header>

            <main id="main" class="flex-1 bg-background">
                @if (session('success') || $errors->any())
                    <div class="px-5 pt-6 md:px-8">
                        <div class="mx-auto max-w-6xl">
                            @if (session('success'))
                                <p class="border border-success/40 bg-success/10 p-4 text-sm text-[#BFE8CF]" role="status">{{ session('success') }}</p>
                            @else
                                <p class="border border-accent-hover/40 bg-accent/10 p-4 text-sm text-[#FF8A80]" role="alert">{{ $errors->first() }}</p>
                            @endif
                        </div>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
@endsection

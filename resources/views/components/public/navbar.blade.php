@php
    /*
     * Header: brand, primary links, then Login and the red booking button.
     * Links whose route is not registered yet are shown muted and not clickable.
     * Every public page opens with a hero / page header, so the bar starts
     * transparent and turns solid (blurred) once the page scrolls.
     */
    $navItems = \App\Support\SiteNavigation::primary();
    $loginUrl = Route::has('login') ? route('login') : null;
@endphp

<header x-data="siteHeader(true)"
        @keydown.escape.window="open = false"
        :data-solid="solid ? 'true' : 'false'"
        :data-menu-open="open ? 'true' : 'false'"
        data-solid="true"
        class="site-header sticky top-0 z-50 border-b">
    <x-public.container class="flex h-16 items-center justify-between gap-6 md:h-20">
        <div class="flex items-center gap-12">
            <a href="{{ route('home') }}"
               class="group flex items-center gap-3 font-display text-[1.75rem] leading-none tracking-wide text-foreground ring-d">
                <span class="relative block h-7 w-1.5 overflow-hidden bg-accent transition-all duration-500 group-hover:w-2.5" aria-hidden="true"></span>
                {{ config('academy.name') }}
            </a>

            <nav aria-label="Primary"
                 x-data="navIndicator"
                 @mouseleave="reset()"
                 class="relative hidden items-center gap-8 lg:flex">
                @foreach ($navItems as $item)
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}"
                           @mouseenter="moveTo($el)"
                           @focus="moveTo($el)"
                           @if ($item['active']) aria-current="page" @endif
                           class="py-2 text-[0.8125rem] font-medium uppercase tracking-[0.14em] transition-colors duration-300 ring-d {{ $item['active'] ? 'text-foreground' : 'text-foreground/70 hover:text-foreground' }}">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span aria-disabled="true"
                              class="cursor-not-allowed py-2 text-[0.8125rem] font-medium uppercase tracking-[0.14em] text-foreground-muted/50">
                            {{ $item['label'] }}
                        </span>
                    @endif
                @endforeach
                <span class="nav-indicator"
                      aria-hidden="true"
                      :style="`transform: translateX(${x}px); width: ${w}px; opacity: ${visible ? 1 : 0}`"
                      style="opacity: 0"></span>
            </nav>
        </div>

        <div class="hidden items-center gap-7 md:flex">
            @if ($loginUrl)
                <a href="{{ $loginUrl }}"
                   class="link-u text-[0.8125rem] font-medium uppercase tracking-[0.14em] text-foreground/80 hover:text-foreground ring-d">
                    Login
                </a>
            @else
                <span aria-disabled="true" class="cursor-not-allowed text-[0.8125rem] font-medium uppercase tracking-[0.14em] text-foreground-muted/50">
                    Login
                </span>
            @endif

            <x-public.button variant="primary" size="sm" :href="route('trial.create')" :arrow="true">
                Book a Free Trial
            </x-public.button>

            {{-- Tablet: links live in the menu panel --}}
            <button type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xs text-foreground transition-colors ring-d hover:bg-white/5 lg:hidden"
                    aria-controls="mobile-menu"
                    :aria-expanded="open ? 'true' : 'false'"
                    :aria-label="open ? 'Close menu' : 'Open menu'"
                    @click="open = !open">
                <span class="relative block h-3.5 w-6" aria-hidden="true">
                    <span class="absolute left-0 top-0 h-0.5 w-6 bg-current transition-all duration-500" :class="open ? 'top-1.5 rotate-45' : ''"></span>
                    <span class="absolute bottom-0 right-0 h-0.5 bg-current transition-all duration-500" :class="open ? 'bottom-1.5 w-6 -rotate-45' : 'w-4'"></span>
                </span>
            </button>
        </div>

        <button type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xs text-foreground transition-colors ring-d hover:bg-white/5 md:hidden"
                aria-controls="mobile-menu"
                :aria-expanded="open ? 'true' : 'false'"
                :aria-label="open ? 'Close menu' : 'Open menu'"
                aria-label="Open menu"
                @click="open = !open">
            <span class="relative block h-3.5 w-6" aria-hidden="true">
                <span class="absolute left-0 top-0 h-0.5 w-6 bg-current transition-all duration-500" :class="open ? 'top-1.5 rotate-45' : ''"></span>
                <span class="absolute bottom-0 right-0 h-0.5 bg-current transition-all duration-500" :class="open ? 'bottom-1.5 w-6 -rotate-45' : 'w-4'"></span>
            </span>
        </button>
    </x-public.container>

    {{-- Mobile / tablet menu --}}
    <div id="mobile-menu"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 -translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-x-0 bottom-0 top-16 overflow-y-auto border-t border-border bg-background/[0.97] backdrop-blur-xl md:top-20 lg:hidden">
        <div class="grid-lines pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <x-public.container class="relative flex min-h-full flex-col pb-10 pt-6">
            <nav aria-label="Mobile">
                <ul>
                    @foreach ($navItems as $item)
                        <li class="mobile-link border-b border-border" style="--i: {{ $loop->index }}">
                            @if ($item['url'])
                                <a href="{{ $item['url'] }}"
                                   @click="open = false"
                                   @if ($item['active']) aria-current="page" @endif
                                   class="group flex items-center justify-between py-4 font-display text-[2.5rem] leading-none tracking-wide ring-d {{ $item['active'] ? 'text-foreground' : 'text-foreground/75 hover:text-foreground' }}">
                                    <span class="flex items-baseline gap-4">
                                        <span class="font-sans text-[11px] font-semibold tracking-[0.2em] text-foreground-muted">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        {{ $item['label'] }}
                                    </span>
                                    @if ($item['active'])
                                        <span class="h-0.5 w-8 bg-accent" aria-hidden="true"></span>
                                    @else
                                        <svg class="h-5 w-5 -translate-x-2 text-accent opacity-0 transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                    @endif
                                </a>
                            @else
                                <span aria-disabled="true" class="flex items-baseline gap-4 py-4 font-display text-[2.5rem] leading-none tracking-wide text-foreground-muted/40">
                                    <span class="font-sans text-[11px] font-semibold tracking-[0.2em]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    {{ $item['label'] }}
                                </span>
                            @endif
                        </li>
                    @endforeach
                    <li class="mobile-link" style="--i: {{ count($navItems) }}">
                        @if ($loginUrl)
                            <a href="{{ $loginUrl }}" @click="open = false"
                               class="flex py-5 text-sm font-semibold uppercase tracking-[0.2em] text-foreground ring-d">Login</a>
                        @else
                            <span aria-disabled="true" class="flex py-5 text-sm font-semibold uppercase tracking-[0.2em] text-foreground-muted/50">Login</span>
                        @endif
                    </li>
                </ul>
            </nav>

            <div class="mobile-link mt-auto pt-8" style="--i: {{ count($navItems) + 1 }}">
                <x-public.button variant="primary" size="lg" class="w-full" :href="route('trial.create')" :arrow="true" @click="open = false">
                    Book a Free Trial
                </x-public.button>
                <x-public.belt-stripe class="mt-8 opacity-80" />
            </div>
        </x-public.container>
    </div>
</header>

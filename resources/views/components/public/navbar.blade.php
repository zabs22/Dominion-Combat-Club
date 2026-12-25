@php
    // Pages that do not exist yet (for example About) are left out until their route is added.
    $items = array_filter(\App\Support\SiteNavigation::primary(), fn ($item) => $item['url']);
    $items[] = match (auth()->user()?->role) {
        'admin' => \App\Support\SiteNavigation::item('Admin', 'admin.dashboard', 'admin.*'),
        'student' => \App\Support\SiteNavigation::item('My classes', 'student.dashboard'),
        default => \App\Support\SiteNavigation::item('Log in', 'login'),
    };
@endphp

<header x-data="siteHeader" @keydown.escape.window="open = false" class="site-header flood">
    <x-public.container class="flex h-20 items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="font-display text-xl font-extrabold leading-none tracking-tight [font-stretch:115%]">
            {{ config('academy.name') }}
        </a>

        <nav aria-label="Primary" class="hidden items-center gap-5 whitespace-nowrap lg:flex xl:gap-7">
            @foreach ($items as $item)
                <a href="{{ $item['url'] }}" class="nav-link" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-6 lg:flex">
            @unless (request()->routeIs('home'))
                <div class="hidden min-[1440px]:block"><x-public.rank-picker name="rank-header" /></div>
            @endunless
            @auth
                <x-public.log-out size="sm" />
            @else
                <x-public.button size="sm" :href="route('trial.create')">Book a free trial</x-public.button>
            @endauth
        </div>

        <button type="button" class="min-h-11 px-2 font-semibold lg:hidden" aria-controls="menu"
                :aria-expanded="open.toString()" aria-expanded="false" @click="open = !open"
                x-text="open ? 'Close' : 'Menu'">Menu</button>
    </x-public.container>

    <div id="menu" x-show="open" x-cloak class="flood fixed inset-x-0 bottom-0 top-20 overflow-y-auto lg:hidden">
        <x-public.container class="flex min-h-full flex-col justify-between gap-10 py-8">
            <nav aria-label="Mobile" class="flex flex-col gap-3">
                @foreach ($items as $item)
                    <a href="{{ $item['url'] }}" class="t-section {{ $item['active'] ? 'underline decoration-4 underline-offset-8' : '' }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <div class="space-y-8">
                <x-public.rank-picker name="rank-menu" />
                @auth
                    <x-public.log-out size="lg" />
                @else
                    <x-public.button size="lg" :href="route('trial.create')">Book a free trial</x-public.button>
                @endauth
            </div>
        </x-public.container>
    </div>
</header>

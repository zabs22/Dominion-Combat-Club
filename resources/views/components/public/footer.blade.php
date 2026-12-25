@php
    /*
     * Footer: closing statement, wordmark and tagline, then Academy, Programs and Contact columns.
     * Contact values fall back to "Not configured" until set in config/academy.php.
     */
    $footerLinks = \App\Support\SiteNavigation::primary();
    $studentLogin = \App\Support\SiteNavigation::item('Student login', 'login');
    $contactRows = [
        ['label' => 'City', 'value' => config('academy.contact.city')],
        ['label' => 'Address', 'value' => config('academy.contact.address')],
        ['label' => 'Phone', 'value' => config('academy.contact.phone')],
        ['label' => 'Email', 'value' => config('academy.contact.email')],
        ['label' => 'Social', 'value' => config('academy.contact.social')],
    ];
@endphp

<footer class="grain relative overflow-hidden border-t border-border bg-background-secondary">
    <x-public.belt-stripe />

    <x-public.container class="relative">
        {{-- Closing statement --}}
        <div class="flex flex-col gap-8 border-b border-border py-16 md:flex-row md:items-end md:justify-between lg:py-20">
            <p class="display-lg reveal-up max-w-3xl text-foreground">
                Earn every stripe.<br><span class="text-foreground-muted">Start with one class.</span>
            </p>
            <div class="reveal-up" style="--reveal-delay: 150ms">
                <x-public.button variant="primary" size="lg" :href="route('trial.create')" :arrow="true">
                    Book a Free Trial
                </x-public.button>
            </div>
        </div>

        <div class="grid gap-12 py-14 sm:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.45fr] lg:gap-12 lg:py-16">
            <div>
                <p class="flex items-center gap-3 font-display text-4xl leading-none tracking-wide text-foreground">
                    <span class="block h-8 w-1.5 bg-accent" aria-hidden="true"></span>
                    {{ config('academy.name') }}
                </p>
                <p class="mt-5 max-w-xs text-sm leading-relaxed text-foreground-muted">
                    {{ config('academy.tagline') }}
                </p>
            </div>

            <nav aria-labelledby="footer-academy-heading">
                <h2 id="footer-academy-heading" class="text-[11px] font-semibold uppercase tracking-[0.25em] text-foreground-muted">Academy</h2>
                <ul class="mt-6 flex flex-col gap-3.5 text-sm">
                    @foreach ($footerLinks as $link)
                        <li>
                            @if ($link['url'])
                                <a href="{{ $link['url'] }}"
                                   @if ($link['active']) aria-current="page" @endif
                                   class="link-u text-foreground/85 ring-d hover:text-foreground">
                                    {{ $link['label'] }}
                                </a>
                            @else
                                <span aria-disabled="true" class="cursor-not-allowed text-foreground-muted/50">
                                    {{ $link['label'] }}
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.25em] text-foreground-muted">Programs</h2>
                <ul class="mt-6 flex flex-col gap-3.5 text-sm text-foreground/85">
                    @foreach (config('academy.programs') as $program)
                        <li class="flex items-center gap-3">
                            <span class="h-px w-3 bg-accent" aria-hidden="true"></span>{{ $program }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.25em] text-foreground-muted">Contact</h2>
                <dl class="mt-6 flex flex-col gap-3.5 text-sm">
                    @foreach ($contactRows as $row)
                        <div class="grid grid-cols-[5.5rem_1fr] gap-4">
                            <dt class="text-foreground-muted">{{ $row['label'] }}</dt>
                            <dd>
                                @if ($row['value'])
                                    <span class="text-foreground">{{ $row['value'] }}</span>
                                @else
                                    <span class="italic text-foreground-muted/70">Not configured</span>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        <div class="flex flex-col gap-4 border-t border-border py-7 text-xs uppercase tracking-[0.16em] text-foreground-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ config('academy.name') }}. All rights reserved.</p>

            @if ($studentLogin['url'])
                <a href="{{ $studentLogin['url'] }}" class="link-u text-foreground ring-d">
                    {{ $studentLogin['label'] }}
                </a>
            @else
                <span aria-disabled="true" class="cursor-not-allowed">{{ $studentLogin['label'] }}</span>
            @endif
        </div>
    </x-public.container>
</footer>

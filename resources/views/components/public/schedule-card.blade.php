@props(['session', 'showDay' => true])

@php
    $start = $session->starts_at ? $session->starts_at->timezone('Africa/Addis_Ababa') : null;
    $end = $session->ends_at ? $session->ends_at->timezone('Africa/Addis_Ababa') : null;

    $day = $start ? $start->format('l') : '--';
    $date = $start ? $start->format('M j') : null;
    $startTime = $start ? $start->format('g:i') : '--';
    $startMeridiem = $start ? $start->format('A') : '';
    $endTime = $end ? $end->format('g:i A') : '--';
    $classTitle = $session->academyClass->title ?? 'Class';
    $instructorName = $session->instructor && $session->instructor->user ? $session->instructor->user->name : 'TBD';
    $availableSeats = method_exists($session, 'availableSeats') ? $session->availableSeats() : $session->capacity;
    $isFull = $availableSeats <= 0;

    $capacity = (int) ($session->capacity ?? 0);
    $fillPercent = $capacity > 0 ? max(0, min(100, round((($capacity - max(0, $availableSeats)) / $capacity) * 100))) : ($isFull ? 100 : 0);
    $almostFull = ! $isFull && $capacity > 0 && $availableSeats <= max(2, (int) ceil($capacity * 0.2));
@endphp

<article {{ $attributes->merge(['class' => 'group relative flex h-full flex-col overflow-hidden rounded-[3px] border transition-all duration-500 ' . ($isFull
        ? 'border-border bg-[repeating-linear-gradient(135deg,#1a1a1a_0_10px,#171717_10px_20px)]'
        : 'border-border bg-surface hover:-translate-y-1 hover:border-white/25 hover:bg-surface-raised hover:shadow-[0_30px_60px_-30px_rgba(0,0,0,0.9)]')]) }}>
    {{-- Program indicator --}}
    <span class="absolute inset-y-0 left-0 w-[3px] {{ $isFull ? 'bg-white/15' : 'bg-accent' }}" aria-hidden="true"></span>

    <div class="flex flex-1 flex-col p-6 pl-7">
        <div class="flex items-start justify-between gap-4">
            @if ($showDay)
                <div>
                    <p class="font-display text-2xl leading-none tracking-wide {{ $isFull ? 'text-foreground-muted' : 'text-foreground' }}">{{ $day }}</p>
                    @if ($date)
                        <p class="mt-1 text-[11px] font-medium uppercase tracking-[0.18em] text-foreground-muted">{{ $date }}</p>
                    @endif
                </div>
            @else
                <span></span>
            @endif

            <span class="inline-flex shrink-0 items-center gap-1.5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.16em] {{ $isFull
                    ? 'border border-white/15 text-foreground-muted'
                    : ($almostFull ? 'border border-accent-hover/50 bg-accent/15 text-[#FF8A80]' : 'border border-white/15 text-foreground') }}">
                @unless ($isFull)
                    <span class="h-1.5 w-1.5 rounded-full {{ $almostFull ? 'bg-accent-hover' : 'bg-success' }}" aria-hidden="true"></span>
                @endunless
                {{ $isFull ? 'Full' : $availableSeats . ' spots' }}
            </span>
        </div>

        <p class="mt-6 flex items-baseline gap-2 {{ $isFull ? 'text-foreground-muted line-through decoration-accent/70 decoration-2' : 'text-foreground' }}">
            <span class="font-display text-5xl leading-none">{{ $startTime }}</span>
            <span class="font-display text-xl leading-none text-foreground-muted">{{ $startMeridiem }}</span>
        </p>
        <p class="mt-1 text-xs text-foreground-muted">Until {{ $endTime }}</p>

        <h4 class="mt-5 text-base font-semibold {{ $isFull ? 'text-foreground-muted' : 'text-foreground' }}">{{ $classTitle }}</h4>
        <p class="mt-1 text-sm text-foreground-muted">with {{ $instructorName }}</p>

        @if ($capacity > 0)
            <div class="mt-5" aria-hidden="true">
                <div class="h-1 overflow-hidden bg-white/10">
                    <div class="h-full transition-all duration-1000 {{ $isFull ? 'bg-white/30' : ($almostFull ? 'bg-accent-hover' : 'bg-foreground/70') }}" style="width: {{ $fillPercent }}%"></div>
                </div>
            </div>
        @endif

        <div class="mt-6 pt-1">
            @if (! $isFull)
                <a href="{{ route('trial.create') }}"
                   class="btn btn-primary btn-sm w-full ring-d">
                    Book Now
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    <span class="sr-only">{{ $classTitle }}, {{ $day }} {{ $startTime }} {{ $startMeridiem }}</span>
                </a>
            @else
                <button disabled class="btn btn-sm w-full cursor-not-allowed border border-white/10 text-foreground-muted">
                    Class Full
                </button>
            @endif
        </div>
    </div>
</article>

@props(['reservation', 'muted' => false, 'cancellable' => false])

@php
    $session = $reservation->classSession;
    $start = $session?->starts_at?->timezone('Africa/Addis_Ababa');
    $title = $session?->academyClass?->title ?? 'Class';
    $instructor = $session?->instructor?->user?->name;
    $status = $session?->status === 'cancelled' ? 'class cancelled' : strtolower((string) $reservation->status);
    $statusClass = match ($status) {
        'confirmed' => 'border-success/40 bg-success/10 text-[#BFE8CF]',
        'cancelled' => 'border-white/15 text-foreground-muted',
        default => 'border-accent-hover/40 bg-accent/10 text-[#FF8A80]',
    };
@endphp

<li class="group grid grid-cols-[4.5rem_1fr] items-center gap-4 border-b border-border py-4 transition-colors last:border-b-0 sm:grid-cols-[4.5rem_1fr_auto]">
    <div class="flex h-16 flex-col items-center justify-center border {{ $muted ? 'border-border text-foreground-muted' : 'border-border bg-surface text-foreground group-hover:border-white/25' }} transition-colors">
        <span class="font-display text-2xl leading-none">{{ $start ? $start->format('d') : '--' }}</span>
        <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-foreground-muted">{{ $start ? $start->format('M') : '' }}</span>
    </div>
    <div class="min-w-0">
        <p class="truncate text-sm font-semibold {{ $muted ? 'text-foreground-muted' : 'text-foreground' }}">{{ $title }}</p>
        <p class="mt-0.5 truncate text-xs text-foreground-muted">
            {{ $start ? $start->format('l, g:i A') : 'Time TBD' }}@if ($instructor) &middot; with {{ $instructor }}@endif
        </p>
        @if ($reservation->booking_reference)
            <p class="mt-1 font-mono text-[11px] tracking-wider text-foreground-muted/80">{{ $reservation->booking_reference }}</p>
        @endif
        @if ($cancellable && $status === 'confirmed')
            <form method="POST" action="{{ route('student.reservations.cancel', $reservation->id) }}" class="mt-2"
                  onsubmit="return confirm('Cancel your place in this class?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="min-h-8 text-xs text-foreground-muted underline underline-offset-4 hover:text-foreground ring-d">Cancel booking<span class="sr-only">: {{ $title }}</span></button>
            </form>
        @endif
    </div>
    <span class="col-start-2 justify-self-start border px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] sm:col-start-auto sm:justify-self-end {{ $statusClass }}">
        {{ ucfirst($status ?: 'pending') }}
    </span>
</li>

@props(['session'])

{{-- Same row as the public timetable, with admin actions --}}
@php
    $start = $session->starts_at->timezone('Africa/Addis_Ababa');
    $title = $session->academyClass->title ?? 'Class';
    $taken = $session->confirmed_reservations_count;
    $open = $session->status === 'scheduled';
@endphp

<li @class(['slot', 'is-full' => ! $open])>
    <div>
        <p class="slot-time"><time datetime="{{ $start->toIso8601String() }}">{{ $start->format('g:i A') }}</time></p>
        <p class="text-soft">{{ $start->format('l, M j') }}</p>
    </div>
    <div>
        <p class="text-xl font-bold leading-snug">{{ $title }}</p>
        <p class="text-soft">with {{ $session->instructor->user->name ?? 'a coach to be announced' }}</p>
    </div>
    <div>
        <div class="mats" aria-hidden="true">
            @for ($i = 0; $i < min($session->capacity, 40); $i++)<i @class(['is-taken' => $i < $taken])></i>@endfor
        </div>
        <p class="mt-1.5 text-[0.9375rem]">{{ $taken }} of {{ $session->capacity }} places taken</p>
    </div>
    <div class="flex items-center gap-6 lg:justify-self-end">
        @if ($open)
            <a href="{{ route('admin.sessions.edit', $session) }}" class="link">Edit<span class="sr-only"> {{ $title }}, {{ $start->format('l g:i A') }}</span></a>
            <form method="POST" action="{{ route('admin.sessions.cancel', $session) }}" onsubmit="return confirm('Cancel this class? This cannot be undone.')">
                @csrf
                @method('PATCH')
                <button type="submit" class="link cursor-pointer text-soft">Cancel<span class="sr-only"> {{ $title }}, {{ $start->format('l g:i A') }}</span></button>
            </form>
        @else
            <span class="tag">Cancelled</span>
        @endif
    </div>
</li>

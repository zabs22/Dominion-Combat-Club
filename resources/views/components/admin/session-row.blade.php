@props(['session'])

@php $start = $session->starts_at->timezone('Africa/Addis_Ababa'); @endphp

<x-admin.row :title="($session->academyClass->title ?? 'Class').', '.$start->format('D j M, g:i A')"
             :meta="'with '.($session->instructor->user->name ?? 'a coach to be announced').' · '.$session->confirmed_reservations_count.' of '.$session->capacity.' places booked'"
             :tag="$session->status === 'cancelled' ? 'Cancelled' : null"
             :edit="$session->status === 'scheduled' ? route('admin.sessions.edit', $session) : null">
    @if ($session->status === 'scheduled')
        <form method="POST" action="{{ route('admin.sessions.cancel', $session) }}" onsubmit="return confirm('Cancel this class? This cannot be undone.')">
            @csrf
            @method('PATCH')
            <button type="submit" class="link-u text-foreground-muted hover:text-foreground ring-d">Cancel class</button>
        </form>
    @endif
</x-admin.row>

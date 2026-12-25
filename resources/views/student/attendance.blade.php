@extends('layouts.student')

@section('page-title', 'Attendance')

@section('content')
    @php
        // No attendance data is passed to this view yet (no route / controller action).
        // Previously this page rendered 12 hard-coded sample records; it now shows real data only.
        $records = $attendances ?? collect();
    @endphp

    <div class="px-5 py-8 md:px-8 md:py-10">
        <div class="mx-auto max-w-3xl">
            <section class="panel reveal-up p-6 md:p-8">
                <div class="border-b border-border pb-5">
                    <h2 class="font-display text-2xl leading-none tracking-wide text-foreground">Attendance History</h2>
                    <p class="mt-2 text-sm text-foreground-muted">View your attendance record for completed classes.</p>
                </div>

                @if ($records->isNotEmpty())
                    <ul>
                        @foreach ($records as $record)
                            @php $when = $record->classSession?->starts_at?->timezone('Africa/Addis_Ababa'); @endphp
                            <li class="flex items-center gap-4 border-b border-border py-4 last:border-b-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center border border-success/40 bg-success/10 text-success" aria-hidden="true">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-foreground">{{ $record->classSession?->academyClass?->title ?? 'Class' }}</p>
                                    <p class="text-xs text-foreground-muted">{{ $when ? $when->format('l, M j, Y · g:i A') : '' }}</p>
                                </div>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-foreground-muted">{{ ucfirst($record->status ?? '') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="py-14 text-center">
                        <p class="font-display text-3xl tracking-wide text-foreground">No attendance records found.</p>
                        <p class="mt-2 text-sm text-foreground-muted">Your check-ins will appear here after each class.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection

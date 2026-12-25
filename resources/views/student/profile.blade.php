@extends('layouts.student')

@section('page-title', 'My Profile')

@section('content')
    @php
        $user = auth()->user();
        $student = $user->student;
    @endphp

    <div class="px-5 py-8 md:px-8 md:py-10">
        <div class="mx-auto max-w-3xl">
            <section class="panel corner-marks reveal-up overflow-hidden">
                <div class="grain relative flex items-center gap-5 border-b border-border bg-background-secondary p-6 md:p-8">
                    <span class="flex h-16 w-16 shrink-0 items-center justify-center border border-border bg-surface font-display text-3xl text-foreground" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($user->name ?? 'S', 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate font-display text-3xl leading-none tracking-wide text-foreground">{{ $user->name }}</h2>
                        <p class="mt-1 truncate text-sm text-foreground-muted">{{ $user->email }}</p>
                    </div>
                </div>

                <dl class="grid sm:grid-cols-2">
                    @foreach ([
                        ['Name', $user->name],
                        ['Email', $user->email],
                        ['Phone', $student->phone ?? 'Not provided'],
                        ['Date of Birth', $student->date_of_birth ?? 'Not provided'],
                    ] as [$label, $value])
                        <div class="border-b border-border p-6 sm:odd:border-r md:px-8">
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.2em] text-foreground-muted">{{ $label }}</dt>
                            <dd class="mt-2 text-base text-foreground">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="p-6 md:px-8">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-foreground-muted">Emergency Contact</p>
                    <p class="mt-2 text-base text-foreground">{{ $student->guardians()->where('pivot_is_primary', 1) ? 'Set' : 'Not provided' }}</p>
                    <a href="#" class="link-u mt-4 text-xs font-semibold uppercase tracking-[0.16em] text-accent-hover ring-d">Update emergency contact</a>
                </div>
            </section>
        </div>
    </div>
@endsection

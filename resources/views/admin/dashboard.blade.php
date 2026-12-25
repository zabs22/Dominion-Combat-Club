@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    <div class="px-5 pt-8 md:px-8 md:pt-10">
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-px border border-border bg-border lg:grid-cols-4">
            @foreach ($counts as [$label, $count, $route])
                <a href="{{ route($route) }}" class="bg-background p-6 transition-colors hover:bg-surface ring-d">
                    <span class="block font-display text-5xl leading-none text-foreground">{{ $count }}</span>
                    <span class="mt-2 block text-sm text-foreground-muted">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
    <div class="px-5 pt-10 md:px-8"><h2 class="mx-auto max-w-6xl font-display text-3xl leading-none tracking-wide">Next classes</h2></div>
    <x-admin.list :items="$sessions" empty="No classes are scheduled yet. Add a program first, then a coach, a class and its times." :add="route('admin.sessions.create')" add-label="Add to schedule">
        @foreach ($sessions as $session)
            <x-admin.session-row :session="$session" />
        @endforeach
    </x-admin.list>
@endsection

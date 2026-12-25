@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('page')
    <ul class="grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
        @foreach ($counts as [$label, $count, $route])
            <li>
                <a href="{{ route($route) }}" class="tally">
                    <span class="t-section block">{{ $count }}</span>
                    <span class="mt-2 block font-semibold">{{ $label }}</span>
                </a>
            </li>
        @endforeach
    </ul>
    <h2 class="t-section mt-16 mb-8 md:mt-20">Next classes</h2>
    <x-admin.list :items="$sessions" empty="No classes are scheduled yet. Add a program first, then a coach, a class and its times." :add="route('admin.sessions.create')" add-label="Add to schedule">
        @foreach ($sessions as $session)
            <x-admin.session-row :session="$session" />
        @endforeach
    </x-admin.list>
@endsection

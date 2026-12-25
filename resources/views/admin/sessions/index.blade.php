@extends('layouts.admin')

@section('page-title', 'Schedule')

@section('content')
    <x-admin.list :items="$sessions" empty="Nothing is scheduled yet." :add="route('admin.sessions.create')" add-label="Add to schedule">
        @foreach ($sessions as $session)
            <x-admin.session-row :session="$session" />
        @endforeach
    </x-admin.list>
@endsection

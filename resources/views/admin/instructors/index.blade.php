@extends('layouts.admin')

@section('page-title', 'Coaches')

@section('content')
    <x-admin.list :items="$instructors" empty="No coaches yet." :add="route('admin.instructors.create')" add-label="Add coach">
        @foreach ($instructors as $instructor)
            <x-admin.row :title="$instructor->user->name" :meta="$instructor->belt_rank.($instructor->specialization ? ' · '.$instructor->specialization : '')"
                         :tag="$instructor->is_active ? null : 'Hidden'" :edit="route('admin.instructors.edit', $instructor)" />
        @endforeach
    </x-admin.list>
@endsection

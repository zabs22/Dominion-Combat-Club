@extends('layouts.admin')

@section('page-title', 'Clients')

@section('page')
    <x-admin.list :items="$students" empty="No clients yet. They appear here when they create an account." :add="route('admin.students.create')" add-label="Add client">
        @foreach ($students as $student)
            <x-admin.row :title="$student->user->name" :meta="$student->user->phone.' · '.($student->classes->pluck('title')->join(', ') ?: 'Not in a class yet')" :tag="$student->user->is_active ? null : 'Cannot log in'" :edit="route('admin.students.edit', $student)" />
        @endforeach
    </x-admin.list>
@endsection

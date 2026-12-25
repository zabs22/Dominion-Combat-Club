@extends('layouts.admin')

@section('page-title', 'Classes')

@section('content')
    <x-admin.list :items="$classes" empty="No classes yet. A class belongs to a program, so add a program first." :add="route('admin.classes.create')" add-label="Add class">
        @foreach ($classes as $class)
            <x-admin.row :title="$class->title" :meta="$class->program->name.' · '.($class->instructor->user->name ?? 'No regular coach').' · '.$class->duration_minutes.' minutes'"
                         :tag="$class->is_active ? null : 'Hidden'" :edit="route('admin.classes.edit', $class)">
                @if ($class->is_active)
                    <a href="{{ route('admin.sessions.create', ['class' => $class->id]) }}" class="link-u text-foreground ring-d">Add times<span class="sr-only"> for {{ $class->title }}</span></a>
                @endif
            </x-admin.row>
        @endforeach
    </x-admin.list>
@endsection

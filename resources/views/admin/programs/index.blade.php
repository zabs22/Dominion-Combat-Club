@extends('layouts.admin')

@section('page-title', 'Programs')

@section('content')
    <x-admin.list :items="$programs" empty="No programs yet." :add="route('admin.programs.create')" add-label="Add program">
        @foreach ($programs as $program)
            <x-admin.row :title="$program->name" :meta="$program->ageLabel().' · '.$program->academy_classes_count.' '.Str::plural('class', $program->academy_classes_count)"
                         :tag="$program->is_active ? null : 'Hidden'" :edit="route('admin.programs.edit', $program)" />
        @endforeach
    </x-admin.list>
@endsection

@extends('layouts.admin')

@section('page-title', $class->exists ? 'Edit class' : 'Add class')

@section('content')
    <x-admin.form :action="$class->exists ? route('admin.classes.update', $class) : route('admin.classes.store')" :update="$class->exists" :back="route('admin.classes.index')">
        <x-admin.field name="title" label="Name" :value="$class->title" required wide placeholder="Morning fundamentals" />
        <x-admin.field name="program_id" label="Program" :value="$class->program_id" :options="$programs" empty="Choose a program" required />
        <x-admin.field name="instructor_id" label="Regular coach" :value="$class->instructor_id" :options="$coaches" empty="No regular coach" />
        <x-admin.field name="duration_minutes" label="Length in minutes" type="number" min="10" :value="$class->duration_minutes" required />
        <x-admin.field name="default_capacity" label="Places" type="number" min="1" :value="$class->default_capacity" required hint="New sessions start with this number." />
        <x-admin.field name="skill_level" label="Level" :value="$class->skill_level" :options="\App\Http\Controllers\Admin\AcademyClassController::LEVELS" required />
        <x-admin.field name="description" label="Description (optional)" type="textarea" :value="$class->description" wide />
        <x-admin.field name="is_active" label="Active" type="checkbox" :value="$class->is_active" hint="Turn off to stop scheduling this class. Sessions already on the schedule stay." wide />
    </x-admin.form>
@endsection

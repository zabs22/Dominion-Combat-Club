@extends('layouts.admin')

@section('page-title', $program->exists ? 'Edit program' : 'Add program')

@section('content')
    <x-admin.form :action="$program->exists ? route('admin.programs.update', $program) : route('admin.programs.store')" :update="$program->exists" :back="route('admin.programs.index')">
        <x-admin.field name="name" label="Name" :value="$program->name" required wide />
        <x-admin.field name="description" label="Description" type="textarea" :value="$program->description" required wide />
        <x-admin.field name="audience" label="For" :value="$program->audience" :options="\App\Http\Controllers\Admin\ProgramController::AUDIENCES" required />
        <x-admin.field name="sort_order" label="Position" type="number" min="0" :value="$program->sort_order" required hint="Lower numbers come first. The homepage shows the first four." />
        <x-admin.field name="minimum_age" label="Youngest age (optional)" type="number" min="1" :value="$program->minimum_age" />
        <x-admin.field name="maximum_age" label="Oldest age (optional)" type="number" min="1" :value="$program->maximum_age" />
        <x-admin.field name="photo" label="Photo (optional)" type="file" accept="image/jpeg,image/png,image/webp" :hint="$program->image_path ? 'Leave empty to keep the current photo.' : 'JPG, PNG or WebP, up to 4 MB.'" wide />
        <x-admin.field name="is_active" label="Show on the website" type="checkbox" :value="$program->is_active" wide />
    </x-admin.form>
@endsection

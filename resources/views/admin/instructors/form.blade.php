@extends('layouts.admin')

@section('page-title', $instructor->exists ? 'Edit coach' : 'Add coach')

@section('content')
    <x-admin.form :action="$instructor->exists ? route('admin.instructors.update', $instructor) : route('admin.instructors.store')" :update="$instructor->exists" :back="route('admin.instructors.index')">
        <x-admin.field name="name" label="Full name" :value="$instructor->user?->name" required wide />
        <x-admin.field name="belt_rank" label="Rank" :value="$instructor->belt_rank" required placeholder="Black belt" hint="The belt colour in this text sets the colour on the coach card." />
        <x-admin.field name="years_experience" label="Years of experience (optional)" type="number" min="0" :value="$instructor->years_experience" />
        <x-admin.field name="specialization" label="Teaches (optional)" :value="$instructor->specialization" placeholder="Gi fundamentals" wide />
        <x-admin.field name="biography" label="Biography (optional)" type="textarea" :value="$instructor->biography" wide />
        <x-admin.field name="photo" label="Photo (optional)" type="file" accept="image/jpeg,image/png,image/webp" :hint="$instructor->photo_path ? 'Leave empty to keep the current photo.' : 'Portrait works best. JPG, PNG or WebP, up to 4 MB.'" wide />
        <x-admin.field name="is_active" label="Show on the website" type="checkbox" :value="$instructor->is_active" wide />
    </x-admin.form>
@endsection

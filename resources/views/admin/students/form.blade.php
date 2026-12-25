@extends('layouts.admin')

@section('page-title', $student->exists ? 'Edit client' : 'Add client')

@section('content')
    <x-admin.form :action="$student->exists ? route('admin.students.update', $student) : route('admin.students.store')" :update="$student->exists" :back="route('admin.students.index')">
        <x-admin.field name="name" label="Full name" :value="$student->user?->name" required wide />
        <x-admin.field name="phone" label="Phone number" type="tel" :value="$student->user?->phone" required hint="They log in with this number." />
        <x-admin.field name="password" :label="$student->exists ? 'New password' : 'Password'" type="password" autocomplete="new-password" :required="! $student->exists"
                       :hint="$student->exists ? 'Leave empty to keep the current one. A new one logs them out everywhere.' : 'At least 8 characters.'" />
        @if ($student->exists)
            <x-admin.field name="is_active" label="Can log in" type="checkbox" :value="$student->user->is_active" wide />
        @endif
    </x-admin.form>
@endsection

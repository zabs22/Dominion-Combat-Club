@extends('layouts.admin')

@section('page-title', $session->exists ? 'Edit '.$session->academyClass->title : 'Add to schedule')

@php $start = $session->starts_at?->timezone('Africa/Addis_Ababa'); @endphp

@section('content')
    <x-admin.form :action="$session->exists ? route('admin.sessions.update', $session) : route('admin.sessions.store')" :update="$session->exists" :back="route('admin.sessions.index')">
        @unless ($session->exists)
            <x-admin.field name="class_id" label="Class" :value="request('class')" :options="$classes" empty="Choose a class" required wide />
        @endunless
        <x-admin.field name="date" label="Date" type="date" :value="$start?->format('Y-m-d')" :min="now('Africa/Addis_Ababa')->format('Y-m-d')" required />
        <x-admin.field name="time" label="Start time" type="time" :value="$start?->format('H:i')" required hint="Addis Ababa time." />
        <x-admin.field name="instructor_id" label="Coach" :value="$session->instructor_id" :options="$coaches" :empty="$session->exists ? 'To be announced' : 'The regular coach'" />
        <x-admin.field name="capacity" label="Places" type="number" min="1" :value="$session->capacity" :required="$session->exists" :hint="$session->exists ? null : 'Leave empty to use the number set on the class.'" />
        @unless ($session->exists)
            <x-admin.field name="weeks" label="Repeat weekly" type="number" min="1" max="26" value="1" required hint="1 adds this date only. 8 adds the same day and time for 8 weeks." wide />
        @endunless
    </x-admin.form>
@endsection

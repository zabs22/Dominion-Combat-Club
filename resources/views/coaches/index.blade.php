@extends('layouts.public', ['title' => 'Coaches'])

@section('content')
    <x-public.page-header title="Meet your coaches" belt="knot"
                          subtitle="Every class is led by a coach who watches, corrects and rolls with you." />

    <section class="py-20 md:py-28">
        <x-public.container>
            <x-public.featured-coach class="mb-20" />
            <div class="grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($instructors as $instructor)
                    <x-public.coach-card :instructor="$instructor" />
                @empty
                    <p class="col-span-full text-soft">Coach profiles are on their way.</p>
                @endforelse
            </div>
        </x-public.container>
    </section>

    <x-public.sections.trial-cta-section />
@endsection

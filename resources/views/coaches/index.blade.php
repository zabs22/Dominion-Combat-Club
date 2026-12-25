@extends('layouts.public')

@section('content')
    <x-public.page-header title="Meet the | coaches."
                          eyebrow="Coaches"
                          outline="Coaches"
                          subtitle="Learn from experienced instructors dedicated to your development." />

    <section class="bg-background py-20 md:py-28">
        <x-public.container>
            @if ($instructors->count() > 0)
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-stagger="110">
                    @foreach ($instructors as $instructor)
                        <div class="reveal-up">
                            <x-public.coach-card :instructor="$instructor" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-dashed border-border py-20 text-center">
                    <p class="text-foreground-muted">No instructor profiles available at this time.</p>
                </div>
            @endif
        </x-public.container>
    </section>

    <x-public.sections.trial-cta-section />
@endsection

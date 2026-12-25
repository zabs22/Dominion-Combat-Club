@extends('layouts.public')

@section('content')
    <x-public.page-header title="Find your | program."
                          eyebrow="Programs"
                          outline="Programs"
                          subtitle="Structured training for every level, from absolute beginner to experienced practitioner." />

    <section class="relative bg-background py-20 md:py-28">
        <x-public.container>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-stagger="110">
                @forelse ($programs as $program)
                    <div class="reveal-up">
                        <x-public.program-card :program="$program" :index="$loop->iteration" />
                    </div>
                @empty
                    <div class="col-span-full border border-dashed border-border py-20 text-center">
                        <p class="text-foreground-muted">No programs available at this time.</p>
                    </div>
                @endforelse
            </div>
        </x-public.container>
    </section>

    <x-public.sections.trial-cta-section />
@endsection

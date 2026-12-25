@extends('layouts.public', ['title' => 'Programs'])

@section('content')
    <x-public.page-header title="Find your program" belt="wave"
                          subtitle="Open a panel to see who it is for and what you will learn." />

    <section class="overflow-hidden py-16 md:py-24">
        <x-public.container>
            @if ($programs->isNotEmpty())
                <x-public.fold :programs="$programs" />
            @else
                <p class="text-soft">Programs are being prepared. Contact us to hear what is coming.</p>
            @endif
        </x-public.container>
    </section>

    <x-public.class-finder :programs="$programs" />
    <x-public.sections.faq-section />
@endsection

@extends('layouts.public', ['title' => 'Contact'])

@section('content')
    <x-public.page-header title="Come and say hello" belt="wave"
                          subtitle="Call, write or walk in. You are welcome to watch a class before you try one." />

    <section class="py-20 md:py-28">
        <x-public.container class="grid gap-12 lg:grid-cols-[1fr_1.5fr] lg:gap-20">
            <div>
                <h2 class="t-section">How to reach us</h2>
                <x-public.contact-info class="mt-8 text-lg" />
                <x-public.button class="mt-10" size="lg" :href="route('trial.create')">Book a free trial</x-public.button>
            </div>
            <x-public.map-panel />
        </x-public.container>
    </section>

    <x-public.sections.faq-section />
@endsection

@extends('layouts.public')

@section('content')
    <x-public.page-header title="Get in | touch."
                          eyebrow="Contact"
                          outline="Contact"
                          subtitle="Have questions? We'd love to hear from you." />

    @php
        $rows = [
            ['icon' => 'address', 'label' => 'Address', 'value' => $settings['academy_address'] ?? 'Addis Ababa, Ethiopia', 'placeholder' => true],
            ['icon' => 'phone', 'label' => 'Phone', 'value' => $settings['academy_phone'] ?? '+251 11 123 4567', 'placeholder' => true],
            ['icon' => 'email', 'label' => 'Email', 'value' => $settings['academy_email'] ?? 'hello@bjjacademy.example', 'placeholder' => true],
            ['icon' => 'hours', 'label' => 'Opening Hours', 'value' => $settings['opening_hours'] ?? 'Mon–Sat: 6:00 AM – 9:00 PM', 'placeholder' => true],
        ];
    @endphp

    <section class="bg-background py-20 md:py-28">
        <x-public.container>
            <div class="grid gap-14 lg:grid-cols-2 lg:gap-20">
                <div>
                    <p class="eyebrow reveal-fade"><span class="text-foreground">01</span><span>Details</span></p>
                    <h2 class="display-lg reveal-up mt-6 text-foreground">Come train<br>with us.</h2>

                    <x-public.contact-info :rows="$rows" class="mt-12" />

                    <div class="reveal-up mt-10">
                        <x-public.button variant="primary" size="lg" :href="route('trial.create')" :arrow="true">
                            Book a Free Trial
                        </x-public.button>
                    </div>
                </div>

                <x-public.map-panel class="lg:min-h-full" />
            </div>
        </x-public.container>
    </section>
@endsection

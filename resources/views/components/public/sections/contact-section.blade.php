@php
    $rows = [
        ['icon' => 'address', 'label' => 'Address', 'value' => 'Addis Ababa, Ethiopia', 'placeholder' => true],
        ['icon' => 'phone', 'label' => 'Phone', 'value' => '+251 11 123 4567', 'placeholder' => true],
        ['icon' => 'email', 'label' => 'Email', 'value' => 'hello@bjjacademy.example', 'placeholder' => true],
        ['icon' => 'hours', 'label' => 'Opening Hours', 'value' => 'Mon–Sat: 6:00 AM – 9:00 PM', 'placeholder' => true],
    ];
@endphp

<section class="relative bg-background py-24 md:py-36" aria-labelledby="visit-heading">
    <x-public.container>
        <div class="grid gap-14 lg:grid-cols-2 lg:gap-20">
            <div>
                <p class="eyebrow reveal-fade"><span class="text-foreground">08</span><span>Visit us</span></p>
                <h2 id="visit-heading" class="display-lg reveal-up mt-6 text-foreground">Find the<br>academy.</h2>

                <x-public.contact-info :rows="$rows" class="mt-12" />

                <div class="reveal-up mt-10">
                    <x-public.button variant="primary" :href="route('trial.create')" :arrow="true">
                        Book a Free Trial
                    </x-public.button>
                </div>
            </div>

            <x-public.map-panel class="lg:min-h-full" />
        </div>
    </x-public.container>
</section>

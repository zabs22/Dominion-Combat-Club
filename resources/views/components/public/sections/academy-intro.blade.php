<section id="academy" class="py-20 md:py-32">
    <x-public.container class="grid gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-6">
            <div class="relative lg:sticky lg:top-28">
                <img src="{{ asset('images/demo/coaching.jpg') }}" alt="A coach explaining a technique to students on the mat" loading="lazy" class="photo aspect-[4/5] rounded-md">
                <img src="{{ asset('images/demo/belt.jpg') }}" alt="Hands holding a white belt" loading="lazy" class="photo absolute -bottom-10 -right-3 hidden !h-auto !w-[42%] rounded-md border-8 border-gi sm:block lg:-right-10">
            </div>
        </div>
        <div class="lg:col-span-6 lg:pl-10">
            <h2 class="t-section">Technique beats size. That is the whole idea.</h2>
            <p class="t-lead mt-7">
                Jiu-jitsu teaches a smaller person to control a larger one with grips, angles and patience.
                You learn it with a partner, one position at a time.
            </p>
            <dl class="mt-12 space-y-8">
                @foreach ([
                    'You can start today' => 'No experience and no gi needed. Fundamentals classes assume you have never stepped on a mat.',
                    'There is a clear path' => 'The curriculum runs from first falls to advanced positions, with five belts along the way.',
                    'Your partner comes first' => 'We tap early, let go at once and look after each other. That is how everyone trains tomorrow too.',
                    'It follows you home' => 'Staying calm while someone holds you down is useful practice for the rest of life.',
                ] as $point => $detail)
                    <div>
                        <dt class="t-card">{{ $point }}</dt>
                        <dd class="mt-2 max-w-lg text-soft">{{ $detail }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </x-public.container>
</section>

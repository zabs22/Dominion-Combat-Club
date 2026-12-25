<section class="hero flood" aria-labelledby="hero-heading">
    <div class="stage" data-belt="knot"></div>

    <x-public.container class="hero-copy flex flex-1 flex-col justify-end gap-8 pb-10 lg:gap-6 lg:pb-6">
        <div class="hero-title">
            <h1 id="hero-heading" class="t-giant grapple" data-grapple>
                <span>Yield,</span>
                <span>then win.</span>
            </h1>
            @if ($coach = \App\Support\Photo::url('images/coaches/hero-coach.webp'))
                {{-- Trying on a belt here dyes the one around the coach's neck --}}
                <div class="hero-coach" style="--ratio: 1462 / 1620; --weave: url('{{ asset('images/coaches/hero-coach-belt.webp') }}')">
                    <img src="{{ $coach }}" alt="A coach in a white gi, sitting cross-legged and smiling, with a belt around the neck and both hands making a shaka" fetchpriority="high">
                    <span aria-hidden="true"></span>
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-end justify-between gap-x-12 gap-y-8 lg:flex-nowrap">
            <div>
                <p class="t-lead max-w-[27rem]">
                    Brazilian jiu-jitsu in Addis Ababa for adults, teens and kids. Your first class is free.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-public.button size="lg" :href="route('trial.create')">Book a free trial</x-public.button>
                    <x-public.button size="lg" variant="outline" :href="route('schedule.index')">See the schedule</x-public.button>
                </div>
            </div>
            <div class="flood -m-4 lg:shrink-0 rounded-md p-4">
                <p class="mb-5 font-semibold">Try on a belt</p>
                <x-public.rank-picker name="rank-hero" large />
            </div>
        </div>
    </x-public.container>
</section>

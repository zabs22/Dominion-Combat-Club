@props(['schedule'])

<section class="relative bg-background-secondary py-24 md:py-36">
    <x-public.container>
        <div class="mb-14 flex flex-col gap-8 md:mb-16 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow reveal-fade"><span class="text-foreground">04</span><span>Training schedule</span></p>
                <h2 class="display-lg reveal-up mt-6 text-foreground">Next on the mat.</h2>
                <p class="reveal-up mt-5 max-w-md text-base leading-relaxed text-foreground-muted" style="--reveal-delay: 100ms">
                    Upcoming classes. Book a trial to reserve your spot. Times shown in Addis Ababa local time.
                </p>
            </div>
            <div class="reveal-up">
                <x-public.button variant="outline" :href="route('schedule.index')" :arrow="true">View Full Schedule</x-public.button>
            </div>
        </div>

        @if ($schedule->count() > 0)
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-stagger="90">
                @foreach ($schedule as $session)
                    <div class="reveal-up">
                        <x-public.schedule-card :session="$session" />
                    </div>
                @endforeach
            </div>
        @else
            <div class="reveal-fade border border-dashed border-border px-6 py-16 text-center">
                <p class="font-display text-3xl tracking-wide text-foreground">No classes scheduled yet.</p>
                <p class="mt-2 text-sm text-foreground-muted">New sessions are published regularly. Check back soon.</p>
            </div>
        @endif
    </x-public.container>
</section>

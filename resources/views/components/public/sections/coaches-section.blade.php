@props(['coaches'])

<section class="relative bg-background py-24 md:py-36">
    <x-public.container>
        <div class="mb-14 flex flex-col gap-8 md:mb-20 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow reveal-fade"><span class="text-foreground">05</span><span>Coaches</span></p>
                <h2 class="display-lg reveal-up mt-6 text-foreground">Learn from<br>experienced instructors.</h2>
            </div>
            @if (Route::has('coaches.index'))
                <div class="reveal-up">
                    <x-public.button variant="outline" :href="route('coaches.index')" :arrow="true">Meet the Team</x-public.button>
                </div>
            @endif
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-stagger="110">
            @forelse ($coaches as $coach)
                <div class="reveal-up">
                    <x-public.coach-card :instructor="$coach" />
                </div>
            @empty
                <div class="col-span-full border border-dashed border-border py-20 text-center">
                    <p class="text-foreground-muted">No instructor profiles available at this time.</p>
                </div>
            @endforelse
        </div>
    </x-public.container>
</section>

@props(['programs'])

<section class="relative overflow-hidden bg-background-secondary py-24 md:py-36">
    <div class="grid-lines pointer-events-none absolute inset-0" aria-hidden="true"></div>

    <x-public.container class="relative">
        <div class="mb-14 flex flex-col gap-8 md:mb-20 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow reveal-fade"><span class="text-foreground">02</span><span>Programs</span></p>
                <h2 class="display-lg reveal-up mt-6 max-w-2xl text-foreground">
                    Structured training<br>for every level.
                </h2>
            </div>
            @if ($programs->count() > 0)
                <div class="reveal-up">
                    <x-public.button variant="outline" :href="route('programs.index')" :arrow="true">View All Programs</x-public.button>
                </div>
            @endif
        </div>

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

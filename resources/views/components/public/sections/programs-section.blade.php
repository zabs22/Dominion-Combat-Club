@props(['programs'])

<section class="overflow-hidden py-20 md:py-28">
    <x-public.container>
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6 md:mb-14">
            <h2 class="t-section max-w-[18ch]">A class for every body and every start</h2>
            <a href="{{ route('programs.index') }}" class="link">All programs</a>
        </div>
        @if ($programs->isNotEmpty())
            <x-public.fold :programs="$programs" />
        @else
            <p class="text-soft">Programs are being prepared. Contact us to hear what is coming.</p>
        @endif
    </x-public.container>
</section>

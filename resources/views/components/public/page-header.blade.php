@props(['title', 'subtitle' => null, 'belt' => 'wave'])

<section class="page-head flood">
    <div class="stage" data-belt="{{ $belt }}"></div>
    <x-public.container class="pointer-events-none relative z-[2] flex min-h-[25rem] flex-col justify-end pb-12 pt-20 md:min-h-[31rem] md:pb-16">
        <h1 class="t-page max-w-[62rem]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="t-lead mt-6">{{ $subtitle }}</p>
        @endif
    </x-public.container>
</section>

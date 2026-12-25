@php
    // Real screenshots only (config/academy.php, showcase). Missing files are shown
    // as placeholders outside production, and skipped in production.
    $screens = collect(config('academy.showcase.screens', []))
        ->map(fn (array $screen) => ['image' => \App\Support\Photo::url($screen['image'] ?? null)] + $screen)
        ->filter(fn (array $screen) => $screen['image'] || ! app()->isProduction())
        ->values();
@endphp

@if ($screens->isNotEmpty())
    <section class="flood py-20 md:py-28" aria-labelledby="showcase-heading" data-enter>
        <x-public.container>
            <h2 id="showcase-heading" class="t-section max-w-[20ch]">{{ config('academy.showcase.title') }}</h2>
            <ol class="showcase mt-12 md:mt-14">
                @foreach ($screens as $screen)
                    <li style="--i: {{ $loop->index }}">
                        <x-public.phone :image="$screen['image']" :alt="$screen['alt'] ?? $screen['label']" />
                        <h3 class="t-card relative mt-7">{{ $screen['label'] }}</h3>
                        <p class="mt-2">{{ $screen['text'] }}</p>
                        @if (! empty($screen['route']))
                            <a href="{{ route($screen['route']) }}" class="link mt-3 inline-block">{{ $screen['action'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ol>
            @if ($note = config('academy.showcase.note'))
                <p class="mt-12 text-[0.9375rem]">{{ $note }}</p>
            @endif
        </x-public.container>
    </section>
@endif

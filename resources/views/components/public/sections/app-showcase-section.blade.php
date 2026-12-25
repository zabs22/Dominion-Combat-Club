@php
    // Real screenshots only (config/academy.php, showcase). Missing files are shown
    // as placeholders outside production, and skipped in production.
    $screens = collect(config('academy.showcase.screens', []))
        ->map(fn (array $screen) => ['image' => \App\Support\Photo::url($screen['image'] ?? null)] + $screen)
        ->filter(fn (array $screen) => $screen['image'] || ! app()->isProduction())
        ->values();
@endphp

@if ($screens->isNotEmpty())
    <section class="flood py-20 md:py-28" aria-labelledby="showcase-heading" x-data="showcase({{ $screens->count() }})" data-enter>
        <x-public.container class="showcase">
            <h2 id="showcase-heading" class="t-section showcase-head">{{ config('academy.showcase.title') }}</h2>

            <fieldset class="showcase-tabs">
                <legend class="sr-only">Choose a screen</legend>
                @foreach ($screens as $screen)
                    <label class="showcase-tab">
                        <input type="radio" name="showcase" value="{{ $loop->index }}" x-model.number="at" @checked($loop->first)>
                        <span>{{ $screen['label'] }}</span>
                    </label>
                @endforeach
            </fieldset>

            <div class="showcase-phone"><x-public.phone :screens="$screens" /></div>

            <div class="showcase-text" aria-live="polite">
                @foreach ($screens as $screen)
                    <div class="{{ $loop->first ? 'is-on' : '' }}" x-bind:class="{ 'is-on': at === {{ $loop->index }} }">
                        <p class="t-lead">{{ $screen['text'] }}</p>
                        @if (! empty($screen['route']))
                            <a href="{{ route($screen['route']) }}" class="link mt-4 inline-block">{{ $screen['action'] }}</a>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($note = config('academy.showcase.note'))
                <p class="showcase-note text-[0.9375rem]">{{ $note }}</p>
            @endif
        </x-public.container>
    </section>
@endif

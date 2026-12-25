@php
    use App\Support\VideoSource;

    // Real, approved videos only (config/academy.php, video_testimonials).
    // Outside production, gaps are shown as labelled placeholders. Visitors never see them.
    $preview = ! app()->isProduction();

    $clips = collect(config('academy.video_testimonials', []))
        ->map(fn (array $clip) => [
            'name' => $clip['name'] ?? '',
            'detail' => $clip['detail'] ?? null,
            'quote' => $clip['quote'] ?? null,
            'rank' => $clip['rank'] ?? null,
            'embed' => VideoSource::embed($clip['video'] ?? null),
            'video' => VideoSource::file($clip['video'] ?? null),
            'poster' => VideoSource::locate($clip['poster'] ?? null),
            'notice' => 'Video not found. Use the full link to the post.',
        ])
        ->filter(fn (array $clip) => $preview || $clip['video'] || $clip['embed']);

    if ($clips->isEmpty() && $preview) {
        $clips = collect(range(1, 6))->map(fn (int $n) => [
            'name' => "Student name {$n}",
            'detail' => 'Belt, time training',
            'quote' => 'Placeholder. One short sentence from the video goes here.',
            'notice' => 'Video placeholder',
        ]);
    }
@endphp

@if ($clips->isNotEmpty())
    <section class="bg-white py-20 md:py-28" aria-labelledby="videos-heading" x-data="rail" data-enter>
        <x-public.container>
            <div class="flex flex-wrap items-end justify-between gap-6">
                <h2 id="videos-heading" class="t-section max-w-[24ch]">Hear from your future training partners</h2>
                <div class="flex gap-3" x-show="overflows" x-cloak>
                    <button type="button" class="rail-arrow" x-on:click="step(-1)" x-bind:disabled="atStart" aria-label="Previous videos">
                        <svg class="h-5 w-5 rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </button>
                    <button type="button" class="rail-arrow" x-on:click="step(1)" x-bind:disabled="atEnd" aria-label="More videos">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </button>
                </div>
            </div>
        </x-public.container>
        <div class="rail mt-10 md:mt-12" x-ref="rail" tabindex="0" role="region" aria-labelledby="videos-heading">
            <ul>
                @foreach ($clips as $clip)
                    <li style="--i: {{ min($loop->index, 5) }}">
                        <x-public.video-card
                            :name="$clip['name']"
                            :detail="$clip['detail']"
                            :quote="$clip['quote']"
                            :rank="$clip['rank'] ?? null"
                            :video="$clip['video'] ?? null"
                            :embed="$clip['embed'] ?? null"
                            :poster="$clip['poster'] ?? null"
                            :notice="$clip['notice']"
                        />
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

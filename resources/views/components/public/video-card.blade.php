@props(['name', 'detail' => null, 'quote' => null, 'rank' => null, 'video' => null, 'poster' => null, 'embed' => null, 'notice' => null])

{{-- One video review. Nothing plays, or downloads, until the visitor presses play --}}
<article class="clip" @if ($video || $embed) x-data="clip" x-on:clip-play.window="if ($event.detail !== $root) stop()" @endif>
    <div class="clip-screen flood">
        @if ($video)
            <video x-ref="video" src="{{ $video }}" preload="none" playsinline controls aria-label="Video review by {{ $name }}"
                x-on:ended="stop()" class="absolute inset-0 h-full w-full bg-ink object-contain"></video>
        @elseif ($embed)
            <template x-if="playing">
                <iframe src="{{ $embed }}" title="Video review by {{ $name }}"
                    allow="autoplay; encrypted-media; fullscreen" class="absolute inset-0 h-full w-full bg-ink"></iframe>
            </template>
        @endif

        @if ($video || $embed)
            <button type="button" class="clip-cover flood" x-show="!playing" x-on:click="play()" aria-label="Play video review by {{ $name }}">
                @if ($poster)
                    <img src="{{ $poster }}" alt="" loading="lazy" decoding="async" draggable="false" class="photo">
                @endif
                <span class="btn btn-sm">
                    <svg class="mr-2 h-3.5 w-3.5" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true"><path d="M0 0v14l12-7z"/></svg>
                    Play
                </span>
            </button>
            <p class="clip-error" role="status" x-text="failed ? 'This video could not be played.' : ''"></p>
        @else
            @if ($poster)
                <img src="{{ $poster }}" alt="" loading="lazy" decoding="async" draggable="false" class="photo">
            @endif
            <p class="absolute inset-x-0 bottom-0 flex items-center p-5 font-semibold">
                <svg class="mr-2 h-3.5 w-3.5" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true"><path d="M0 0v14l12-7z"/></svg>
                {{ $notice }}
            </p>
        @endif
    </div>
    <span class="rank-strip" style="{{ $rank ? \App\Support\Belt::style($rank) : '--c: var(--accent); --b: var(--color-ink)' }}" aria-hidden="true"></span>
    <div class="pt-5">
        <h3 class="t-card">{{ $name }}</h3>
        @if ($detail)<p class="mt-1 font-semibold text-accent">{{ $detail }}</p>@endif
        @if ($quote)<p class="mt-2 line-clamp-3 text-soft">{{ $quote }}</p>@endif
    </div>
</article>

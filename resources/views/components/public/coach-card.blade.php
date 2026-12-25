@props(['instructor'])

@php
    $name = $instructor->user->name ?? 'Coach';
    $photo = \App\Support\Photo::url($instructor->photo_path);
@endphp

<article class="lean-wrap" data-lean>
    <div class="lean">
        <div class="aspect-[4/5] overflow-hidden rounded-t-md bg-ink">
            @if ($photo)
                <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy" decoding="async" class="photo">
            @endif
        </div>
        <span class="rank-strip lift" style="{{ \App\Support\Belt::style($instructor->belt_rank) }}" aria-hidden="true"></span>
        <div class="pt-5">
            <h3 class="t-card">{{ $name }}</h3>
            <p class="mt-1 font-semibold text-accent">
                {{ $instructor->belt_rank }}@if ($instructor->years_experience), {{ $instructor->years_experience }} years on the mat @endif
            </p>
            @if ($instructor->specialization)<p>Teaches {{ lcfirst($instructor->specialization) }}</p>@endif
            @if ($instructor->biography)<p class="mt-3 line-clamp-4 text-soft">{{ $instructor->biography }}</p>@endif
        </div>
    </div>
</article>

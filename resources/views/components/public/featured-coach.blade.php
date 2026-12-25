{{-- Drag the belt to bring a black and white portrait into colour. Details live in config/academy.php. --}}
@php
    $coach = config('academy.featured_coach');
    $studio = \App\Support\Photo::url($coach['studio'] ?? null);
    $calm = \App\Support\Photo::url($coach['calm'] ?? null);
    $shaka = \App\Support\Photo::url($coach['shaka'] ?? null);
    $standing = \App\Support\Photo::url($coach['standing'] ?? null);
    $name = $coach['name'] ?? null;
    $rank = $coach['rank'] ?? null;
@endphp

@if ($studio && $shaka)
    <article {{ $attributes->class('grid items-center gap-12 lg:grid-cols-2 lg:gap-16') }} style="{{ \App\Support\Belt::style($rank) }}">
        <div class="wipe" x-data="{ at: 64 }" :style="{ '--at': at + '%' }">
            <img src="{{ $studio }}" alt="Black and white studio portrait of {{ $name ?? 'our coach' }}, sitting cross-legged and throwing two shakas" width="1200" height="1500" loading="lazy" decoding="async" class="photo">
            <img src="{{ $shaka }}" alt="The same pose in colour, on the mats at the academy" width="1200" height="1500" loading="lazy" decoding="async" class="photo wipe-top">
            <span class="wipe-belt" aria-hidden="true"></span>
            <input type="range" min="0" max="100" x-model.number="at" class="wipe-input"
                   aria-label="Drag the belt between the black and white and the colour photo"
                   :aria-valuetext="at > 50 ? 'Mostly colour' : 'Mostly black and white'">
        </div>

        <div>
            <h3 class="t-section">Black and white, until you bring the belt.</h3>
            <p class="t-lead mt-6">Drag it across the portrait to bring your coach into colour.</p>

            <div class="mt-10 flex items-end gap-6">
                @if ($standing)
                    <div class="lean-wrap w-3/5 max-w-xs shrink-0" data-lean>
                        <div class="lean">
                            <img src="{{ $standing }}" alt="{{ $name ?? 'Our coach' }} standing in a white gi with a blue belt over the shoulders" width="900" height="1500" loading="lazy" decoding="async" class="photo aspect-[3/5] rounded-t-md">
                            <span class="rank-strip lift" aria-hidden="true"></span>
                        </div>
                    </div>
                @endif
                <div class="min-w-0 flex-1 pb-2">
                    @if ($calm)
                        <img src="{{ $calm }}" alt="{{ $name ?? 'Our coach' }} sitting on the mat, calm and focused" width="1200" height="1500" loading="lazy" decoding="async" class="photo mb-5 aspect-[4/5] rounded-md">
                    @endif
                    @if ($name)<p class="t-card">{{ $name }}</p>@endif
                    @if ($rank)<p class="mt-1 font-semibold text-accent">{{ $rank }}</p>@endif
                    <a href="{{ route('schedule.index') }}" class="link mt-4 inline-block">See the schedule</a>
                </div>
            </div>
        </div>
    </article>
@endif

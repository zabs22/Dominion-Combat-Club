@props(['screens'])

{{-- iPhone frame. Screens sit side by side and slide; expects showcase() from site.js around it --}}
<div class="phone" x-on:pointerdown="grab($event)" x-on:pointerup="swipe($event)" x-on:pointercancel="from = null">
    <div class="phone-screen">
        <ul class="phone-strip" x-bind:style="{ '--at': at }">
            @foreach ($screens as $screen)
                <li x-bind:aria-hidden="at !== {{ $loop->index }}" @if (! $loop->first) aria-hidden="true" @endif>
                    @if ($screen['image'])
                        <img src="{{ $screen['image'] }}" alt="{{ $screen['alt'] ?? $screen['label'] }}" width="393" height="852" loading="lazy" decoding="async" draggable="false">
                    @else
                        <p class="grid h-full place-items-center bg-gi p-6 text-center font-semibold text-ink">App screenshot<br>1179 × 2556</p>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</div>

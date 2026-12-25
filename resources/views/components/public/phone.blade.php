@props(['image' => null, 'alt' => ''])

{{-- iPhone frame around one screenshot. As wide as its column, up to 19rem --}}
<div class="phone-fit">
    <div class="phone">
        <div class="phone-screen">
            @if ($image)
                <img src="{{ $image }}" alt="{{ $alt }}" width="393" height="852" loading="lazy" decoding="async">
            @else
                <p class="grid h-full place-items-center bg-gi p-4 text-center font-semibold text-ink">App screenshot<br>1179 × 2556</p>
            @endif
        </div>
    </div>
</div>

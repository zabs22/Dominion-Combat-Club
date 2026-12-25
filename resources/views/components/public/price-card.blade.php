@props(['name', 'price', 'period' => null, 'note' => null, 'features' => [], 'recommended' => false, 'cta' => null, 'url' => null])

{{-- One membership plan. The button leads to the free trial unless the plan has its own url --}}
<article {{ $attributes->class(['plan', 'plan-top flood' => $recommended]) }}>
    <div class="plan-head flex flex-col">
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
            <h3 class="t-card">{{ $name }}</h3>
            @if ($recommended)<p class="font-semibold">Recommended</p>@endif
        </div>
        <p class="mt-auto pt-6"><span class="plan-price mr-1.5">{{ $price }}</span> @if ($period)<span class="font-semibold">{{ $period }}</span>@endif</p>
        @if ($note)<p class="plan-note mt-2">{{ $note }}</p>@endif
    </div>
    <ul class="plan-features">
        @foreach ($features as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
    <div class="plan-action">
        <x-public.button :href="$url ?? route('trial.create')" :variant="$recommended ? 'primary' : 'outline'" class="w-full">
            {{ $cta ?? 'Book a free trial' }}<span class="sr-only">, {{ $name }}</span>
        </x-public.button>
    </div>
    <span class="rank-strip" aria-hidden="true"></span>
</article>

@php
    // Real plans only (config/academy.php, pricing). Without them, production hides
    // the section and every other environment shows labelled placeholders.
    $plans = config('academy.pricing', []);

    if (! $plans && ! app()->isProduction()) {
        $plans = array_map(fn (int $n) => [
            'name' => "Plan name {$n}",
            'price' => 'Price',
            'period' => 'billing period',
            'note' => 'Placeholder, not a real offer',
            'features' => ['Included feature', 'Included feature', 'Included feature'],
            'recommended' => $n === 2,
        ], [1, 2, 3]);
    }
@endphp

@if ($plans)
    <section id="pricing" class="py-20 md:py-28" aria-labelledby="pricing-heading" data-enter>
        <x-public.container>
            <h2 id="pricing-heading" class="t-section max-w-[20ch]">Your first class is free. Then pick a plan.</h2>
            <div class="plans mt-12 md:mt-14" style="--plans: {{ min(count($plans), 4) }}">
                @foreach ($plans as $plan)
                    <x-public.price-card
                        :name="$plan['name']"
                        :price="$plan['price']"
                        :period="$plan['period'] ?? null"
                        :note="$plan['note'] ?? null"
                        :features="$plan['features'] ?? []"
                        :recommended="$plan['recommended'] ?? false"
                        :cta="$plan['cta'] ?? null"
                        :url="$plan['url'] ?? null"
                        style="--i: {{ $loop->index }}"
                    />
                @endforeach
            </div>
        </x-public.container>
    </section>
@endif

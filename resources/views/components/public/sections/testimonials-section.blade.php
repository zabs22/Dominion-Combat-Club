@php
    // Only real, approved reviews (config/academy.php, testimonials). Hidden while there are none.
    $testimonials = array_values(config('academy.testimonials', []));
@endphp

@if ($testimonials)
    <section class="bg-white py-20 md:py-28">
        <x-public.container>
            <h2 class="t-section">From people who train here</h2>
            <div class="mt-12 grid gap-x-12 gap-y-14 md:grid-cols-2">
                @foreach ($testimonials as $review)
                    <figure>
                        <blockquote class="text-2xl font-semibold leading-snug">&ldquo;{{ $review['quote'] ?? '' }}&rdquo;</blockquote>
                        <figcaption class="mt-4 text-soft">{{ $review['name'] ?? '' }}@if (! empty($review['detail'])), {{ $review['detail'] }}@endif</figcaption>
                    </figure>
                @endforeach
            </div>
        </x-public.container>
    </section>
@endif

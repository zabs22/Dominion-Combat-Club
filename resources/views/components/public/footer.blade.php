@php
    $links = array_filter(\App\Support\SiteNavigation::primary(), fn ($item) => $item['url']);
    $contact = \App\Support\Contact::rows();
@endphp

<footer class="bg-ink text-white">
    <x-public.container class="py-16 md:py-20">
        <div class="grid gap-12 md:grid-cols-[1.6fr_1fr_1.4fr]">
            <div>
                <p class="t-section">{{ config('academy.name') }}</p>
                <p class="mt-4 max-w-xs text-white/75">{{ config('academy.tagline') }}</p>
                <x-public.rank-picker name="rank-footer" class="mt-8" />
            </div>
            <nav aria-label="Footer">
                <ul class="space-y-2.5">
                    @foreach ($links as $link)
                        <li><a href="{{ $link['url'] }}" class="hover:underline hover:underline-offset-4">{{ $link['label'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('trial.create') }}" class="hover:underline hover:underline-offset-4">Book a free trial</a></li>
                </ul>
            </nav>
            <x-public.contact-info :rows="$contact" />
        </div>
        <p class="mt-16 text-[0.9375rem] text-white/65">&copy; {{ now()->year }} {{ config('academy.name') }}</p>
    </x-public.container>
</footer>

@props(['coaches'])

@if ($coaches->isNotEmpty())
    <section class="py-20 md:py-28">
        <x-public.container>
            <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
                <h2 class="t-section">Who you will learn from</h2>
                <a href="{{ route('coaches.index') }}" class="link">All coaches</a>
            </div>
            <x-public.featured-coach class="mb-20" />
            <div class="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($coaches as $coach)
                    <x-public.coach-card :instructor="$coach" />
                @endforeach
            </div>
        </x-public.container>
    </section>
@endif

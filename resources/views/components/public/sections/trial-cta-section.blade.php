{{-- The photo's empty mat is the canvas for the headline --}}
<section class="relative overflow-hidden bg-[#0a4fe0] text-white" aria-labelledby="trial-cta-heading">
    <img src="{{ \App\Support\Photo::url(config('academy.images.cta')) }}" alt="" loading="lazy" class="photo absolute inset-0 object-left">
    <x-public.container class="relative flex min-h-[44rem] flex-col items-end justify-end py-16 md:min-h-[48rem] md:py-24">
        <div class="w-full md:w-[56%]">
            <h2 id="trial-cta-heading" class="t-page">There is room on the mat</h2>
            <p class="t-lead mt-6">Come for one class. Wear something comfortable, arrive ten minutes early, and we will lend you the rest.</p>
            <a href="{{ route('trial.create') }}" class="btn btn-lg mt-8 [--bar:#0c1230] [--cloth:#fff] !text-ink">Book a free trial</a>
        </div>
    </x-public.container>
</section>

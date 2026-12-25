@props(['schedule'])

<section class="bg-white py-20 md:py-28">
    <x-public.container>
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
            <div>
                <h2 class="t-section">Next on the mat</h2>
                <p class="mt-4 text-soft">Each square is one place. Coloured squares are taken. Times are Addis Ababa time.</p>
            </div>
            <a href="{{ route('schedule.index') }}" class="link">Full schedule</a>
        </div>
        @forelse ($schedule as $session)
            <x-public.schedule-card :session="$session" />
        @empty
            <p class="text-soft">No classes are scheduled yet. New ones are added every week.</p>
        @endforelse
    </x-public.container>
</section>

@php
    $faqs = [
        'Do I need martial arts experience?' => 'No. The fundamentals program is made for complete beginners.',
        'What should I wear to my first class?' => 'Comfortable sports clothes without zips or buttons. You do not need a gi for the trial.',
        'Can my child train?' => 'Yes. Kids and teens have their own classes, grouped by age and size.',
        'Are there classes for women?' => 'Yes. There is a women\'s class, and women are welcome in every other program too.',
        'How do I book the trial?' => 'Choose a class on the booking page and leave your name, email and phone number.',
        'What if a class is full?' => 'Pick another session. Free places are shown live on the schedule.',
    ];
@endphp

<section class="py-20 md:py-28" aria-labelledby="faq-heading">
    <x-public.container class="grid gap-10 lg:grid-cols-[1fr_1.5fr] lg:gap-20">
        <div>
            <h2 id="faq-heading" class="t-section">Before your first class</h2>
            <a href="{{ route('contact') }}" class="link mt-6 inline-block">Ask us something else</a>
        </div>
        <div class="faq">
            @foreach ($faqs as $question => $answer)
                <details name="faq">
                    <summary>{{ $question }}</summary>
                    <p>{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </x-public.container>
</section>

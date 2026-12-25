@props(['programs'])

@php
    $data = $programs->map(fn ($p) => [
        'name' => $p->name,
        'audience' => $p->audience,
        'min' => $p->minimum_age,
        'max' => $p->maximum_age,
        'url' => route('programs.show', $p->slug),
        'image' => \App\Support\Photo::url($p->image_path),
    ])->values();
@endphp

@if ($data->isNotEmpty())
    <section class="flood py-20 md:py-28" aria-labelledby="finder-heading" x-data="classFinder({{ Js::from($data) }})">
        <x-public.container class="grid items-center gap-12 lg:grid-cols-[1.25fr_1fr] lg:gap-20">
            <div>
                <h2 id="finder-heading" class="sr-only">Find your class</h2>
                <p class="finder">
                    I am <output for="finder-age" class="age" x-text="age">27</output> years old
                    and I want to train
                </p>
                <label for="finder-age" class="sr-only">Age</label>
                <input id="finder-age" type="range" min="4" max="70" x-model.number="age" class="slider mt-5 max-w-xl">

                <fieldset class="mt-6 flex flex-wrap gap-3">
                    <legend class="sr-only">How do you want to train?</legend>
                    @foreach (['gi' => 'in a gi', 'nogi' => 'without a gi', 'women' => 'with women only'] as $value => $label)
                        <label class="choice">
                            <input type="radio" name="finder-style" value="{{ $value }}" x-model="style" @checked($value === 'gi')>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </fieldset>
            </div>

            <div aria-live="polite">
                <div class="aspect-[4/3] overflow-hidden rounded-md bg-ink">
                    <template x-if="match?.image"><img :src="match.image" alt="" class="photo"></template>
                </div>
                <p class="t-card mt-5" x-text="match ? match.name : 'Talk to us first'"></p>
                <p class="mt-2 max-w-md" x-text="reason"></p>
                <a class="link mt-4 inline-block" :href="match ? match.url : @js(route('contact'))"
                   x-text="match ? 'See this program' : 'Contact us'">See this program</a>
            </div>
        </x-public.container>
    </section>
@endif

@php $contact = \App\Support\Contact::rows(); @endphp

<div class="relative min-h-[26rem] overflow-hidden rounded-md bg-ink text-white">
    <img src="{{ \App\Support\Photo::url(config('academy.images.academy')) }}" alt="" loading="lazy" class="photo absolute inset-0">
    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/20 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 p-7">
        <p class="t-card">{{ $contact['address']['value'] }}</p>
        <a class="link mt-2 inline-block" target="_blank" rel="noopener noreferrer"
           href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact['address']['value']) }}">Open in Google Maps<span class="sr-only"> (new tab)</span></a>
    </div>
</div>

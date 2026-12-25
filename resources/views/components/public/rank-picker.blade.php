@props(['name' => 'rank', 'large' => false])

{{-- Choosing a belt recolours the site and re-dyes the 3D belt --}}
<fieldset x-data {{ $attributes->merge(['class' => 'ranks '.($large ? 'ranks-lg gap-3 sm:gap-5' : 'gap-2')]) }}>
    <legend class="sr-only">Choose a belt colour for the site</legend>
    @foreach (array_keys(\App\Support\Belt::RANKS) as $rank)
        <label class="relative" title="{{ ucfirst($rank) }} belt">
            <input type="radio" name="{{ $name }}" value="{{ $rank }}"
                   :checked="$store.rank.value === '{{ $rank }}'" @change="$store.rank.set('{{ $rank }}')">
            <span class="swatch" style="{{ \App\Support\Belt::style($rank) }}"></span>
            <span class="{{ $large ? 'rank-name' : 'sr-only' }}">{{ ucfirst($rank) }}</span>
        </label>
    @endforeach
</fieldset>

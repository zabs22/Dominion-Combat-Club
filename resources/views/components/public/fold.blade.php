@props(['programs'])

{{-- Programs as a folding screen: panels are hinged, and open flat on hover or focus --}}
<div class="fold">
    @foreach ($programs as $program)
        <article class="fold-panel">
            @if ($photo = \App\Support\Photo::url($program->image_path))
                <img src="{{ $photo }}" alt="" loading="lazy" decoding="async">
            @endif
            <div class="fold-text">
                <h3 class="t-card">
                    <a href="{{ route('programs.show', $program->slug) }}" class="outline-none">{{ $program->name }}</a>
                </h3>
                <p class="mt-1.5">{{ $program->ageLabel() }}</p>
                <div class="fold-more">
                    <div><p class="line-clamp-4 max-w-md pt-3 text-white/85">{{ $program->description }}</p></div>
                </div>
            </div>
        </article>
    @endforeach
</div>

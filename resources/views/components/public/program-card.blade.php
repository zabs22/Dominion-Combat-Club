@props(['program', 'index' => null])

@php
    $image = $program->image_path && file_exists(public_path('storage/' . $program->image_path))
        ? asset('storage/' . $program->image_path)
        : null;

    $initials = collect(preg_split('/[\s\-&]+/', (string) $program->name))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $glows = ['85% 10%', '15% 15%', '90% 60%', '20% 80%'];
    $glow = $glows[(($index ?? 1) - 1) % count($glows)];

    if ($program->minimum_age && $program->maximum_age) {
        $ages = "Ages {$program->minimum_age}–{$program->maximum_age}";
    } elseif ($program->minimum_age) {
        $ages = "Ages {$program->minimum_age}+";
    } elseif ($program->maximum_age) {
        $ages = "Up to age {$program->maximum_age}";
    } else {
        $ages = null;
    }
@endphp

<article class="group relative flex aspect-[3/4] min-h-[420px] flex-col justify-between overflow-hidden rounded-[3px] border border-border bg-surface transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-1.5 hover:border-white/25 hover:shadow-[0_40px_80px_-30px_rgba(0,0,0,0.95)] focus-within:border-white/25">
    <x-public.media :src="$image" :alt="$program->name . ' class'" :mark="$initials" :glow="$glow" />

    {{-- Legibility gradient --}}
    <div class="absolute inset-0 bg-gradient-to-t from-background via-background/70 to-background/5 transition-opacity duration-700 group-hover:opacity-95" aria-hidden="true"></div>

    {{-- Top row --}}
    <div class="z-10 flex items-start justify-between p-6">
        @if ($index)
            <span class="font-display text-2xl leading-none text-foreground/60 transition-colors duration-500 group-hover:text-foreground">
                {{ str_pad($index, 2, '0', STR_PAD_LEFT) }}
            </span>
        @else
            <span></span>
        @endif
        <span class="border border-white/20 bg-black/40 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-foreground backdrop-blur-sm">
            {{ ucfirst($program->audience ?? 'all') }}
        </span>
    </div>

    {{-- Bottom content --}}
    <div class="z-10 p-6 pt-0">
        @if ($ages)
            <p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.2em] text-foreground-muted">{{ $ages }}</p>
        @endif

        <h3 class="font-display text-[2.25rem] leading-[0.95] tracking-wide text-foreground">{{ $program->name }}</h3>

        <span class="mt-4 block h-0.5 w-10 bg-accent transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:w-24" aria-hidden="true"></span>

        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-foreground-muted transition-colors duration-500 group-hover:text-foreground/85">
            {{ $program->description ?? 'Program details coming soon.' }}
        </p>

        {{-- Stretched link makes the whole card clickable --}}
        <a href="{{ route('programs.show', $program->slug) }}"
           class="link-accent mt-6 ring-d after:absolute after:inset-0 after:content-['']">
            Explore program
            <svg class="h-4 w-4 transition-transform duration-500 group-hover:translate-x-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            <span class="sr-only">: {{ $program->name }}</span>
        </a>
    </div>
</article>

@props(['instructor'])

@php
    $name = $instructor->user->name ?? 'Instructor Name';
    $rank = $instructor->belt_rank ?? 'Black Belt';
    $photo = $instructor->photo_path && file_exists(public_path('storage/' . $instructor->photo_path))
        ? asset('storage/' . $instructor->photo_path)
        : null;

    $initials = collect(explode(' ', $name))->filter()->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');

    // Belt colour + rank-bar colour (black belts carry a red bar)
    $rankLower = strtolower($rank);
    [$beltClass, $barClass] = match (true) {
        str_contains($rankLower, 'white') => ['bg-belt-white', 'bg-belt-black'],
        str_contains($rankLower, 'blue') => ['bg-belt-blue', 'bg-belt-black'],
        str_contains($rankLower, 'purple') => ['bg-belt-purple', 'bg-belt-black'],
        str_contains($rankLower, 'brown') => ['bg-belt-brown', 'bg-belt-black'],
        default => ['bg-belt-black', 'bg-accent'],
    };
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-[3px] border border-border bg-surface transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-1.5 hover:border-white/25 hover:shadow-[0_40px_80px_-30px_rgba(0,0,0,0.95)]">
    <div class="relative aspect-[4/5] overflow-hidden">
        <x-public.media :src="$photo" :alt="'Portrait of ' . $name . ', ' . $rank" :mark="$initials"
                        class="{{ $photo ? 'grayscale-[35%] group-hover:grayscale-0' : '' }}" position="center 25%" />
        <div class="absolute inset-0 bg-gradient-to-t from-surface via-transparent to-transparent" aria-hidden="true"></div>

        {{-- Belt with rank bar --}}
        <div class="absolute inset-x-0 bottom-0 flex h-2" aria-hidden="true">
            <span class="flex-1 {{ $beltClass }} {{ $beltClass === 'bg-belt-black' ? 'border-t border-white/15' : '' }}"></span>
            <span class="w-1/4 {{ $barClass }}"></span>
            <span class="w-3 {{ $beltClass }}"></span>
        </div>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-accent-hover">{{ $rank }}</p>
        <h3 class="mt-2 font-display text-[2rem] leading-none tracking-wide text-foreground">{{ $name }}</h3>
        <p class="mt-1 text-xs font-medium uppercase tracking-[0.14em] text-foreground-muted">
            {{ $instructor->specialization ?? 'Instructor' }}
        </p>
        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-foreground-muted">
            {{ $instructor->biography ?? 'Instructor bio coming soon.' }}
        </p>
    </div>
</article>

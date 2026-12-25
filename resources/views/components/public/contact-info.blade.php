@props(['rows' => []])

@php
    $icons = [
        'address' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'phone' => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/>',
        'email' => '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 7 9 6 9-6"/>',
        'hours' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ];
@endphp

<dl {{ $attributes->merge(['class' => 'border-t border-border']) }} data-stagger="80">
    @foreach ($rows as $row)
        <div class="reveal-up group grid grid-cols-[2.75rem_1fr] items-start gap-4 border-b border-border py-5">
            <span class="flex h-11 w-11 items-center justify-center border border-border text-accent-hover transition-colors duration-500 group-hover:border-accent group-hover:bg-accent group-hover:text-white" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $icons[$row['icon']] ?? '' !!}</svg>
            </span>
            <div>
                <dt class="text-[11px] font-semibold uppercase tracking-[0.2em] text-foreground-muted">{{ $row['label'] }}</dt>
                <dd class="mt-1.5 text-base text-foreground">
                    {{ $row['value'] }}
                    @if (! empty($row['placeholder']))
                        <span class="ml-1 text-[10px] uppercase tracking-wider text-foreground-muted/70">(placeholder)</span>
                    @endif
                </dd>
            </div>
        </div>
    @endforeach
</dl>

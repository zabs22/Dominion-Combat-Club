@props(['rows' => \App\Support\Contact::rows()])

<dl {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @foreach ($rows as $key => $row)
        <div>
            <dt class="text-[0.9375rem] opacity-70">{{ $row['label'] }}</dt>
            <dd class="font-semibold">
                @if (! $row['sample'] && in_array($key, ['phone', 'email'], true))
                    <a class="hover:underline" href="{{ $key === 'phone' ? 'tel:'.preg_replace('/[^+\d]/', '', $row['value']) : 'mailto:'.$row['value'] }}">{{ $row['value'] }}</a>
                @else
                    {{ $row['value'] }}
                @endif
                @if ($row['sample'])<span class="font-normal opacity-65">(sample)</span>@endif
            </dd>
        </div>
    @endforeach
</dl>

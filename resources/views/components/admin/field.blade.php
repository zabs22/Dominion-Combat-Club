@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'empty' => null, 'hint' => null, 'wide' => false, 'bag' => 'default'])

{{-- One labelled control: input, textarea, checkbox, or a select when options are given --}}
@php
    $invalid = $errors->getBag($bag)->has($name);
    $current = old($name, $value);
    $described = trim(($hint ? "{$name}-hint " : '').($invalid ? "{$name}-error" : ''));
    $control = $attributes->merge(array_filter([
        'id' => $name, 'name' => $name, 'aria-describedby' => $described, 'aria-invalid' => $invalid ? 'true' : null,
    ]));
@endphp

<div @class(['sm:col-span-2' => $wide])>
    @if ($type === 'checkbox')
        <input type="hidden" name="{{ $name }}" value="0">
        <label class="flex min-h-11 items-center gap-3 font-semibold">
            <input type="checkbox" value="1" @checked($current) {{ $control->class('size-5 shrink-0 accent-[var(--accent)]') }}>
            {{ $label }}
        </label>
    @else
        <label for="{{ $name }}" class="field-label">{{ $label }}</label>
        @if ($options !== null)
            <select {{ $control->class(['field', 'is-invalid' => $invalid]) }}>
                @if ($empty !== null)<option value="">{{ $empty }}</option>@endif
                @foreach ($options as $key => $text)
                    <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
                @endforeach
            </select>
        @elseif ($type === 'textarea')
            <textarea rows="4" {{ $control->class(['field', 'is-invalid' => $invalid]) }}>{{ $current }}</textarea>
        @else
            <input type="{{ $type }}" @unless (in_array($type, ['password', 'file'])) value="{{ $current }}" @endunless {{ $control->class(['field', 'is-invalid' => $invalid]) }}>
        @endif
    @endif
    @if ($hint)<p id="{{ $name }}-hint" class="mt-1.5 text-[0.9375rem] text-soft">{{ $hint }}</p>@endif
    @error($name, $bag)<p id="{{ $name }}-error" class="field-error">{{ $message }}</p>@enderror
</div>

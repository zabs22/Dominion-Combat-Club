@props(['name', 'label', 'type' => 'text', 'autocomplete' => null, 'hint' => null])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required
           @if ($type !== 'password') value="{{ old($name) }}" @endif
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
           {{ $attributes->class(['field', 'is-invalid' => $errors->has($name)]) }}>
    @if ($hint)<p class="mt-1.5 text-[0.9375rem] text-soft">{{ $hint }}</p>@endif
    @error($name)<p id="{{ $name }}-error" class="field-error">{{ $message }}</p>@enderror
</div>

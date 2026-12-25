{{-- The result of the last form: what was saved, or what to correct --}}
@if (session('success'))
    <p class="notice mb-10" role="status">{{ session('success') }}</p>
@elseif ($errors->any() || $errors->payment->any())
    <p class="notice notice-error mb-10" role="alert">{{ $errors->first() ?: $errors->payment->first() }}</p>
@endif

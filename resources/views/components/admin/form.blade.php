@props(['action', 'back' => null, 'update' => false, 'submit' => 'Save'])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="max-w-3xl">
    @csrf
    @if ($update) @method('PUT') @endif
    <div class="grid gap-x-6 gap-y-7 sm:grid-cols-2">{{ $slot }}</div>
    <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">
        <x-public.button type="submit" size="lg">{{ $submit }}</x-public.button>
        @if ($back)<a href="{{ $back }}" class="link">Back without saving</a>@endif
    </div>
</form>

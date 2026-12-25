@props(['action', 'back', 'update' => false, 'submit' => 'Save'])

<div class="px-5 py-8 md:px-8 md:py-10">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="panel mx-auto max-w-3xl p-6 md:p-8">
        @csrf
        @if ($update) @method('PUT') @endif
        <div class="grid gap-6 sm:grid-cols-2">{{ $slot }}</div>
        <div class="mt-8 flex flex-wrap items-center gap-6">
            <x-public.button type="submit">{{ $submit }}</x-public.button>
            <a href="{{ $back }}" class="link-u text-sm text-foreground-muted hover:text-foreground ring-d">Back without saving</a>
        </div>
    </form>
</div>

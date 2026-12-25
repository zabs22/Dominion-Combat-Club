@props(['items', 'empty', 'add' => null, 'addLabel' => null])

{{-- A list of rows, with an optional button to add one --}}
@if ($add)
    <x-public.button class="mb-10" :href="$add">{{ $addLabel }}</x-public.button>
@endif
@if ($items->isEmpty())
    <p class="t-lead border-t-2 border-line pt-8">{{ $empty }}</p>
@else
    <ul>{{ $slot }}</ul>
@endif
@if ($items instanceof \Illuminate\Contracts\Pagination\Paginator)
    <x-public.pages :items="$items" />
@endif

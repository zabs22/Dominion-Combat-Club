@props(['size' => null])

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <x-public.button type="submit" :size="$size">Log out</x-public.button>
</form>

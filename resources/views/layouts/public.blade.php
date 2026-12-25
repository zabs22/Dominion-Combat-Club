<!DOCTYPE html>
<html lang="en" data-rank="white">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ isset($title) ? $title.' | '.config('academy.name') : config('academy.name') }}</title>
        <meta name="description" content="{{ config('academy.tagline') }}">
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect y='9' width='32' height='14' fill='%231d43d8'/%3E%3Crect x='20' y='9' width='6' height='14' fill='%230c1230'/%3E%3C/svg%3E">

        {{-- Restore the visitor's belt before first paint --}}
        <script>
            try {
                const rank = localStorage.getItem('rank');
                if (@json(array_keys(\App\Support\Belt::RANKS)).includes(rank)) document.documentElement.dataset.rank = rank;
            } catch {}
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,100..900&family=Instrument+Sans:wght@400..700&display=swap">

        @vite(['resources/css/site.css', 'resources/js/site.js'])
    </head>
    <body class="font-sans antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-ink focus:px-4 focus:py-3 focus:text-white">
            Skip to content
        </a>

        <x-public.navbar />

        <main id="main">
            @yield('content')
        </main>

        <x-public.footer />
    </body>
</html>

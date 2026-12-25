<!DOCTYPE html>
<html lang="en" class="bg-background">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="dark">
        <meta name="theme-color" content="#101010">
        <title>{{ $title ?? config('app.name') }}</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}">

        {{-- Opt into scroll-reveal styles only when JS runs, so content is never hidden without it --}}
        <script>document.documentElement.classList.add('js');</script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="bg-background text-foreground font-sans antialiased">
        <a href="#main"
           class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-accent focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
            Skip to content
        </a>
        @yield('body')
        @stack('scripts')
    </body>
</html>

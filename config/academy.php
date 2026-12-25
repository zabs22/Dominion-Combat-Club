<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Academy identity
    |--------------------------------------------------------------------------
    | Shown in the header wordmark, footer and copyright line.
    */
    'name' => env('ACADEMY_NAME', 'Dominion Combat Club'),

    'tagline' => 'Brazilian Jiu-Jitsu in Addis Ababa, Ethiopia.',

    /*
    |--------------------------------------------------------------------------
    | Contact details
    |--------------------------------------------------------------------------
    | Empty values render as "Not configured" in the footer.
    */
    'contact' => [
        'city' => env('ACADEMY_CITY', 'Addis Ababa, Ethiopia'),
        'address' => env('ACADEMY_ADDRESS'),
        'phone' => env('ACADEMY_PHONE'),
        'email' => env('ACADEMY_EMAIL'),
        'social' => env('ACADEMY_SOCIAL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer programs list
    |--------------------------------------------------------------------------
    */
    'programs' => [
        'Fundamentals Gi',
        'No-Gi Brazilian Jiu-Jitsu',
        'Kids & Teens',
        "Women's Brazilian Jiu-Jitsu",
    ],

    /*
    |--------------------------------------------------------------------------
    | Site photography
    |--------------------------------------------------------------------------
    | Paths are relative to /public. A local file is used when it exists;
    | otherwise an art-directed typographic background is shown. Drop
    | high-resolution BJJ photographs into public/images/ with these names
    | to activate them (hero: landscape, ~2400px wide; academy: portrait 4:5).
    | Note: the Unsplash URL previously hard-coded in the hero returned 404.
    */
    'images' => [
        'hero' => 'images/demo/mat.jpg',
        'academy' => 'images/demo/academy.jpg',
        'cta' => 'images/demo/mat.jpg',
        'page' => 'images/page-header.jpg',
        'fallback' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Featured coach
    |--------------------------------------------------------------------------
    | Shown above the coach cards. 'studio' and 'shaka' must be framed alike,
    | because visitors wipe between them. The name is hidden while null.
    */
    'featured_coach' => [
        'name' => null,
        'rank' => 'Blue belt',
        'studio' => 'images/coaches/featured-studio.jpg',
        'calm' => 'images/coaches/featured-calm.jpg',
        'shaka' => 'images/coaches/featured-shaka.jpg',
        'standing' => 'images/coaches/featured-standing.jpg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Testimonials
    |--------------------------------------------------------------------------
    | Only add real, approved student reviews here. Each entry:
    | ['quote' => '...', 'name' => '...', 'detail' => 'Blue belt · 2 years']
    | When empty, the homepage shows an invitation instead of fake reviews.
    */
    'testimonials' => [],

    /*
    |--------------------------------------------------------------------------
    | Primary navigation
    |--------------------------------------------------------------------------
    | 'route' is a named route. Entries whose route is not registered are
    | rendered muted and not clickable. 'match' optionally widens the active
    | state to a route name pattern.
    */
    'navigation' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Programs', 'route' => 'programs.index', 'match' => 'programs.*'],
        ['label' => 'Schedule', 'route' => 'schedule.index'],
        ['label' => 'Coaches', 'route' => 'coaches.index', 'match' => 'coaches.*'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],
];

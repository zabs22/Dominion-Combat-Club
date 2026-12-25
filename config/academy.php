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
    | Video testimonials
    |--------------------------------------------------------------------------
    | Only add real, approved student videos here. Portrait 9:16 works best.
    | [
    |     'name' => '...',
    |     'video' => 'https://www.instagram.com/reel/...',
    |     'poster' => 'images/videos/file.jpg', // thumbnail in /public, or a URL
    |     'detail' => 'Blue belt, 2 years',  // optional
    |     'rank' => 'blue',                  // optional, colours the strip
    |     'quote' => '...',                  // optional
    | ]
    | 'video' takes the full link to a public Instagram, TikTok or YouTube
    | post, or an .mp4 (URL, or path in /public). Copy the link from the
    | browser: short links such as vm.tiktok.com do not work. Always add a
    | poster, because the sites do not supply a thumbnail.
    | When empty, production hides the section and every other environment
    | shows labelled placeholders.
    */
    'video_testimonials' => [],

    /*
    |--------------------------------------------------------------------------
    | Pricing
    |--------------------------------------------------------------------------
    | Only add real plans here. Up to four fit in one row. Each entry:
    | [
    |     'name' => '...',
    |     'price' => '...',               // as shown, with the currency
    |     'period' => 'per month',
    |     'note' => '...',                // optional, e.g. the billed total
    |     'features' => ['...', '...'],
    |     'recommended' => true,          // optional, on one plan
    |     'cta' => '...', 'url' => '...', // optional, default: free trial
    | ]
    | When empty, production hides the section and every other environment
    | shows labelled placeholders.
    */
    'pricing' => [],

    /*
    |--------------------------------------------------------------------------
    | Phone showcase
    |--------------------------------------------------------------------------
    | Real screenshots only, in iPhone proportions (393 x 852, for example
    | 1179 x 2556 pixels). 'route' and 'action' add an optional link. Only show
    | features that visitors can use today. A missing image shows a placeholder,
    | and in production that screen is left out.
    */
    'showcase' => [
        'title' => 'From curious to booked, on your phone',
        'note' => 'Screens show sample classes.', // null to hide
        'screens' => [
            [
                'label' => 'Find your class',
                'text' => 'Set your age and how you want to train. The class finder suggests the program that fits.',
                'image' => 'images/app/finder.webp',
                'alt' => 'Class finder on a phone, with an age slider and a suggested program',
                'route' => 'programs.index', 'action' => 'See the programs',
            ],
            [
                'label' => 'Check for space',
                'text' => 'Each square on the schedule is one place in the class. Coloured squares are taken.',
                'image' => 'images/app/schedule.webp',
                'alt' => 'Class schedule on a phone, with squares showing taken and free places',
                'route' => 'schedule.index', 'action' => 'See the schedule',
            ],
            [
                'label' => 'Book a free trial',
                'text' => 'Pick a class and leave your name, email and phone number.',
                'image' => 'images/app/booking.webp',
                'alt' => 'Trial booking form on a phone, with one class selected',
                'route' => 'trial.create', 'action' => 'Choose your class',
            ],
            [
                'label' => 'Get your pass',
                'text' => 'Your trial pass shows the class, the time and your booking reference.',
                'image' => 'images/app/pass.webp',
                'alt' => 'Free trial pass on a phone, with class, time and reference',
            ],
        ],
    ],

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

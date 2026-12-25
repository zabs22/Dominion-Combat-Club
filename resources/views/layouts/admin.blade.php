@extends('layouts.portal')

@php
    $portalLabel = 'Admin';
    $portalRole = 'Admin';
    $portalHome = 'admin.dashboard';
    $portalNav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard',
            'icon' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>'],
        ['label' => 'Schedule', 'route' => 'admin.sessions.index', 'match' => 'admin.sessions.*',
            'icon' => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
        ['label' => 'Classes', 'route' => 'admin.classes.index', 'match' => 'admin.classes.*',
            'icon' => '<path d="M4 6h16M4 12h16M4 18h10"/>'],
        ['label' => 'Programs', 'route' => 'admin.programs.index', 'match' => 'admin.programs.*',
            'icon' => '<path d="M12 3 3 8l9 5 9-5-9-5Z"/><path d="m3 13 9 5 9-5"/>'],
        ['label' => 'Coaches', 'route' => 'admin.instructors.index', 'match' => 'admin.instructors.*',
            'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.5-6 8-6s7 2 8 6"/>'],
        ['label' => 'Clients', 'route' => 'admin.students.index', 'match' => 'admin.students.*',
            'icon' => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c.8-3.5 3.6-5 7-5s6.2 1.5 7 5M16 5a3.5 3.5 0 0 1 0 6.5M18 15.5c2 .7 3.3 2.2 4 4.5"/>'],
    ];
@endphp

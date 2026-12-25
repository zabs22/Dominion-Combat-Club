@extends('layouts.portal')

@php
    $portalLabel = 'Student Portal';
    $portalRole = 'Student';
    $portalHome = 'student.dashboard';
    $portalNav = [
        ['label' => 'Dashboard', 'route' => 'student.dashboard', 'match' => 'student.dashboard',
            'icon' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>'],
        ['label' => 'My Reservations', 'route' => 'student.reservations.index', 'match' => 'student.reservations.*',
            'icon' => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
        ['label' => 'Attendance', 'route' => 'student.attendance', 'match' => 'student.attendance*',
            'icon' => '<path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9"/>'],
        ['label' => 'My Profile', 'route' => 'student.profile.edit', 'match' => 'student.profile.*',
            'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.5-6 8-6s7 2 8 6"/>'],
    ];
@endphp

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Instructor;
use App\Models\Program;

class HomeController extends Controller
{
    public function index()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(4)
            ->get();

        $schedule = ClassSession::with(['academyClass', 'instructor.user'])
            ->where('starts_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('starts_at')
            ->limit(6)
            ->get();

        $coaches = Instructor::with('user')
            ->where('is_active', true)
            ->orderBy('years_experience', 'desc')
            ->limit(4)
            ->get();

        return view('public.home', compact('programs', 'schedule', 'coaches'));
    }
}

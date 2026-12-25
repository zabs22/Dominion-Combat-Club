<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\ClassSession;
use App\Models\Instructor;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('programs.index', compact('programs'));
    }

    public function show(Program $program)
    {
        if (! $program->is_active) {
            abort(404);
        }

        $classes = $program->academyClasses()->where('is_active', true)->with('instructor.user')->get();

        $upcomingSessions = ClassSession::with(['academyClass', 'instructor.user'])
            ->whereIn('class_id', $classes->pluck('id'))
            ->where('starts_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('starts_at')
            ->limit(12)
            ->get();

        $instructors = Instructor::with('user')
            ->where('is_active', true)
            ->orderBy('years_experience', 'desc')
            ->get();

        return view('programs.show', compact('program', 'classes', 'upcomingSessions', 'instructors'));
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Program;
use App\Models\Instructor;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassSession::with(['academyClass.program', 'instructor.user'])
            ->where('starts_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('starts_at');

        // Filter by program
        if ($request->filled('program')) {
            $query->whereHas('academyClass.program', function ($q) use ($request) {
                $q->where('slug', $request->program);
            });
        }

        // Filter by instructor
        if ($request->filled('instructor')) {
            $query->where('instructor_id', $request->instructor);
        }

        // Filter by day of week in academy time (works on SQLite and MySQL)
        if ($request->filled('day')) {
            $ids = $query->clone()->without(['academyClass.program', 'instructor.user'])->get(['id', 'starts_at'])
                ->filter(fn (ClassSession $session) => strtolower(
                    $session->starts_at->timezone('Africa/Addis_Ababa')->format('l')
                ) === strtolower($request->string('day')))
                ->modelKeys();

            $query->whereKey($ids);
        }

        $sessions = $query->paginate(15)->withQueryString();

        $programs = Program::where('is_active', true)
            ->orderBy('name')
            ->get();

        $instructors = Instructor::with('user')
            ->where('is_active', true)
            ->get()
            ->sortBy('user.name');

        $days = [
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
            'sunday' => 'Sunday',
        ];

        return view('schedule.index', compact(
            'sessions',
            'programs',
            'instructors',
            'days',
            'request'
        ));
    }
}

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

        // Filter by day of week (Monday=1, Sunday=7 in MySQL DAYOFWEEK)
        if ($request->filled('day')) {
            $dayMap = [
                'monday' => 2,
                'tuesday' => 3,
                'wednesday' => 4,
                'thursday' => 5,
                'friday' => 6,
                'saturday' => 7,
                'sunday' => 1,
            ];
            $mysqlDay = $dayMap[strtolower($request->day)] ?? null;
            if ($mysqlDay) {
                $query->whereRaw('DAYOFWEEK(CONVERT_TZ(starts_at, @@session.time_zone, "+00:00")) = ?', [$mysqlDay]);
            }
        }

        $sessions = $query->paginate(15)->withQueryString();

        $programs = Program::where('is_active', true)
            ->orderBy('name')
            ->get();

        $instructors = Instructor::where('is_active', true)
            ->orderBy('user.name', 'asc')
            ->get();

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

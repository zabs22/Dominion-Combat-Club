<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyClass;
use App\Models\ClassSession;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                ['Programs', Program::count(), 'admin.programs.index'],
                ['Coaches', Instructor::count(), 'admin.instructors.index'],
                ['Classes', AcademyClass::count(), 'admin.classes.index'],
                ['Clients', Student::whereNotNull('user_id')->count(), 'admin.students.index'],
            ],
            'sessions' => ClassSession::with(['academyClass', 'instructor.user'])
                ->withCount('confirmedReservations')
                ->where('starts_at', '>=', now())
                ->where('status', 'scheduled')
                ->orderBy('starts_at')
                ->limit(6)
                ->get(),
        ]);
    }
}

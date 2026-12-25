<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Instructor;

class CoachController extends Controller
{
    public function index()
    {
        $instructors = Instructor::with('user')
            ->where('is_active', true)
            ->orderBy('years_experience', 'desc')
            ->get();

        return view('coaches.index', compact('instructors'));
    }
}

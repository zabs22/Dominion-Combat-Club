<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Cache::remember('academy_settings', 3600, function () {
            return DB::table('academy_settings')->pluck('value', 'key')->toArray();
        });

        return view('contact.index', compact('settings'));
    }
}

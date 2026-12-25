<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ClientService;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

/** Sign-up for clients. Admins are only created with "php artisan academy:admin". */
class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request, ClientService $clients)
    {
        Phone::prepare($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => Phone::rules(),
            'password' => ['required', 'confirmed', Password::min(8)],
        ], ['phone.unique' => 'This phone number already has an account. Log in instead.']);

        Auth::login($clients->create($data));
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')->with('success', 'Your account is ready. Pick a class to fill your schedule.');
    }
}

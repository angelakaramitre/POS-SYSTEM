<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PinLoginController extends Controller
{
    public function showForm()
    {
        return view('auth.pin-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'pin' => 'required'
        ]);

        $user = User::where('pin', $request->pin)->first();

        if (!$user) {
            return back()->withErrors([
                'pin' => 'Невалиден PIN'
            ]);
        }

        Auth::login($user);

        return redirect()->route('tables.index');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('pin.login');
    }
}

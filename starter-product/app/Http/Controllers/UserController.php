<?php

namespace App\Http\Controllers;

use auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request)
    {
        // Handle user registration logic here

        $incomingFields = $request->validate([
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique("users", "email")],
            'password' => 'required',
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
       $user = User::create($incomingFields);
       auth()->login($user);

       return redirect('/');

        // return 'User registered successfully';
        // return response()->json(['message' => 'User registered successfully']);
    }

    public function logout(Request $request)
    {
        auth()->logout();
        return redirect('/');
    }

    public function login(Request $request)
    {
        $incomingFields = $request->validate([
            'loginemail' => 'required|email',
            'loginpassword' => 'required',
        ]);

        if (auth()->attempt(['email' => $incomingFields['loginemail'], 'password' => $incomingFields['loginpassword']])) {
            $request->session()->regenerate();
            // return redirect('/');
        }

        return back()->withErrors([
            'loginemail' => 'The provided credentials do not match our records.',
        ]);
    }
}

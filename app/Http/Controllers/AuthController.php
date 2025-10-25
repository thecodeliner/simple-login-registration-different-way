<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Registration logic here
        $validated = $request->validate([

            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:5'

        ]);

        User::create([

            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),

        ]);

        return back()->with('success', 'Registerd Successfully');

    }

    public function login(Request $request){

        $credentials = $request->validate([

            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if(!$user || !password_verify($request->password, $user->password)){

            return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
        }

        return redirect()->route('dashboard');


        // if(Auth::attempt($credentials)){

        //     return redirect()->route('dashboard');
        // };
        // return back()->withErrors(['email' => 'The provided credentials do not match our records.']);


        // if (Auth::attempt($credentials)) {
        //     $user = Auth::user();
        //     dd($user);
        // }


    }
}

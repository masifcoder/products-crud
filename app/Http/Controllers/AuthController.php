<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\ErrorHandler\Error\UndefinedFunctionError;

class AuthController extends Controller
{
    // show login form
    public function loginForm()
    {

        return view('auth.login');
    }

    // show register form
    public function showRegister()
    {

        return view('auth.register');
    }

    // store user data
    public function register(Request $request)
    {

        // dd($request->all());

        // validation
        $data = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6']
        ]);

        // register / storing data to user table
        $user = User::create([
            'name' =>  $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        // login user
            // Auth::login($user);
            // $request->session()->regenerate();

        return redirect()->route('products.index')
            ->with('success', 'Account created. You are signed in.');


    }

    public function logout(Request $request)  {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return redirect()->route('login')
            ->with('success', 'You have been logged out.');
    }


    public function login (Request $request) {

        // dd($request->all());
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if(Auth::attempt($credentials)) {
            // creating new session
            $request->session()->regenerate();

            //redirecting to index/dashboard
            return redirect()->intended(route('products.index'));
        }

        // return to login page if authentication failed
        return redirect()->back()->with("error", "Authentication failed");

    }
}

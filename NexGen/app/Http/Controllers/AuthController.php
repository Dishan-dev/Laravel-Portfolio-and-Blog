<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Bloguser;
class AuthController extends Controller
{

    public function showRegisterForm()
    {
        return view('blog.register');
    }

    public function showLoginForm()
    {
        return view('blog.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        
        // Attempt to authenticate the user
        if (Auth::attempt($credentials)) {
            return redirect()->route('blog');
        }
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = new Bloguser();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        Auth::login($user);

        return redirect()->route('blog.login')->with('status', 'Registration successful!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('blog')->with('status', 'Logout successful!');
    }
}

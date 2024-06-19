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
        try {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|confirmed|min:6',
            ]);
    
            // Create a new user instance and save it to the database
            $user = new Bloguser();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();
    
            // Log the user in
            Auth::login($user);
    
            // Redirect to the login page with a success message
            return redirect()->route('blog.login')->with('status', 'Registration successful!');
        } catch (\Exception $e) {
            // Log the exception message
            \Log::error('Error during registration: ' . $e->getMessage());
    
            // Redirect back with an error message
            return back()->withErrors(['error' => 'An error occurred during registration. Please try again.']);
        }
    }
    

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('blog')->with('status', 'Logout successful!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Bloguser;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Validator;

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
        try {
            $credentials = $request->only('email', 'password');

            // Attempt to authenticate the user
            if (Auth::guard('blog')->attempt($credentials)) {
                return redirect()->route('blog');
            }else {
                Log::info('Authentication attempt failed for email: ' . $credentials['email']);
                return back()->withErrors(['email' => 'Invalid credentials.']);
            }
            
           
        } catch (\Exception $e) {
            // Log the exception with message and stack trace
            Log::error('Error during login attempt: ' . $e->getMessage() . PHP_EOL . 'Stack trace: ' . $e->getTraceAsString());
            
            // Redirect back with a generic error message
            return back()->withErrors(['error' => 'An unexpected error occurred. Please try again.']);
        }
    }
    public function register(Request $request)
    {
        try {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:blogusers,email',
                'password' => 'required|confirmed|min:6',
            ]);
    
            // Create a new blog user instance and save it to the database
            $user = new Bloguser();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();
            
            // Log the blog user in
            Auth::guard('blog')->login($user);
    
            // Redirect to the blog login page with a success message
            return redirect()->route('blog')->with('status', 'Registration successful!');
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

    public function show(Request $request)
    {
        $users = BlogUser::all();
        return view('admin.blogUsers',compact('users'));
    }

    
}

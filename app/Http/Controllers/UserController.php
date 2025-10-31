<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function submitRegistration(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'dob' => 'required',
            'mobile' => 'required|max:15',
            'address' => 'required|max:500',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password'
        ]);

        // Hash the password
        $validatedData['password'] = Hash::make($request->password);

        // Create the user using the validated data
        Registration::create($validatedData);

        // Redirect to login page with success message
        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    public function login(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = Registration::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->Password)) {
            // Store user information in the session
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name); // Store the user's name

            return redirect('dashboard')->with('success', 'Login successful!'); // Redirect to dashboard
        } else {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }
    }

    // // public function logout(Request $request)
    // // {
    // //     Session::forget('user_id'); // Remove the user ID from the session
    // //     Session::flush(); // Clear all session data
    // //     return redirect('/login')->with('success', 'Logged out successfully!');
    // // }
}

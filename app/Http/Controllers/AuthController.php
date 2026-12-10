<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Show the login page
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (session('user_id')) {
            $role = session('user_role');
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'employee') {
                return redirect()->route('employee.dashboard');
            } else {
                return redirect()->route('client.dashboard');
            }
        }
        return view('auth.login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        // Validate inputs
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Find the user by email
        $user = User::where('email', $request->email)
            ->where('status', 'active')
            ->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        // Store user info in session
        session([
            'user_id'   => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->roles()->first()->name ?? 'client',
        ]);

        \App\Models\JournalActivite::log('logged in');

        // Redirect based on role
        $role = session('user_role');

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'employee') {
            return redirect()->route('employee.dashboard');
        } else {
            return redirect()->route('client.dashboard');
        }
    }

    // Handle logout
    public function logout()
    {
        \App\Models\JournalActivite::log('logged out');
        // Clear everything from session
        session()->flush();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}

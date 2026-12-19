<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Show the Login Page
    public function showLogin() {
        return view('auth.login');
    }

    // 2. Handle the Login Form
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->account_status === 'Suspended') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been suspended by the IT Admin.']);
            }

            $request->session()->regenerate();
            
            if (Auth::user()->role === 'student') {
                return redirect('/student');
            } elseif (Auth::user()->role === 'counselor') {
                return redirect('/counselor');
            } elseif (Auth::user()->role === 'head') {
                return redirect('/head');
            } elseif (Auth::user()->role === 'admin') {
                return redirect('/admin');
            } else {
                return redirect('/');
            }
        }

        return back()->withErrors([
            'email' => 'The email or password you entered is incorrect.',
        ]);
    }

    // 3. Show the Register Page
    public function showRegister() {
        return view('auth.register');
    }

    // 4. Handle the Register Form (Auto-generate Temp Password)
    public function register(Request $request)
    {
        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255', 'unique:users',
                'regex:/^[a-zA-Z0-9._%+-]+@student\.hau\.edu\.ph$/'
            ],
            'student_identifier' => 'required|string|max:50|unique:users',
            'department' => 'required|string|max:120',
        ], [
            'email.regex' => 'You must use your official HAU student email (@student.hau.edu.ph).',
        ]);

        // Generate a temporary password (e.g., "Hau-7fK9pQ2")
        $tempPassword = 'Hau-' . Str::random(6);
        $fullName = $request->first_name . ' ' . $request->last_name;

        $user = User::create([
            'name' => $fullName,
            'email' => $request->email,
            'student_identifier' => $request->student_identifier,
            'department' => $request->department,
            'password' => Hash::make($tempPassword),
            'role' => 'student',
            'account_status' => 'Active',
        ]);

        // Trigger verification email
        event(new Registered($user));

        // Log them in
        Auth::login($user);

        // For local testing/demo, we flash the temporary password to the screen.
        // In production, this would ONLY be sent via email.
        return redirect('/student')->with('success', 
            "Account created! <br><br> 
            <strong>For Testing/Demo purposes:</strong> Your temporary password is <code class='bg-dark text-warning px-2 py-1 rounded fs-6'>{$tempPassword}</code> <br><br>
            Please check your email to verify your account."
        );
    }
    
    // 5. Handle Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // 6. Handle the email verification link click
    public function verify(Request $request, $id, $hash) {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect('/student');
        }

        $user->markEmailAsVerified();

        return redirect('/student')->with('success', 'Email verified successfully!');
    }
}
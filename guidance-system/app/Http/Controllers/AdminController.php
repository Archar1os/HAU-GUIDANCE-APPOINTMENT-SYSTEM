<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Show the Admin Dashboard
    public function index() {
        $users = User::orderBy('role', 'asc')->orderBy('name', 'asc')->get();
        
        $totalStudents = User::where('role', 'student')->count();
        $totalCounselors = User::where('role', 'counselor')->count();
        $totalHeads = User::where('role', 'head')->count();
        $suspendedAccounts = User::where('account_status', 'Suspended')->count();

        return view('admin.dashboard', compact('users', 'totalStudents', 'totalCounselors', 'totalHeads', 'suspendedAccounts'));
    }

    // Create a new Staff Account (Counselor or Head)
    public function createStaff(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users|ends_with:@hau.edu.ph',
            'password' => 'required|string|min:8',
            'role' => 'required|in:counselor,head',
            'department' => 'nullable|string'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'department' => $request->department,
            'email_verified_at' => now(), // Auto-verify staff
            'account_status' => 'Active'
        ]);

        return back()->with('success', 'Staff account created successfully!');
    }

    // Suspend or Activate an Account
    public function toggleStatus($id) {
        $user = User::findOrFail($id);

        // Prevent admin from suspending themselves
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'You cannot suspend your own account.']);
        }

        $user->account_status = $user->account_status === 'Active' ? 'Suspended' : 'Active';
        $user->save();

        return back()->with('success', 'Account status updated to ' . $user->account_status);
    }
}
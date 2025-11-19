<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {

        // Honeypot field to prevent spam bots
        if(trim($request->h_port) !== '') {
            return redirect()->back();
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'matric_number' => 'required|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'matric_number' => $request->matric_number,
            'password' => Hash::make($request->password),
            'status' => 'inactive', // Default status

        ]);
        
  // Generate unique AUID
            do {
                // $random = strtoupper(Str::random(6));
                $random = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZ', 6)),0, 6);
                $code = date('Ymd') .  $random;
            } while (Profile::where('code', $code)->exists());

            $profile = Profile::create([
                'user_id' => $user->id,
                'code' => $code,
                'phone' => $request->phone_number,
            ]);

        // Auth::login($user);
        return redirect()->route('login')->with('success', 'Register successfully, now sign in.');

    }

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        if ($user->status === 'suspended') {
            Auth::logout(); // Log them out immediately
            return back()->with('error', 'Sorry, your account has been suspended!');
        }

        $request->session()->regenerate();
        session()->flash('success', 'Logged in successfully.');
        return $this->redirectUser();
    }

    return back()->withErrors([
        'email' => 'Invalid credentials.',
        // 'password' => 'Check your password'
    ]);
}

    public function logout() {
        Auth::logout();
        session()->flash('success', 'Log out successfully.');
        return redirect()->route('welcome');
    }

    private function redirectUser() {
        $user = Auth::user();

        return match ($user->access) {
            'admin' => redirect()->route('admin.dashboard'),
            'instructor' => redirect()->route('instructor.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }
}

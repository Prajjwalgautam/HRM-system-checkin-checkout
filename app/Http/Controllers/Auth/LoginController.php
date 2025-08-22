<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('welcome'); // your login page
    }

    /**
     * Handle session login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login using default 'web' guard
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        // Prevent session fixation
        $request->session()->regenerate();

        // Optional: generate JWT for API use
        $user  = Auth::user();
        $token = JWTAuth::fromUser($user);
        session(['jwt_token' => $token]);

        // Redirect based on role
        return $user->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('employee.dashboard');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        if ($token = session('jwt_token')) {
            try {
                JWTAuth::setToken($token)->invalidate();
            } catch (\Exception $e) {
            }
            session()->forget('jwt_token');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * API login (returns JWT)
     */
    public function apiLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'is_admin' => $user->is_admin,
            ],
        ]);
    }
}

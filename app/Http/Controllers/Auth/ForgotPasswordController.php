<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordOtpMail;
use App\Models\PasswordOtp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    /**
     * Show email form (same route name as before).
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Send OTP to the given email (replaces "send reset link").
     */
    public function sendResetLinkEmail(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $data['email'])->first();

        // Always respond the same to avoid account enumeration
        if ($user) {
            // Optional: prevent spamming; only one fresh OTP per minute
            $latest = PasswordOtp::where('user_id', $user->id)->latest()->first();
            if ($latest && $latest->created_at->gt(now()->subMinute())) {
                // silently continue (will reuse logic below to send again or just proceed)
            }

            // Create a 6-digit OTP valid for 10 minutes
            $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            PasswordOtp::create([
                'user_id'    => $user->id,
                'code'       => $code,
                'expires_at' => now()->addMinutes(10),
            ]);

            Mail::to($user->email)->send(new PasswordOtpMail($user->name, $code));
        }

        // Redirect to OTP form carrying email
        return redirect()->route('password.otp.form', ['email' => $data['email']])
            ->with('status', 'If an account exists for that email, an OTP has been sent.');
    }

    /**
     * Show OTP + new password form.
     */
    public function showOtpForm(Request $request)
    {
        $email = $request->query('email', old('email'));
        return view('auth.passwords.otp', compact('email'));
    }

    /**
     * Verify OTP and reset password.
     */
    public function verifyOtpAndReset(Request $request)
    {
        $data = $request->validate([
            'email'                 => ['required', 'email'],
            'code'                  => ['required', 'digits:6'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Invalid email or code'])->withInput();
        }

        $otp = PasswordOtp::where('user_id', $user->id)
            ->where('code', $data['code'])
            ->latest()
            ->first();

        if (!$otp) {
            return back()->withErrors(['code' => 'Invalid OTP'])->withInput();
        }

        if ($otp->consumed_at) {
            return back()->withErrors(['code' => 'This OTP has already been used'])->withInput();
        }

        if (Carbon::now()->gt($otp->expires_at)) {
            return back()->withErrors(['code' => 'OTP expired, please request a new one'])->withInput();
        }

        // Reset password
        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        // Mark OTP consumed and optionally prune older OTPs
        $otp->update(['consumed_at' => now()]);
        PasswordOtp::where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->where('id', '!=', $otp->id)
            ->delete();

        return redirect()->route('login')->with('status', 'Password reset successful. Please log in.');
    }
}

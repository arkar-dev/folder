<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SendAdminOtpRequest;
use App\Http\Requests\Auth\VerifyAdminOtpRequest;
use App\Mail\AdminOtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AdminOtpController extends Controller
{
    /**
     * Show the admin login (email) form.
     */
    public function showEmailForm(): Response
    {
        return Inertia::render('auth/admin-login');
    }

    /**
     * Send an OTP to the admin's email.
     */
    public function sendOtp(SendAdminOtpRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->validated('email'))->firstOrFail();

        if (! $user->hasRole('admin')) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records or you are not an admin.'),
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        Cache::put('admin_otp_'.$user->email, $otp, now()->addMinutes(10));

        Mail::to($user)->send(new AdminOtpMail($otp));

        return redirect()->route('admin.verify-otp.show')->with('email', $user->email);
    }

    /**
     * Show the OTP verification form.
     */
    public function showOtpForm(): Response|RedirectResponse
    {
        $email = session('email');

        if (! $email) {
            return redirect()->route('admin.login');
        }

        return Inertia::render('auth/admin-verify-otp', [
            'email' => $email,
        ]);
    }

    /**
     * Verify the OTP and login the admin.
     */
    public function verifyOtp(VerifyAdminOtpRequest $request): RedirectResponse
    {
        $email = $request->validated('email');
        $otp = $request->validated('otp');

        $cachedOtp = Cache::get('admin_otp_'.$email);

        if (! $cachedOtp || $cachedOtp !== $otp) {
            throw ValidationException::withMessages([
                'otp' => __('The provided OTP is incorrect or has expired.'),
            ]);
        }

        $user = User::where('email', $email)->firstOrFail();

        Auth::login($user);

        Cache::forget('admin_otp_'.$email);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}

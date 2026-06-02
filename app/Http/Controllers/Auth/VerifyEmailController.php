<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse|Response
    {
        $user = User::findOrFail($request->id);

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('login', absolute: false))->with('alert-success', 'Email sudah pernah diverifikasi. Silakan login untuk melanjutkan.');
        }

        if (! hash_equals(
            sha1($user->getEmailForVerification()),
            $request->hash
        )) {
            abort(403);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return Inertia::render('Auth/VerifyEmail');
        // return redirect()->intended(route('login', absolute: false).'?email_verified_at=1')->with('alert-success', 'Email berhasil diverifikasi. Silakan login untuk melanjutkan.');
    }
}

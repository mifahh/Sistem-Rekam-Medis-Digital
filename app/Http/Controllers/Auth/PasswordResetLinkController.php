<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            // 'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Jika email tidak ada di request, ambil dari user session
        $email = $request->input('email') ?? $request->user()->email;
        if (!$email) {
            throw ValidationException::withMessages([
                'email' => ['Email harus diisi'],
                'error' => ['Email tidak valid atau belum terverifikasi'],
            ]);
        }
        $request->merge(['email' => $email]);

        $request->validate([
            'email' => [
                'required',
                'email',
                Rule::exists('users', 'email')->whereNotNull('email_verified_at')
                ]
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email harus valid',
            'email.exists' => 'Email belum terdaftar atau belum terverifikasi',
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('alert-success', 'Link reset password berhasil dikirim ke email Anda.');
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
            'error' => [trans($status)]
            // 'password_reset' => ['Gagal mengirim link reset password. Silakan coba lagi.']
        ]);
    }
}

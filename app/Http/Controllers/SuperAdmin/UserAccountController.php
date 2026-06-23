<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class UserAccountController extends Controller
{
    /**
     * Display the kelola akun page.
     */
    public function index()
    {
        return Inertia::render('Dashboard/SuperAdmin/kelola-akun');
    }

    /**
     * Get all user accounts (exclude current user).
     */
    public function getData(Request $request)
    {
        try {
            $users = User::where('id', '!=', $request->user()->id)
                ->orderBy('created_at', 'desc')
                ->get(['id', 'nama_lengkap', 'email', 'nomor_telepon', 'role', 'is_active', 'email_verified_at', 'created_at']);

            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all user accounts (exclude current user).
     */
    public function getDokterData(Request $request)
    {
        try {
            $users = User::where('role', 'dokter')
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get(['id', 'nama_lengkap', 'email', 'nomor_telepon', 'role', 'is_active', 'email_verified_at', 'created_at']);

            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created user account.
     */
    public function store(Request $request)
    {
        try {
            $messages = [
                'required' => ':attribute wajib diisi',
                'max' => ':attribute tidak boleh lebih dari :max karakter',
                'unique' => ':attribute sudah terdaftar dalam sistem',
                'string' => ':attribute harus berupa teks',
                'email' => ':attribute harus berupa email yang valid',
                'confirmed' => 'Konfirmasi :attribute tidak cocok',
                'in' => ':attribute tidak valid',
                'regex' => ':attribute tidak valid',
            ];

            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:255|regex:/^[A-Za-z\s\.\,\-]+$/',
                'email' => 'required|string|email|max:255|unique:users,email|regex:/^[\w\.-]+@[\w\.-]+\.\w{2,4}$/',
                'nomor_telepon' => 'required|string|max:20|unique:users,nomor_telepon|regex:/^08[0-9]{8,11}$/',
                'role' => 'required|in:staff,dokter',
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ], $messages);

            $user = User::create([
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            // Fire Registered event to send email verification
            event(new Registered($user));

            // Audit log
            AuditLog::create([
                'performed_by_user_id' => $request->user()->id,
                'action' => 'CREATE_USER',
                'target_user_id' => $user->id,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Akun berhasil dibuat. Link verifikasi email telah dikirim.',
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat akun: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user email and send verification.
     */
    public function updateEmail(Request $request, User $user)
    {
        try {
            $messages = [
                'required' => ':attribute wajib diisi',
                'email' => ':attribute harus berupa email yang valid',
                'unique' => ':attribute sudah terdaftar dalam sistem',
            ];

            $validated = $request->validate([
                'email' => 'nullable|string|email|max:255|unique:users,email,' . $user->id,
            ], $messages);

            if($validated['email']){
                $user->update([
                    'email' => $validated['email'],
                    'email_verified_at' => null,
                ]);
            }

            // Send email verification notification
            $user->sendEmailVerificationNotification();

            // Audit log
            AuditLog::create([
                'performed_by_user_id' => $request->user()->id,
                'action' => 'UPDATE_EMAIL',
                'target_user_id' => $user->id,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Link verifikasi telah dikirim ke email',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send password reset link to user.
     */
    public function sendResetPassword(Request $request, User $user)
    {
        try {
            // Check if email is verified
            if (!$user->hasVerifiedEmail()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email belum terverifikasi. Verifikasi email terlebih dahulu sebelum reset password.',
                ], 422);
            }

            $status = Password::sendResetLink(['email' => $user->email]);

            if ($status == Password::RESET_LINK_SENT) {
                // Audit log
                AuditLog::create([
                    'performed_by_user_id' => $request->user()->id,
                    'action' => 'RESET_PASSWORD',
                    'target_user_id' => $user->id,
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Link reset password telah dikirim ke email ' . $user->email,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim link reset password. Silakan coba lagi.',
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(Request $request, User $user)
    {
        try {
            // Prevent toggling own account
            if ($user->id === $request->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
                ], 403);
            }

            // Prevent toggling super_admin accounts
            if ($user->role === 'super_admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun super admin tidak dapat dinonaktifkan.',
                ], 403);
            }

            $user->update([
                'is_active' => !$user->is_active,
            ]);

            $action = $user->is_active ? 'ACTIVATE_USER' : 'DEACTIVATE_USER';
            $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

            // Audit log
            AuditLog::create([
                'performed_by_user_id' => $request->user()->id,
                'action' => $action,
                'target_user_id' => $user->id,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Akun berhasil {$statusText}.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}

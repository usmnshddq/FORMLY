<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Kreait\Firebase\Exception\Auth\UserNotFound;
use Kreait\Firebase\Exception\AuthException;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Throwable;

class AuthController extends Controller
{
    /**
     * Toleransi selisih waktu antara server aplikasi dan server Firebase saat verifikasi token.
     */
    private const TOKEN_LEEWAY_IN_SECONDS = 30;

    /**
     * Login dan sinkronisasi pengguna Firebase ke MySQL.
     */
    public function firebaseLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'idToken' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ], [
            'idToken.required' => 'Token autentikasi tidak ditemukan. Silakan coba lagi.',
            'idToken.string' => 'Token autentikasi tidak valid.',
            'remember.boolean' => 'Opsi ingat saya tidak valid.',
        ]);

        try {
            // Verifikasi Firebase ID Token
            $verifiedToken = Firebase::auth()->verifyIdToken(
                $validated['idToken'],
                false,
                self::TOKEN_LEEWAY_IN_SECONDS
            );

            $uid = $verifiedToken->claims()->get('sub');

            if (! is_string($uid) || $uid === '') {
                return response()->json([
                    'message' => 'Token Firebase tidak valid.',
                ], 401);
            }

            // Ambil data akun langsung dari Firebase
            $firebaseUser = Firebase::auth()->getUser($uid);

            if ($firebaseUser->disabled) {
                return response()->json([
                    'message' => 'Akun ini telah dinonaktifkan.',
                ], 403);
            }

            $email = $firebaseUser->email;
            $name = $firebaseUser->displayName ?: 'Pengguna FORMLY';

            if (! $email) {
                return response()->json([
                    'message' => 'Email akun Firebase tidak ditemukan.',
                ], 422);
            }

            // Cari pengguna berdasarkan Firebase UID
            $user = User::where('firebase_uid', $uid)->first();

            if (! $user) {
                // Cegah pengaitan otomatis dengan akun email lain
                if (User::where('email', $email)->exists()) {
                    return response()->json([
                        'message' => 'Email sudah terdaftar di sistem.',
                    ], 409);
                }

                // Buat pengguna baru di MySQL
                try {
                    $user = User::create([
                        'firebase_uid' => $uid,
                        'name' => $name,
                        'email' => $email,
                        'password' => Str::random(40),
                    ]);
                } catch (UniqueConstraintViolationException $e) {
                    // Tangani request ganda yang berjalan bersamaan.
                    $user = User::where('firebase_uid', $uid)->first();

                    if (! $user) {
                        if (User::where('email', $email)->exists()) {
                            return response()->json([
                                'message' => 'Email sudah terdaftar di sistem.',
                            ], 409);
                        }

                        throw $e;
                    }

                    $user->update([
                        'name' => $name,
                        'email' => $email,
                    ]);
                }
            } else {
                // Sinkronisasi data pengguna
                $user->update([
                    'name' => $name,
                    'email' => $email,
                ]);
            }

            // Buat session login Laravel
            Auth::login($user, (bool) ($validated['remember'] ?? false));
            $request->session()->regenerate();

            return response()->json([
                'message' => 'Login berhasil.',
                'redirect' => route('dashboard'),
            ]);
        } catch (FailedToVerifyToken $e) {
            if (str_contains($e->getMessage(), 'failed in fetching keys')) {
                Log::error('Firebase public keys could not be fetched.', [
                    'exception' => $e::class,
                ]);

                return response()->json([
                    'message' => 'Layanan autentikasi sedang tidak tersedia. Silakan coba beberapa saat lagi.',
                ], 503);
            }

            Log::warning('Firebase ID token verification failed.', [
                'exception' => $e::class,
            ]);

            return response()->json([
                'message' => 'Sesi autentikasi tidak valid atau telah kedaluwarsa. Silakan coba lagi.',
            ], 401);
        } catch (UserNotFound $e) {
            Log::warning('Firebase user not found during login.', [
                'exception' => $e::class,
            ]);

            return response()->json([
                'message' => 'Akun tidak ditemukan di Firebase. Silakan daftar terlebih dahulu.',
            ], 401);
        } catch (AuthException $e) {
            Log::error('Firebase authentication service error.', [
                'exception' => $e::class,
            ]);

            return response()->json([
                'message' => 'Layanan autentikasi sedang tidak tersedia. Silakan coba beberapa saat lagi.',
            ], 503);
        } catch (Throwable $e) {
            Log::error('Firebase authentication failed unexpectedly.', [
                'exception' => $e::class,
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses autentikasi. Silakan coba kembali.',
            ], 500);
        }
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

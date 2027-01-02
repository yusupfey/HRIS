<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

// Akun yang masih memakai password bawaan diminta menggantinya. Di web boleh
// dilewati untuk satu sesi (pengingat tetap tampil). API mobile tidak diblokir,
// hanya diberi tanda must_change_password saat login.
// Berlaku untuk akun baru maupun akun yang password-nya di-reset.
class EnsurePasswordChanged
{
    public const PASSWORD_BAWAAN = '123456';

    public const PESAN = 'Password masih bawaan. Ganti password terlebih dahulu.';

    // Yang tetap boleh diakses sebelum password diganti
    private const DIKECUALIKAN = ['ganti-password', 'change-password', 'lewati-ganti-password', 'password', 'logout'];

    public static function masihBawaan($user): bool
    {
        // Hasil cek bcrypt disimpan per hash; begitu password berubah, kuncinya ikut berubah
        return Cache::remember(
            'password-bawaan:' . sha1($user->password),
            now()->addDay(),
            fn() => Hash::check(self::PASSWORD_BAWAAN, $user->password)
        );
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $dilewati = $request->hasSession() && $request->session()->get('lewati_ganti_password');

        if (!$user || $dilewati || $request->is(...self::DIKECUALIKAN) || !self::masihBawaan($user)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'code' => 403,
                'message' => self::PESAN,
                'must_change_password' => true,
            ], 403);
        }

        return redirect()->route('password.wajib');
    }
}

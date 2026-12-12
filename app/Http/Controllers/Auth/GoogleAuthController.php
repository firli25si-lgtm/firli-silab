<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect(Request $request): RedirectResponse
    {
        // Samakan host dengan GOOGLE_REDIRECT_URI (mis. 127.0.0.1 -> localhost) agar cookie session OAuth tidak mismatch
        $redirectUri = config('services.google.redirect');
        $targetHost = is_string($redirectUri) ? parse_url($redirectUri, PHP_URL_HOST) : null;

        if ($targetHost && $request->getHost() !== $targetHost) {
            $scheme = parse_url($redirectUri, PHP_URL_SCHEME) ?: $request->getScheme();
            $port = parse_url($redirectUri, PHP_URL_PORT);
            $targetUrl = $scheme.'://'.$targetHost.($port ? ':'.$port : '').$request->getRequestUri();

            return redirect()->away($targetUrl);
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google and authenticate the user.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $driver = Socialite::driver('google');

            // Fallback ke cacert.pem milik Laragon jika curl.cainfo di php.ini menunjuk path yang tidak ada
            $caInfo = ini_get('curl.cainfo');
            if (! $caInfo || ! file_exists($caInfo)) {
                $laragonCa = 'C:\\laragon-6.0-minimal\\laragon-6.0-minimal\\etc\\ssl\\cacert.pem';
                if (file_exists($laragonCa)) {
                    $driver->setHttpClient(new Client(['verify' => $laragonCa]));
                }
            }

            $googleUser = $driver->user();
        } catch (InvalidStateException $e) {
            Log::warning('Google OAuth InvalidStateException: '.$e->getMessage());

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi OAuth Google tidak valid atau kedaluwarsa. Pastikan membuka aplikasi di http://localhost:8000/login lalu klik Login dengan Google lagi.']);
        } catch (\Throwable $e) {
            Log::warning('Google OAuth login failed ['.get_class($e).']: '.$e->getMessage());

            return redirect()->route('login')
                ->withErrors(['email' => 'Gagal login menggunakan Google (Gmail). Silakan coba lagi.']);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Pengguna Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => null,
                'is_admin' => false,
                'role' => 'peminjam',
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}

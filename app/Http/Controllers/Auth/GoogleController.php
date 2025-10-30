<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth provider
     */
    public function redirectToGoogle()
    {
        try {
            return Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            \Log::error('Google OAuth redirect error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return redirect()->route('login-form')->withErrors([
                'email' => 'Terjadi kesalahan saat mengarahkan ke Google. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            \Log::info('Google OAuth callback started');
            
            // Check for OAuth errors first
            if (request('error')) {
                throw new \Exception('OAuth Error: ' . request('error') . ' - ' . request('error_description'));
            }
            
            // Check if authorization code is present
            if (!request('code')) {
                throw new \Exception('No authorization code received from Google');
            }
            
            // Get user data from Google
            $googleUser = Socialite::driver('google')->user();
            \Log::info('Google user data received');
            
            // Check if user already exists with this Google ID
            $user = User::where('google_id', $googleUser->getId())->first();
            
            if ($user) {
                // User exists, log them in
                Auth::login($user);
                \Log::info('User logged in with existing Google account');
            } else {
                // Check if user exists with same email
                $existingUser = User::where('email', $googleUser->getEmail())->first();
                
                if ($existingUser) {
                    // Update existing user with Google ID
                    $existingUser->update([
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                    ]);
                    Auth::login($existingUser);
                    \Log::info('User logged in with existing email account');
                } else {
                    // Create new user
                    $user = User::create([
                        'name' => $googleUser->getName(),
                        'email' => $googleUser->getEmail(),
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                        'password' => bcrypt(Str::random(16)), // Random password for social login
                    ]);
                    
                    Auth::login($user);
                    \Log::info('New user created and logged in');
                }
            }
            
            return redirect()->route('home')->with('successLogin', 'Login berhasil! Selamat datang.');
            
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            \Log::error('Google OAuth InvalidStateException');
            
            // Clear session and redirect back to Google OAuth
            session()->flush();
            return redirect()->route('google.login')->with('error', 'Session expired. Silakan coba login dengan Google lagi.');
            
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            \Log::error('Google OAuth ClientException');
            return redirect()->route('login-form')->withErrors([
                'email' => 'Terjadi kesalahan saat berkomunikasi dengan Google. Silakan coba lagi.'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Google OAuth error: ' . $e->getMessage());
            return redirect()->route('login-form')->withErrors([
                'email' => 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi. Error: ' . $e->getMessage()
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class FacebookController extends Controller
{
    /**
     * Redirect to Facebook OAuth provider
     */
    public function redirectToFacebook()
    {
        // Only request public_profile and id (email requires App Review)
        // Use fields() to explicitly define what data we want
        return Socialite::driver('facebook')
            ->fields(['id', 'name', 'picture'])
            ->scopes([])  // Empty scopes - only use default public_profile
            ->redirect();
    }

    /**
     * Handle Facebook OAuth callback
     */
    public function handleFacebookCallback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')
                ->fields(['id', 'name', 'picture'])
                ->user();
            
            // Check if user already exists with this Facebook ID
            $user = User::where('facebook_id', $facebookUser->getId())->first();
            
            if ($user) {
                // User exists, update avatar and log them in
                $user->update([
                    'avatar' => $facebookUser->avatar['url'] ?? $facebookUser->getAvatar(),
                ]);
                Auth::login($user);
            } else {
                // Get email if available (will be null as we don't request it)
                $email = $facebookUser->getEmail();
                
                // Check if user exists with same email (only if email is available)
                if ($email) {
                    $existingUser = User::where('email', $email)->first();
                    
                    if ($existingUser) {
                        // Update existing user with Facebook ID
                        $existingUser->update([
                            'facebook_id' => $facebookUser->getId(),
                            'avatar' => $facebookUser->avatar['url'] ?? $facebookUser->getAvatar(),
                        ]);
                        Auth::login($existingUser);
                        return redirect()->route('home')->with('successLogin', 'Login berhasil! Selamat datang.');
                    }
                }
                
                // Create new user
                // Generate unique email since we don't have access to real email
                $userEmail = $email ?: 'fb_' . $facebookUser->getId() . '@facebook.user';
                
                $user = User::create([
                    'name' => $facebookUser->getName(),
                    'email' => $userEmail,
                    'facebook_id' => $facebookUser->getId(),
                    'avatar' => $facebookUser->avatar['url'] ?? $facebookUser->getAvatar(),
                    'password' => bcrypt(Str::random(16)), // Random password for social login
                ]);
                
                Auth::login($user);
            }
            
            return redirect()->route('home')->with('successLogin', 'Login berhasil! Selamat datang.');
            
        } catch (\Exception $e) {
            \Log::error('Facebook login error: ' . $e->getMessage());
            \Log::error('Facebook login trace: ' . $e->getTraceAsString());
            return redirect()->route('login-form')->withErrors([
                'email' => 'Terjadi kesalahan saat login dengan Facebook. Silakan coba lagi.'
            ]);
        }
    }
}

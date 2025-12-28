<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SocialAuthController extends Controller
{
    // -------------------- Facebook --------------------
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        return $this->_registerOrLoginUser('facebook');
    }

    // -------------------- Google --------------------
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        return $this->_registerOrLoginUser('google');
    }

    // ฟังก์ชันกลางสำหรับจัดการ User (ใช้ร่วมกันทั้ง Facebook และ Google)
    protected function _registerOrLoginUser($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            // เช็คว่า User นี้มีอยู่แล้วหรือยัง
            $user = User::updateOrCreate([
                'email' => $socialUser->getEmail(),
            ], [
                'name' => $socialUser->getName(),
                $provider . '_id' => $socialUser->getId(), // เก็บ facebook_id หรือ google_id
                'password' => bcrypt('password_placeholder')
            ]);

            Auth::login($user);

            return redirect('/dashboard');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Login with ' . ucfirst($provider) . ' failed: ' . $e->getMessage());
        }
    }
}
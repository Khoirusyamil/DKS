<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    // 🔹 LOGIN
    public function redirectForLogin()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirectUrl(config('services.google.login_redirect'))
            ->redirect();
    }

    public function callbackForLogin()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->redirectUrl(config('services.google.login_redirect'))
            ->user();

        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Email belum terdaftar, silakan register terlebih dahulu.']);
        }

        Auth::login($user);

        return $this->redirectBasedOnRole($user);
    }

    // 🔹 REGISTER
    public function redirectForRegister()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirectUrl(config('services.google.register_redirect'))
            ->redirect();
    }

    public function callbackForRegister()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->redirectUrl(config('services.google.register_redirect'))
            ->user();

        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            return redirect()->route('login')
                ->with('status', 'Email sudah terdaftar, silakan login.');
        }

        $newUser = User::create([
            'name'      => $googleUser->getName(),
            'email'     => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'password'  => bcrypt(Str::random(16)),
            'role'      => 'user', // default role user
        ]);

        Auth::login($newUser);

        return $this->redirectBasedOnRole($newUser);
    }

    // 🔹 Helper untuk redirect sesuai role
    private function redirectBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home'); // landing page
    }
}

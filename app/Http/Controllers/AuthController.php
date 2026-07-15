<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (auth()->user()->is_suspended) {
                Auth::logout();
                return back()->with('error', 'Akun Anda dinonaktifkan. Hubungi administrator.');
            }
            $request->session()->regenerate();
            ActivityLog::log('login', 'User login: ' . auth()->user()->email);
            return $this->redirectBasedOnRole();
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|varchar|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'user',
        ]);

        Auth::login($user);
        ActivityLog::log('register', 'New user registered: ' . $user->email);
        return $this->redirectBasedOnRole();
    }

    public function logout(Request $request)
    {
        ActivityLog::log('logout', 'User logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function redirectToGoogle()
    {
        $params = http_build_query([
            'client_id' => config('services.google.client_id', ''),
            'redirect_uri' => route('auth.google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
        ]);
        return redirect('https://accounts.google.com/o/oauth2/auth?' . $params);
    }

    public function handleGoogleCallback(Request $request)
    {
        $code = $request->get('code');
        if (!$code) {
            return redirect()->route('login')->with('error', 'Google authentication failed.');
        }

        $clientId = config('services.google.client_id', '');
        $clientSecret = config('services.google.client_secret', '');

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => route('auth.google.callback'),
            'grant_type' => 'authorization_code',
        ]);

        if (!$response->ok()) {
            return redirect()->route('login')->with('error', 'Google authentication failed.');
        }

        $tokenData = $response->json();
        $accessToken = $tokenData['access_token'];

        $userInfo = Http::withToken($accessToken)->get('https://www.googleapis.com/oauth2/v2/userinfo');
        if (!$userInfo->ok()) {
            return redirect()->route('login')->with('error', 'Failed to get user info from Google.');
        }

        $googleUser = $userInfo->json();
        $user = User::where('google_id', $googleUser['id'])->orWhere('email', $googleUser['email'])->first();

        if (!$user) {
            $user = User::create([
                'name' => $googleUser['name'],
                'email' => $googleUser['email'],
                'google_id' => $googleUser['id'],
                'avatar' => $googleUser['picture'] ?? null,
                'role' => 'user',
            ]);
        } else {
            $user->update([
                'google_id' => $googleUser['id'],
                'avatar' => $googleUser['picture'] ?? $user->avatar,
            ]);
        }

        if ($user->is_suspended) {
            return redirect()->route('login')->with('error', 'Akun Anda dinonaktifkan.');
        }

        Auth::login($user);
        ActivityLog::log('login', 'Google login: ' . $user->email);
        return $this->redirectBasedOnRole();
    }

    private function redirectBasedOnRole()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
}

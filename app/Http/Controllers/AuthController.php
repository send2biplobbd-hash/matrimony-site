<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $user->profile()->create([
                'name' => $data['name'],
                'gender' => $data['gender'],
                'date_of_birth' => $data['date_of_birth'],
                'marital_status' => $data['marital_status'],
                'religion' => $data['religion'],
                'height_cm' => $data['height_cm'],
                'district' => $data['district'],
                'division' => Profile::divisionForDistrict($data['district']),
                'phone' => $data['phone'],
                'education_level' => $data['education_level'],
                'education' => $data['education'],
                'occupation' => $data['occupation'],
                'monthly_income' => $data['monthly_income'] ?? null,
                'about' => $data['about'] ?? null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('status', __('স্বাগতম :name! আপনার প্রোফাইল সফলভাবে তৈরি হয়েছে।', ['name' => $user->name]));
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('প্রদত্ত ইমেইল ও পাসওয়ার্ড সঠিক নয়।'),
            ]);
        }

        $request->session()->regenerate();

        $user = $request->user();
        $destination = $user->isAdmin()
            ? route('admin.dashboard')
            : route('dashboard');

        $intended = $request->session()->get('url.intended');

        if ($intended && ! $user->isAdmin() && str_starts_with($intended, route('admin.dashboard'))) {
            $request->session()->forget('url.intended');
        }

        return redirect()
            ->intended($destination)
            ->with('status', __('আপনি সফলভাবে লগইন করেছেন।'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('status', __('আপনি নিরাপদে লগআউট হয়েছেন।'));
    }
}

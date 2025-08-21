<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:buyer,seller'],
            'address' => ['required_if:role,seller', 'string', 'max:500'],
            'city' => ['required_if:role,seller', 'string', 'max:255'],
            'country' => ['required_if:role,seller', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'software_expertise' => ['required_if:role,seller', 'array'],
            'software_expertise.*' => ['in:n8n,make.com,ai_agents,coding'],
            'experience' => ['required_if:role,seller', 'string', 'max:1000'],
            'available_time_start' => ['nullable', 'date_format:H:i'],
            'available_time_end' => ['nullable', 'date_format:H:i', 'after:available_time_start'],
            'timezone' => ['nullable', 'string', 'max:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Create user
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // If seller, create seller profile
        if ($request->role === 'seller') {
            Seller::create([
                'user_id' => $user->id,
                'address' => $request->address,
                'city' => $request->city,
                'country' => $request->country,
                'phone' => $request->phone,
                'software_expertise' => $request->software_expertise,
                'experience' => $request->experience,
                'available_time_start' => $request->available_time_start,
                'available_time_end' => $request->available_time_end,
                'timezone' => $request->timezone ?? 'UTC',
                'hourly_rate' => $request->hourly_rate,
            ]);
        }

        // Log in the user
        Auth::login($user);

        return redirect()->intended($this->redirectPath());
    }

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check for admin credentials
            if ($request->email === 'admin' && $request->password === '123456') {
                $user = User::where('email', 'admin@admin.com')->first();
                if (!$user) {
                    // Create admin user if doesn't exist
                    $user = User::create([
                        'first_name' => 'Admin',
                        'last_name' => 'User',
                        'email' => 'admin@admin.com',
                        'password' => Hash::make('123456'),
                        'role' => 'admin',
                        'is_verified' => true,
                    ]);
                }
                Auth::login($user);
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended($this->redirectPath());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Get the post-login redirect path.
     */
    protected function redirectPath()
    {
        if (Auth::user()->isAdmin()) {
            return route('admin.dashboard');
        } elseif (Auth::user()->isSeller()) {
            return route('seller.dashboard');
        } else {
            return route('home');
        }
    }
}

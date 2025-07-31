<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function index(): View
    {
        return view('auth.login');
    }

    /**
     * Show the registration form.
     */
    public function registration(): View
    {
        return view('auth.registration');
    }

    /**
     * Handle login form submission.
     */
    public function postLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            return redirect()->intended('dashboard')
                ->withSuccess('You have successfully logged in');
        }

        return redirect('login')->withErrors(['login' => 'Oops! Invalid credentials.']);
    }

    /**
     * Handle registration form submission.
     */
    public function postRegistration(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $data = $request->all();
        $user = $this->create($data);

        Auth::login($user);

        return redirect('dashboard')->withSuccess('Great! You have successfully logged in');
    }

    /**
     * Display dashboard view for authenticated users.
     */
    public function dashboard(): RedirectResponse|View
    {
        if (Auth::check()) {
            return view('dashboard');
        }

        return redirect('login')->withErrors(['access' => 'Oops! You do not have access']);
    }

    /**
     * Create a new user instance.
     */
    protected function create(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Log the user out and redirect to login.
     */
    public function logout(): RedirectResponse
    {
        Session::flush();
        Auth::logout();

        return redirect('login');
    }
}
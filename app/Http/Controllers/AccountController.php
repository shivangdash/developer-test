<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Display my account page
     */
    public function index(): Response
    {
        return response()->view('page.account');
    }

    /**
     * Login user in to the system
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (!Auth::attempt($credentials)) {
            return redirect()
                ->route('index')
                ->withInput($request->only('email'))
                ->with('error', 'Password or e-mail is incorrect!');
        }

        $request->session()->regenerate();

        return redirect()->route('success');
    }

    /**
     * Logout user from the system
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('index');
    }

    /**
     * Register user in the system
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'subscribed' => $request->boolean('subscribed'),
        ]);

        return redirect()
            ->route('index')
            ->with('success', 'User registered successfully!');
    }

    /**
     * Display a success message for logged-in users
     */
    public function success(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('index');
        }

        $user = Auth::user();

        return view('page.success')->with([
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
        ]);
    }
}
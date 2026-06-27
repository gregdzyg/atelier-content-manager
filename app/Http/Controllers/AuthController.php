<?php

namespace App\Http\Controllers;

use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    private array $messages = [
            'name.required' => 'Imię i nazwisko jest wymagane.',
            'email.required' => 'Adres e-mail jest wymagany.',
            'email.email' => 'Podaj poprawny adres e-mail.',
            'email.unique' => 'Konto z tym adresem e-mail już istnieje.',
            'password.required' => 'Hasło jest wymagane.',
            'password.min' => 'Hasło musi mieć co najmniej 8 znaków.',
            'password.confirmed' => 'Hasła nie są takie same.',
            'admin_code.required' => 'Kod administratora jest wymagany.',
            'admin_code.in' => 'Kod administratora jest nieprawidłowy.',
        ];

    public function __construct(private AuthService $authService)
    {
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'admin_code' => [
                'required',
                Rule::in([config('app.admin_registration_code')]),
            ],
        ], $this->messages);

        $this->authService->register($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Konto administratora zostało utworzone.');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], $this->messages);

        if ($this->authService->login($credentials, $request)) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Nieprawidłowy adres e-mail lub hasło.',
        ]);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return redirect()->route('login')->with('success', 'Zostałeś wylogowany.');
    }
}

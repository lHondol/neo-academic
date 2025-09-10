<?php

namespace App\Http\Controllers\Auth;

use App\Facades\ResponseHelperFacade;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    )
    {
    }

    public function signInForm(): \Inertia\Response
    {
        return Inertia::render('auth/sign-in', []);
    }

    public function signIn(LoginRequest $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validated();

        try {
            $data = $this->authService->signIn(
                username: $validated["username"],
                password: $validated["password"],
            );
        } catch (\Exception $exception) {
            return redirect()->back()
                ->withInput($request->only('username'))
                ->withErrors([$exception->getMessage()]);
        }

        if (!$data) {
            // Redirect back to login page with Inertia error
            return redirect()->back()
                ->withInput($request->only('username'))
                ->withErrors(['Sign In failed, wrong credentials.']);
        }

        // Optionally, store user session
        session(['user' => $data]);

        // Redirect to welcome page with Inertia flash message
        return redirect()->route('home')->with('success', 'Sign In successful.');
    }

    public function signOut(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->authService->signOut();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('sign-in.form');
    }
}

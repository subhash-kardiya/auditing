<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class AuthDemoController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, string $role): RedirectResponse
    {
        $role = strtolower($role);

        if (!in_array($role, ['admin', 'teacher'], true)) {
            abort(404);
        }

        $user = User::where('role', $role)->firstOrFail();
        Auth::login($user);

        // Log::info('User login thayo');
        // dd($user);
        
        return $role === 'admin'
            ? redirect()->route('admin.panel')
            : redirect()->route('teacher.panel');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();

        return redirect()->route('login');
    }
}

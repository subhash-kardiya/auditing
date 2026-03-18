<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function history(User $user)
    {
        $audits = $user->audits()->with('user')->latest()->get();

        return view('users.history', compact('user', 'audits'));
    }
}

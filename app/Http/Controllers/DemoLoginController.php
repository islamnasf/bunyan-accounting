<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    public function __invoke(Request $request, string $role = 'admin')
    {
        if (! config('bunyan.demo_login')) {
            abort(404);
        }

        $user = User::where('role', $role)->first();
        if (! $user) {
            abort(404);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}

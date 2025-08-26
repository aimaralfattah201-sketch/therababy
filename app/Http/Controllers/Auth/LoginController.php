<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    protected function redirectTo()
    {
       $user = Auth::user();

if ($user->role === 'admin') {
    return redirect()->route('admin.dashboard');
}

return redirect()->route('user.dashboard'); // Redirect to user dashboard if not admin

        // Default redirect
        return '/login';
    }

    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    // }
}

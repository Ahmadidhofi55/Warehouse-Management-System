<?php

namespace App\Http\Controllers\Auth;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        $redirectPaths = [
            'administrator' => '/admin/dashboard',
            'manager'       => '/manager/dashboard',
            'staff'         => '/home',
        ];
        $path = $redirectPaths[$user->role] ?? $this->redirectTo;
         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Login ' ,
        ]);
        return redirect($path);
    }
}

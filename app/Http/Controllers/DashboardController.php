<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guard = 'admin';

        if (!$user) {
            if (Auth::guard('clinic')->check()) {
                $user = Auth::guard('clinic')->user();
                $guard = 'clinic';
            } elseif (Auth::guard('technician')->check()) {
                $user = Auth::guard('technician')->user();
                $guard = 'technician';
            } elseif (Auth::guard('rider')->check()) {
                $user = Auth::guard('rider')->user();
                $guard = 'rider';
            } else {
                abort(403, 'Unauthorized');
            }
        }

        return view('dashboard.index', [
            'user' => $user,
            'role' => ucfirst($guard),
        ]);
    }
}

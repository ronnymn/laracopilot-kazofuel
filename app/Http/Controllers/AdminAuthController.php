<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminUsers = [
        [
            'email' => 'admin@bedrift.no',
            'password' => 'admin123',
            'name' => 'Hovedadministrator',
            'role' => 'Administrator'
        ],
        [
            'email' => 'leder@bedrift.no',
            'password' => 'leder123',
            'name' => 'Avdelingsleder',
            'role' => 'Leder'
        ],
        [
            'email' => 'hr@bedrift.no',
            'password' => 'hr123',
            'name' => 'HR-ansvarlig',
            'role' => 'HR'
        ]
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', ['adminUsers' => $this->adminUsers]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminUsers as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Ugyldig påloggingsinformasjon']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}
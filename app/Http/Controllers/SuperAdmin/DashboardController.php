<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('SuperAdmin/Dashboard', [
            'stats' => [
                'total_users' => User::where('role', '!=', 'superadmin')->count(),
                'active_users' => User::where('role', '!=', 'superadmin')->where('is_active', true)->count(),
                'total_divisions' => Division::count(),
                'pending_password_resets' => User::where('must_change_pass', true)->count(),
            ],
        ]);
    }
}
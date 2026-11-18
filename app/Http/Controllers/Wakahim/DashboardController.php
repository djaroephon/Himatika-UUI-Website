<?php

namespace App\Http\Controllers\Wakahim;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\WorkProgram;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Wakahim/Dashboard', [
            'divisions' => Division::withCount(['users', 'workPrograms'])->get(),
            'pendingPrograms' => WorkProgram::with(['division:id,name', 'pic:id,name'])->where('status', 'pending')->latest()->get(),
        ]);
    }
}
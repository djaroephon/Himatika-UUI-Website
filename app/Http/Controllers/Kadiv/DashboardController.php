<?php

namespace App\Http\Controllers\Kadiv;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkProgram;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $divisionId = $request->user()->division_id;

        return Inertia::render('Kadiv/Dashboard', [
            'programs' => WorkProgram::with(['approver:id,name', 'tasks.assignee:id,name'])
                ->where('division_id', $divisionId)
                ->latest()
                ->get(),
            'divisionMembers' => User::where('division_id', $divisionId)
                ->where('role', 'anggota')
                ->where('is_active', true)
                ->select('id', 'name', 'nim', 'jabatan_detail')
                ->get(),
        ]);
    }
}
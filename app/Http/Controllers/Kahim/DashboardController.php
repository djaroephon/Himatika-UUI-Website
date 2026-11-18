<?php

namespace App\Http\Controllers\Kahim;

use App\Http\Controllers\Controller;
use App\Models\Finance;
use App\Models\SuggestionBox;
use App\Models\WorkProgram;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $pemasukan = Finance::where('type', 'pemasukan')->sum('amount');
        $pengeluaran = Finance::where('type', 'pengeluaran')->sum('amount');

        return Inertia::render('Kahim/Dashboard', [
            'saldoKas' => $pemasukan - $pengeluaran,
            'pendingPrograms' => WorkProgram::with(['division:id,name', 'pic:id,name'])->where('status', 'pending')->latest()->get(),
            'allPrograms' => WorkProgram::with(['division:id,name', 'approver:id,name,role'])->latest()->get(),
            'unreadSuggestions' => SuggestionBox::where('is_read', false)->count(),
        ]);
    }
}
<?php

namespace App\Http\Controllers\Sekben;

use App\Http\Controllers\Controller;
use App\Models\CashDue;
use App\Models\Document;
use App\Models\Finance;
use App\Models\Meeting;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $pemasukan = Finance::where('type', 'pemasukan')->sum('amount');
        $pengeluaran = Finance::where('type', 'pengeluaran')->sum('amount');

        return Inertia::render('Sekben/Dashboard', [
            'saldo' => $pemasukan - $pengeluaran,
            'unpaidDuesCount' => CashDue::where('status', 'belum_lunas')->count(),
            'totalDocuments' => Document::count(),
            'recentMeetings' => Meeting::latest('meeting_date')->take(5)->get(),
        ]);
    }
}
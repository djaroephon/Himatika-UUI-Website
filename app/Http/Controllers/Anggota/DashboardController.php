<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $roleOrderSql = "CASE role
            WHEN 'kahim' THEN 1
            WHEN 'wakahim' THEN 2
            WHEN 'sekretaris' THEN 3
            WHEN 'bendahara' THEN 4
            WHEN 'kadiv' THEN 5
            ELSE 6 END";

        $divisions = Division::with(['users' => function ($query) use ($roleOrderSql) {
            $query->where('is_active', true)
                ->where('is_public', true)
                ->select('id', 'division_id', 'name', 'nim', 'role', 'jabatan_detail', 'angkatan', 'avatar')
                ->orderByRaw($roleOrderSql);
        }])->get();

        $coreLeaders = User::where('is_active', true)
            ->where('is_public', true)
            ->whereIn('role', ['kahim', 'wakahim', 'sekretaris', 'bendahara'])
            ->select('id', 'division_id', 'name', 'nim', 'role', 'jabatan_detail', 'angkatan', 'avatar')
            ->orderByRaw($roleOrderSql)
            ->get();

        return Inertia::render('Welcome', [
            'divisions' => $divisions,
            'coreLeaders' => $coreLeaders,
            'posts' => Post::where('is_published', true)->latest()->take(6)->get(),
            'events' => Event::latest('event_date')->take(6)->get(),
            'galleries' => Gallery::latest()->take(8)->get(),
            'answeredSuggestions' => SuggestionBox::whereNotNull('reply')->latest()->take(5)->get(),
        ]);
    }
}
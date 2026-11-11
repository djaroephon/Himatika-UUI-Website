<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Program;
use App\Models\ProgramReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProgramController extends Controller
{
    /**
     * Tampilkan daftar proker sesuai role user.
     */
    public function index()
    {
        $user = auth()->user();
        $query = Program::with(['submitter:id,name,division', 'reviews.reviewer:id,name']);

        // Kadiv & Anggota hanya bisa melihat proker divisi mereka sendiri
        if (in_array($user->role, ['kadiv', 'anggota'])) {
            $query->where('division', $user->division);
        }

        $programs = $query->latest()->paginate(10);

        return Inertia::render('Programs/Index', [
            'programs' => $programs,
        ]);
    }

    /**
     * Kadiv: Buat Draft Proker Baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'target_date'   => 'nullable|date',
            'budget'        => 'nullable|numeric|min:0',
            'proposal_file' => 'nullable|file|mimes:pdf|max:5120', // Maksimal 5MB PDF
        ]);

        $filePath = null;
        if ($request->hasFile('proposal_file')) {
            // Disimpan privat di storage/app/private/proposals
            $filePath = $request->file('proposal_file')->store('proposals', 'local');
        }

        Program::create([
            'title'         => $request->title,
            'division'      => auth()->user()->division ?? 'General',
            'description'   => $request->description,
            'target_date'   => $request->target_date,
            'budget'        => $request->budget ?? 0,
            'proposal_file' => $filePath,
            'status'        => 'draft',
            'submitted_by'  => auth()->id(),
        ]);

        return redirect()->back()->with('message', 'Draft program kerja berhasil dibuat!');
    }

    /**
     * Kadiv: Ajukan Proker ke Sekretaris.
     */
    public function submit(Program $program)
    {
        $program->update(['status' => 'diajukan']);

        return redirect()->back()->with('message', 'Proker berhasil diajukan ke Sekretaris!');
    }

    /**
     * Sekretaris: Review Kelengkapan (Approve / Revisi).
     */
    public function reviewSekretaris(Request $request, Program $program)
    {
        $request->validate([
            'decision' => 'required|in:approve,revise',
            'note'     => 'nullable|string',
        ]);

        $status = ($request->decision === 'approve') ? 'disetujui_sekretaris' : 'revisi_sekretaris';

        $program->update(['status' => $status]);

        ProgramReview::create([
            'program_id'  => $program->id,
            'reviewer_id' => auth()->id(),
            'stage'       => 'sekretaris',
            'decision'    => $request->decision,
            'note'        => $request->note,
        ]);

        return redirect()->back()->with('message', 'Review Sekretaris berhasil disimpan!');
    }

    /**
     * Kahim: Persetujuan Akhir & Publikasi ke Agenda Web Publik.
     */
    public function reviewKahim(Request $request, Program $program)
    {
        $request->validate([
            'decision' => 'required|in:approve,revise',
            'note'     => 'nullable|string',
        ]);

        if ($request->decision === 'approve') {
            $program->update(['status' => 'dipublikasi']);

            // Otomatis buat event publik saat disetujui Kahim
            Event::create([
                'title'       => $program->title,
                'description' => $program->description,
                'event_date'  => $program->target_date ?? now(),
                'location'    => 'HIMATIKA UUI',
                'status'      => 'upcoming',
                'created_by'  => auth()->id(),
            ]);
        } else {
            $program->update(['status' => 'revisi_kahim']);
        }

        ProgramReview::create([
            'program_id'  => $program->id,
            'reviewer_id' => auth()->id(),
            'stage'       => 'kahim',
            'decision'    => $request->decision,
            'note'        => $request->note,
        ]);

        return redirect()->back()->with('message', 'Persetujuan Kahim berhasil disimpan dan dipublikasikan!');
    }

    /**
     * Download Berkas Proposal PDF (Keamanan Akses File Privat).
     */
    public function downloadProposal(Program $program)
    {
        if (! $program->proposal_file || ! Storage::disk('local')->exists($program->proposal_file)) {
            abort(404, 'File proposal tidak ditemukan.');
        }

        return Storage::disk('local')->download($program->proposal_file);
    }
}
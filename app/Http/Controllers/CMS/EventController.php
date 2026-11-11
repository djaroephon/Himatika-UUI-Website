<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Events/Index', [
            'events' => Event::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Events/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required',
            'location'    => 'required|string|max:255',
            'status'      => 'nullable|string|max:50',
        ]);

        // Auto-generate slug, format tanggal, & sertakan ID pembuat
        $validated['slug']       = Str::slug($validated['title']);
        $validated['event_date'] = str_replace('T', ' ', $validated['event_date']);
        $validated['status']     = $validated['status'] ?? 'upcoming';
        $validated['created_by'] = auth()->id();

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('message', 'Agenda / Event berhasil ditambahkan!');
    }

    public function edit(Event $event)
    {
        return Inertia::render('Admin/Events/Edit', [
            'event' => $event
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required',
            'location'    => 'required|string|max:255',
            'status'      => 'nullable|string|max:50',
        ]);

        $validated['slug']       = Str::slug($validated['title']);
        $validated['event_date'] = str_replace('T', ' ', $validated['event_date']);

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('message', 'Agenda / Event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('message', 'Agenda / Event berhasil dihapus!');
    }
}
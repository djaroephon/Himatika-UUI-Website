<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class GalleryController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Galleries/Index', [
            'galleries' => Gallery::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Galleries/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'activity_name' => 'nullable|string|max:255',
            'activity_date' => 'nullable|date',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120', 
        ]);

        $imagePath = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'title' => $validated['title'],
            'activity_name' => $validated['activity_name'],
            'activity_date' => $validated['activity_date'],
            'image_path' => $imagePath,
            'uploaded_by' => auth()->id(), 
        ]);

        return redirect()->route('admin.galleries.index')->with('message', 'Foto berhasil diunggah!');
    }

    // ==========================================
    // 1. FITUR EDIT: Buat nampilin form editnya
    // ==========================================
    public function edit(Gallery $gallery)
    {
        return Inertia::render('Admin/Galleries/Edit', [
            'gallery' => $gallery
        ]);
    }

    // ==========================================
    // 2. FITUR UPDATE: Buat nyimpen editan barunya
    // ==========================================
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'activity_name' => 'nullable|string|max:255',
            'activity_date' => 'nullable|date',
            // Gambar gak required pas update (boleh kosong kalau gak mau ganti foto)
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $gallery->title = $validated['title'];
        $gallery->activity_name = $validated['activity_name'];
        $gallery->activity_date = $validated['activity_date'] ?? $gallery->activity_date;

        // Kalau user nge-upload gambar baru, hapus yang lama, masukin yang baru
        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $gallery->image_path = $request->file('image')->store('galleries', 'public');
        }

        $gallery->save();

        return redirect()->route('admin.galleries.index')->with('message', 'Data galeri berhasil diedit!');
    }

    public function destroy(Gallery $gallery)
    {
        // Hapus file fisik dari storage
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        
        // Hapus data dari database
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('message', 'Foto berhasil diproses, lek!');
    }
}
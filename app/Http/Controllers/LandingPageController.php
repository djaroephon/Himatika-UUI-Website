<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Models\News;
use App\Models\Event; // Pastikan ini model event/agenda lu
use App\Models\Gallery;

class LandingPageController extends Controller
{
    public function index()
    {
        
        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            
            // Ini 3 baris kunci biar data di database nyambung ke 300 baris file Vue lu
            'news' => News::latest()->take(3)->get(),
            'events' => Event::latest()->take(4)->get(),
            'galleries' => Gallery::latest()->take(8)->get(),
        ]);
    }
}
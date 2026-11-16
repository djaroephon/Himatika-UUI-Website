<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Models\News;
use App\Models\Event;
use App\Models\Gallery;

class LandingPageController extends Controller
{
    public function index()
    {
        return Inertia::render('Welcome', [
            'canLogin'    => Route::has('login'),
            'canRegister' => false,
            'news'        => News::latest()->take(3)->get(),
            'events'      => Event::latest()->take(4)->get(),
            'galleries'   => Gallery::latest()->take(8)->get(),
        ]);
    }
}
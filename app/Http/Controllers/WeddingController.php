<?php

namespace App\Http\Controllers;

use App\Models\Wedding;
use Illuminate\Http\Request;

class WeddingController extends Controller
{
    public function show(string $slug)
    {
        $wedding = Wedding::with([
            'events',
            'galleries',
            'loveStories',
            'weddingGifts',
        ])->where('slug', $slug)->firstOrFail();

        return view('wedding.show', compact('wedding'));
    }
};
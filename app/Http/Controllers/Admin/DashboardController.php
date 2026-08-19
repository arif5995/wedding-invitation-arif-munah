<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wedding;
use App\Models\Wish;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'weddings' => Wedding::count(),
            'wishes' => Wish::count(),
            'pending_wishes' => Wish::where('attendance', 'ragu')->count(),
            'attending' => Wish::where('attendance', 'hadir')->count(),
        ];

        $recentWishes = Wish::with('wedding')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentWishes'));
    }
}
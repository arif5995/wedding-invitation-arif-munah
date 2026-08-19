<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wish;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function index(Request $request)
    {
        $query = Wish::with('wedding')->latest();

        if ($request->filled('attendance')) {
            $query->where('attendance', $request->attendance);
        }

        if ($request->filled('search')) {
            $query->where('guest_name', 'like', '%' . $request->search . '%');
        }

        $wishes = $query->paginate(20)->withQueryString();

        return view('admin.wishes.index', compact('wishes'));
    }

    public function destroy(Wish $wish)
    {
        $wish->delete();

        return redirect()->route('admin.wishes.index')
            ->with('success', 'Ucapan berhasil dihapus.');
    }
}
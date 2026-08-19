<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wedding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WeddingController extends Controller
{
    public function index()
    {
        $weddings = Wedding::latest()->paginate(10);
        return view('admin.weddings.index', compact('weddings'));
    }

    public function create()
    {
        return view('admin.weddings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:weddings,slug|alpha_dash',
            'groom_name' => 'required|string|max:255',
            'bride_name' => 'required|string|max:255',
            'groom_parents' => 'nullable|string',
            'bride_parents' => 'nullable|string',
            'wedding_date' => 'required|date',
            'cover_image' => 'nullable|url',
            'hero_image' => 'nullable|url',
            'description' => 'nullable|string',
            'music_url' => 'nullable|url',
        ]);

        Wedding::create($validated);

        return redirect()->route('admin.weddings.index')
            ->with('success', 'Undangan berhasil dibuat.');
    }

    public function edit(Wedding $wedding)
    {
        return view('admin.weddings.edit', compact('wedding'));
    }

    public function update(Request $request, Wedding $wedding)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:weddings,slug,' . $wedding->id . '|alpha_dash',
            'groom_name' => 'required|string|max:255',
            'bride_name' => 'required|string|max:255',
            'groom_parents' => 'nullable|string',
            'bride_parents' => 'nullable|string',
            'wedding_date' => 'required|date',
            'cover_image' => 'nullable|url',
            'hero_image' => 'nullable|url',
            'description' => 'nullable|string',
            'music_url' => 'nullable|url',
        ]);

        $wedding->update($validated);

        return redirect()->route('admin.weddings.index')
            ->with('success', 'Undangan berhasil diperbarui.');
    }

    public function destroy(Wedding $wedding)
    {
        $wedding->delete();

        return redirect()->route('admin.weddings.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }
}
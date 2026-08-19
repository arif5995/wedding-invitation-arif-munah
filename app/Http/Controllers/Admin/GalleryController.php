<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Wedding;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Wedding $wedding)
    {
        $galleries = $wedding->galleries()->orderBy('sort_order')->paginate(12);
        return view('admin.galleries.index', compact('wedding', 'galleries'));
    }

    public function create(Wedding $wedding)
    {
        return view('admin.galleries.create', compact('wedding'));
    }

    public function store(Request $request, Wedding $wedding)
    {
        $validated = $request->validate([
            'image_url' => 'required|url',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['wedding_id'] = $wedding->id;
        Gallery::create($validated);

        return redirect()->route('admin.weddings.galleries.index', $wedding)
            ->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Wedding $wedding, Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('wedding', 'gallery'));
    }

    public function update(Request $request, Wedding $wedding, Gallery $gallery)
    {
        $validated = $request->validate([
            'image_url' => 'required|url',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $gallery->update($validated);

        return redirect()->route('admin.weddings.galleries.index', $wedding)
            ->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Wedding $wedding, Gallery $gallery)
    {
        $gallery->delete();

        return redirect()->route('admin.weddings.galleries.index', $wedding)
            ->with('success', 'Foto berhasil dihapus.');
    }
}
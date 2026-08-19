<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoveStory;
use App\Models\Wedding;
use Illuminate\Http\Request;

class LoveStoryController extends Controller
{
    public function index(Wedding $wedding)
    {
        $stories = $wedding->loveStories()->orderBy('sort_order')->paginate(10);
        return view('admin.stories.index', compact('wedding', 'stories'));
    }

    public function create(Wedding $wedding)
    {
        return view('admin.stories.create', compact('wedding'));
    }

    public function store(Request $request, Wedding $wedding)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'image_url' => 'nullable|url',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['wedding_id'] = $wedding->id;
        LoveStory::create($validated);

        return redirect()->route('admin.weddings.stories.index', $wedding)
            ->with('success', 'Cerita berhasil ditambahkan.');
    }

    public function edit(Wedding $wedding, LoveStory $story)
    {
        return view('admin.stories.edit', compact('wedding', 'story'));
    }

    public function update(Request $request, Wedding $wedding, LoveStory $story)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'image_url' => 'nullable|url',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $story->update($validated);

        return redirect()->route('admin.weddings.stories.index', $wedding)
            ->with('success', 'Cerita berhasil diperbarui.');
    }

    public function destroy(Wedding $wedding, LoveStory $story)
    {
        $story->delete();

        return redirect()->route('admin.weddings.stories.index', $wedding)
            ->with('success', 'Cerita berhasil dihapus.');
    }
}
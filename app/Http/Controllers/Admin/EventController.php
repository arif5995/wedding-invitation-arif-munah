<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Wedding;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Wedding $wedding)
    {
        $events = $wedding->events()->orderBy('sort_order')->paginate(10);
        return view('admin.events.index', compact('wedding', 'events'));
    }

    public function create(Wedding $wedding)
    {
        return view('admin.events.create', compact('wedding'));
    }

    public function store(Request $request, Wedding $wedding)
    {
        $validated = $request->validate([
            'type' => 'required|in:akad,resepsi',
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'venue' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'maps_url' => 'nullable|url',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['wedding_id'] = $wedding->id;
        Event::create($validated);

        return redirect()->route('admin.weddings.events.index', $wedding)
            ->with('success', 'Acara berhasil ditambahkan.');
    }

    public function edit(Wedding $wedding, Event $event)
    {
        return view('admin.events.edit', compact('wedding', 'event'));
    }

    public function update(Request $request, Wedding $wedding, Event $event)
    {
        $validated = $request->validate([
            'type' => 'required|in:akad,resepsi',
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'venue' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'maps_url' => 'nullable|url',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $event->update($validated);

        return redirect()->route('admin.weddings.events.index', $wedding)
            ->with('success', 'Acara berhasil diperbarui.');
    }

    public function destroy(Wedding $wedding, Event $event)
    {
        $event->delete();

        return redirect()->route('admin.weddings.events.index', $wedding)
            ->with('success', 'Acara berhasil dihapus.');
    }
}
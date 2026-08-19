<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wedding;
use App\Models\WeddingGift;
use Illuminate\Http\Request;

class WeddingGiftController extends Controller
{
    public function index(Wedding $wedding)
    {
        $gifts = $wedding->weddingGifts()->orderBy('sort_order')->paginate(10);
        return view('admin.gifts.index', compact('wedding', 'gifts'));
    }

    public function create(Wedding $wedding)
    {
        return view('admin.gifts.create', compact('wedding'));
    }

    public function store(Request $request, Wedding $wedding)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'type' => 'required|in:bank,ewallet',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['wedding_id'] = $wedding->id;
        WeddingGift::create($validated);

        return redirect()->route('admin.weddings.gifts.index', $wedding)
            ->with('success', 'Hadiah berhasil ditambahkan.');
    }

    public function edit(Wedding $wedding, WeddingGift $gift)
    {
        return view('admin.gifts.edit', compact('wedding', 'gift'));
    }

    public function update(Request $request, Wedding $wedding, WeddingGift $gift)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'type' => 'required|in:bank,ewallet',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $gift->update($validated);

        return redirect()->route('admin.weddings.gifts.index', $wedding)
            ->with('success', 'Hadiah berhasil diperbarui.');
    }

    public function destroy(Wedding $wedding, WeddingGift $gift)
    {
        $gift->delete();

        return redirect()->route('admin.weddings.gifts.index', $wedding)
            ->with('success', 'Hadiah berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Wish;
use App\Models\Wedding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WishController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $wedding = Wedding::where('slug', $slug)->firstOrFail();

        $perPage = $request->get('per_page', 10);
        $wishes = $wedding->wishes()
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'data' => $wishes->items(),
            'current_page' => $wishes->currentPage(),
            'last_page' => $wishes->lastPage(),
            'per_page' => $wishes->perPage(),
            'total' => $wishes->total(),
        ]);
    }

    public function store(Request $request, string $slug)
    {
        $wedding = Wedding::where('slug', $slug)->firstOrFail();

        // Manually parse JSON if request is JSON
        $data = $request->all();
        \Log::info('Before JSON parse - Request all: ' . json_encode($data));
        \Log::info('Request isJson: ' . ($request->isJson() ? 'true' : 'false'));
        \Log::info('Request content: ' . $request->getContent());
        
        if ($request->isJson() && empty($data)) {
            $data = json_decode($request->getContent(), true) ?? [];
        }
        
        \Log::info('After JSON parse - Data: ' . json_encode($data));

        $validator = Validator::make($data, [
            'guest_name' => 'required|string|max:100',
            'attendance' => 'required|in:hadir,tidak_hadir,ragu',
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $wish = Wish::create([
            'wedding_id' => $wedding->id,
            'guest_name' => $data['guest_name'],
            'attendance' => $data['attendance'],
            'message' => $data['message'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas ucapan dan doa Anda ❤️',
            'data' => $wish,
        ], 201);
    }
};
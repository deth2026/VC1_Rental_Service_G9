<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\History;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        return response()->json(History::with(['user', 'shop', 'booking'])->get());
    }

    public function store(Request $request)
    {
        $history = History::create($request->validate([
            'user_id' => 'required|exists:users,id',
            'shop_id' => 'nullable|exists:shops,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'rating' => 'nullable|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]));

        return response()->json($history, 201);
    }

    public function show(History $history)
    {
        return response()->json($history->load(['user', 'shop', 'booking']));
    }

    public function update(Request $request, History $history)
    {
        $history->update($request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'shop_id' => 'nullable|exists:shops,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'rating' => 'nullable|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]));

        return response()->json($history);
    }

    public function destroy(History $history)
    {
        $history->delete();

        return response()->json(['message' => 'History deleted successfully']);
    }
}

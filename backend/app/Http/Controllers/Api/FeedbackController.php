<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        return response()->json(Feedback::with(['user', 'shop', 'booking'])->get());
    }

    public function store(Request $request)
    {
        $feedback = Feedback::create($request->validate([
            'user_id' => 'required|exists:users,id',
            'shop_id' => 'nullable|exists:shops,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'status' => 'nullable|in:pending,reviewed,replied',
        ]));

        return response()->json($feedback, 201);
    }

    public function show(Feedback $feedback)
    {
        return response()->json($feedback->load(['user', 'shop', 'booking']));
    }

    public function update(Request $request, Feedback $feedback)
    {
        $feedback->update($request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'shop_id' => 'nullable|exists:shops,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'subject' => 'sometimes|string|max:255',
            'message' => 'sometimes|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'status' => 'sometimes|in:pending,reviewed,replied',
            'admin_reply' => 'nullable|string',
        ]));

        return response()->json($feedback);
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return response()->json(['message' => 'Feedback deleted successfully']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(Booking::with(['user', 'vehicle', 'coupon'])->get());
    }

    public function store(Request $request)
    {
        $booking = Booking::create($request->validate([
            'user_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'coupon_id' => 'nullable|exists:coupons,id',
            'start_date' => 'required|date',
            'total_days' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
            'deposit_amount' => 'nullable|numeric',
            'deposit_status' => 'nullable|in:pending,paid,refunded',
            'status' => 'nullable|in:pending,confirmed,cancelled,completed',
        ]));

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'status' => $booking->status ?? 'pending',
            'changed_at' => now(),
        ]);

        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        return response()->json($booking->load(['user', 'vehicle', 'coupon', 'statusLogs', 'payments']));
    }

    public function update(Request $request, Booking $booking)
    {
        $oldStatus = $booking->status;
        
        $booking->update($request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'vehicle_id' => 'sometimes|exists:vehicles,id',
            'coupon_id' => 'nullable|exists:coupons,id',
            'start_date' => 'sometimes|date',
            'total_days' => 'sometimes|integer|min:1',
            'total_price' => 'sometimes|numeric',
            'deposit_amount' => 'nullable|numeric',
            'deposit_status' => 'sometimes|in:pending,paid,refunded',
            'status' => 'sometimes|in:pending,confirmed,cancelled,completed',
        ]));

        if ($request->has('status') && $request->status !== $oldStatus) {
            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'status' => $request->status,
                'changed_at' => now(),
            ]);
        }

        return response()->json($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return response()->json(['message' => 'Booking deleted successfully']);
    }
}

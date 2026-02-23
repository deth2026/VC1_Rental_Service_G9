<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;

class LoyaltyPointController extends Controller
{
    public function index()
    {
        return response()->json(LoyaltyPoint::with(['user'])->get());
    }

    public function store(Request $request)
    {
        $loyaltyPoint = LoyaltyPoint::create($request->validate([
            'user_id' => 'required|exists:users,id',
            'points' => 'required|integer',
        ]));

        return response()->json($loyaltyPoint, 201);
    }

    public function show(LoyaltyPoint $loyaltyPoint)
    {
        return response()->json($loyaltyPoint->load(['user']));
    }

    public function update(Request $request, LoyaltyPoint $loyaltyPoint)
    {
        $loyaltyPoint->update($request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'points' => 'sometimes|integer',
        ]));

        return response()->json($loyaltyPoint);
    }

    public function destroy(LoyaltyPoint $loyaltyPoint)
    {
        $loyaltyPoint->delete();

        return response()->json(['message' => 'Loyalty point deleted successfully']);
    }
}

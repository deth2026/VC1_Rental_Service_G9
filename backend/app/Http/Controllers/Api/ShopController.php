<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        return response()->json(Shop::with(['owner', 'city'])->get());
    }

    public function store(Request $request)
    {
        $shop = Shop::create($request->validate([
            'owner_id' => 'required|exists:users,id',
            'city_id' => 'required|exists:cities,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:active,inactive',
        ]));

        return response()->json($shop, 201);
    }

    public function show(Shop $shop)
    {
        return response()->json($shop->load(['owner', 'city', 'vehicles']));
    }

    public function update(Request $request, Shop $shop)
    {
        $shop->update($request->validate([
            'owner_id' => 'sometimes|exists:users,id',
            'city_id' => 'sometimes|exists:cities,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'address' => 'sometimes|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'sometimes|in:active,inactive',
        ]));

        return response()->json($shop);
    }

    public function destroy(Shop $shop)
    {
        $shop->delete();

        return response()->json(['message' => 'Shop deleted successfully']);
    }
}

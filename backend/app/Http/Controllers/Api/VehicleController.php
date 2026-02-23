<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        return response()->json(Vehicle::with(['shop', 'category'])->get());
    }

    public function store(Request $request)
    {
        $vehicle = Vehicle::create($request->validate([
            'shop_id' => 'required|exists:shops,id',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer',
            'price_per_day' => 'required|numeric',
            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'transmission' => 'required|in:manual,automatic',
            'status' => 'required|in:available,booked,maintenance,unavailable',
            'image_url' => 'nullable|string',
        ]));

        return response()->json($vehicle, 201);
    }

    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle->load(['shop', 'category']));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $vehicle->update($request->validate([
            'shop_id' => 'sometimes|exists:shops,id',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'sometimes|string|max:255',
            'brand' => 'sometimes|string|max:255',
            'model' => 'sometimes|string|max:255',
            'year' => 'sometimes|integer',
            'price_per_day' => 'sometimes|numeric',
            'fuel_type' => 'sometimes|in:petrol,diesel,electric,hybrid',
            'transmission' => 'sometimes|in:manual,automatic',
            'status' => 'sometimes|in:available,booked,maintenance,unavailable',
            'image_url' => 'nullable|string',
        ]));

        return response()->json($vehicle);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return response()->json(['message' => 'Vehicle deleted successfully']);
    }
}

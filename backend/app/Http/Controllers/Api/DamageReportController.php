<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DamageReport;
use Illuminate\Http\Request;

class DamageReportController extends Controller
{
    public function index()
    {
        return response()->json(DamageReport::with(['booking'])->get());
    }

    public function store(Request $request)
    {
        $damageReport = DamageReport::create($request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'description' => 'required|string',
            'image_url' => 'nullable|string',
            'repair_cost' => 'nullable|numeric',
        ]));

        return response()->json($damageReport, 201);
    }

    public function show(DamageReport $damageReport)
    {
        return response()->json($damageReport->load(['booking']));
    }

    public function update(Request $request, DamageReport $damageReport)
    {
        $damageReport->update($request->validate([
            'booking_id' => 'sometimes|exists:bookings,id',
            'description' => 'sometimes|string',
            'image_url' => 'nullable|string',
            'repair_cost' => 'nullable|numeric',
        ]));

        return response()->json($damageReport);
    }

    public function destroy(DamageReport $damageReport)
    {
        $damageReport->delete();

        return response()->json(['message' => 'Damage report deleted successfully']);
    }
}

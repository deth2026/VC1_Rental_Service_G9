<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(Payment::with(['booking'])->get());
    }

    public function store(Request $request)
    {
        $payment = Payment::create($request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'transaction_id' => 'required|string|unique:payments,transaction_id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|in:cash,credit_card,debit_card,online,bank_transfer',
            'payment_status' => 'nullable|in:pending,completed,failed,refunded',
            'paid_at' => 'nullable|date',
        ]));

        return response()->json($payment, 201);
    }

    public function show(Payment $payment)
    {
        return response()->json($payment->load(['booking']));
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update($request->validate([
            'booking_id' => 'sometimes|exists:bookings,id',
            'transaction_id' => 'sometimes|string|unique:payments,transaction_id,' . $payment->id,
            'amount' => 'sometimes|numeric',
            'payment_method' => 'sometimes|in:cash,credit_card,debit_card,online,bank_transfer',
            'payment_status' => 'sometimes|in:pending,completed,failed,refunded',
            'paid_at' => 'nullable|date',
        ]));

        return response()->json($payment);
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return response()->json(['message' => 'Payment deleted successfully']);
    }
}

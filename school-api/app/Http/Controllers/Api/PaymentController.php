<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Payment::with('student', 'fee');
        if ($request->studentId) {
            $query->where('student_id', $request->studentId);
        }
        if ($request->feeId) {
            $query->where('fee_id', $request->feeId);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $payments = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => PaymentResource::collection($payments->items()),
            'total' => $payments->total(),
            'page' => $payments->currentPage(),
            'perPage' => $payments->perPage(),
            'totalPages' => $payments->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $payment = Payment::with('student', 'fee')->findOrFail($id);
        return response()->json(['data' => new PaymentResource($payment), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'studentId' => 'required|exists:students,id',
            'feeId' => 'required|exists:fees,id',
            'amount' => 'required|numeric',
            'paidAmount' => 'required|numeric',
            'balance' => 'nullable|numeric',
            'status' => 'sometimes|string',
            'paymentMethod' => 'nullable|string',
            'transactionId' => 'nullable|string',
            'paidDate' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);
        $payment = Payment::create([
            'student_id' => $data['studentId'],
            'fee_id' => $data['feeId'],
            'amount' => $data['amount'],
            'paid_amount' => $data['paidAmount'],
            'balance' => $data['balance'] ?? ($data['amount'] - $data['paidAmount']),
            'status' => $data['status'] ?? 'pending',
            'payment_method' => $data['paymentMethod'] ?? null,
            'transaction_id' => $data['transactionId'] ?? null,
            'paid_date' => $data['paidDate'] ?? null,
            'remarks' => $data['remarks'] ?? null,
        ]);
        return response()->json(['data' => new PaymentResource($payment), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $payment = Payment::findOrFail($id);
        $data = $request->validate([
            'paidAmount' => 'sometimes|numeric',
            'balance' => 'nullable|numeric',
            'status' => 'sometimes|string',
            'paymentMethod' => 'nullable|string',
            'transactionId' => 'nullable|string',
            'paidDate' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);
        $payment->update([
            'paid_amount' => $data['paidAmount'] ?? $payment->paid_amount,
            'balance' => array_key_exists('balance', $data) ? $data['balance'] : ($payment->amount - ($data['paidAmount'] ?? $payment->paid_amount)),
            'status' => $data['status'] ?? $payment->status,
            'payment_method' => array_key_exists('paymentMethod', $data) ? $data['paymentMethod'] : $payment->payment_method,
            'transaction_id' => array_key_exists('transactionId', $data) ? $data['transactionId'] : $payment->transaction_id,
            'paid_date' => array_key_exists('paidDate', $data) ? $data['paidDate'] : $payment->paid_date,
            'remarks' => array_key_exists('remarks', $data) ? $data['remarks'] : $payment->remarks,
        ]);
        return response()->json(['data' => new PaymentResource($payment->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Payment::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}

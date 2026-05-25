<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'studentId' => $this->student_id,
            'feeId' => $this->fee_id,
            'studentName' => $this->whenLoaded('student', fn() => $this->student?->first_name . ' ' . $this->student?->last_name),
            'amount' => (float) $this->amount,
            'paidAmount' => (float) $this->paid_amount,
            'balance' => (float) $this->balance,
            'status' => $this->status,
            'paymentMethod' => $this->payment_method,
            'transactionId' => $this->transaction_id,
            'paidDate' => $this->paid_date,
            'remarks' => $this->remarks,
            'createdAt' => $this->created_at,
        ];
    }
}

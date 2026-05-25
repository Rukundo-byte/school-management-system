<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Payment::insert([
            ['id' => 1, 'student_id' => 1, 'fee_id' => 1, 'amount' => 5000.00, 'paid_amount' => 5000.00, 'balance' => 0, 'status' => 'paid', 'payment_method' => 'bank_transfer', 'transaction_id' => 'TXN001', 'paid_date' => '2025-02-20', 'remarks' => 'Full payment', 'created_at' => '2025-02-20 00:00:00', 'updated_at' => '2025-02-20 00:00:00'],
            ['id' => 2, 'student_id' => 2, 'fee_id' => 1, 'amount' => 5000.00, 'paid_amount' => 2500.00, 'balance' => 2500.00, 'status' => 'partial', 'payment_method' => 'cash', 'transaction_id' => 'TXN002', 'paid_date' => '2025-02-25', 'remarks' => 'Partial payment', 'created_at' => '2025-02-25 00:00:00', 'updated_at' => '2025-02-25 00:00:00'],
            ['id' => 3, 'student_id' => 3, 'fee_id' => 3, 'amount' => 500.00, 'paid_amount' => 0, 'balance' => 500.00, 'status' => 'pending', 'payment_method' => null, 'transaction_id' => null, 'paid_date' => null, 'remarks' => 'Not yet paid', 'created_at' => '2025-03-01 00:00:00', 'updated_at' => '2025-03-01 00:00:00'],
            ['id' => 4, 'student_id' => 1, 'fee_id' => 2, 'amount' => 5000.00, 'paid_amount' => 5000.00, 'balance' => 0, 'status' => 'paid', 'payment_method' => 'credit_card', 'transaction_id' => 'TXN004', 'paid_date' => '2025-05-15', 'remarks' => 'Early payment', 'created_at' => '2025-05-15 00:00:00', 'updated_at' => '2025-05-15 00:00:00'],
        ]);
    }
}

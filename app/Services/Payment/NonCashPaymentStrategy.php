<?php

namespace App\Services\Payment;

/**
 * KONSEP OOP: POLIMORFISME (Polymorphism)
 * Kelas ini mengimplementasikan interface PaymentStrategy untuk transaksi non-tunai (Debit/QRIS).
 */
class NonCashPaymentStrategy implements PaymentStrategy
{
    public function calculateChange(float $totalPrice, ?float $cashReceived): float
    {
        // Untuk QRIS dan Debit, uang diterima = total harga, sehingga kembalian selalu 0.
        return 0;
    }
}

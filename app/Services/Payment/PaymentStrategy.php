<?php

namespace App\Services\Payment;

/**
 * KONSEP OOP: ABSTRAKSI (Abstraction)
 * Interface ini mendefinisikan kontrak (template) untuk metode pembayaran. 
 * Detail implementasi disembunyikan dan diwajibkan bagi kelas lain yang mengimplementasikannya.
 */
interface PaymentStrategy
{
    /**
     * Process payment and return the change/kembalian.
     *
     * @param float $totalPrice
     * @param float|null $cashReceived
     * @return float
     * @throws \Exception
     */
    public function calculateChange(float $totalPrice, ?float $cashReceived): float;
}

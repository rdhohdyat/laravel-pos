<?php

namespace App\Services\Payment;

/**
 * KONSEP OOP: POLIMORFISME (Polymorphism)
 * Kelas ini mengimplementasikan interface PaymentStrategy. 
 * Memungkinkan objek CashPaymentStrategy berperilaku sebagai tipe PaymentStrategy.
 */
class CashPaymentStrategy implements PaymentStrategy
{
    public function calculateChange(float $totalPrice, ?float $cashReceived): float
    {
        $cash = floatval($cashReceived);
        if ($cash < $totalPrice) {
            throw new \Exception("Uang tunai yang diterima kurang dari total belanja!");
        }
        return $cash - $totalPrice;
    }
}

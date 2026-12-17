<?php

namespace App\Services\Payment;

/**
 * KONSEP OOP: ENKAPSULASI & ABSTRAKSI PEMBUATAN OBJEK (Factory Pattern)
 * Kelas ini menyembunyikan logika pembentukan objek (instansiasi) dan hanya mengekspos
 * method statis yang mengembalikan tipe interface abstrak (PaymentStrategy).
 */
class PaymentFactory
{
    /**
     * Create payment strategy object based on payment method name.
     *
     * @param string $method
     * @return PaymentStrategy
     * @throws \Exception
     */
    public static function make(string $method): PaymentStrategy
    {
        switch ($method) {
            case 'Tunai':
                return new CashPaymentStrategy();
            case 'Debit Card':
            case 'QRIS':
                return new NonCashPaymentStrategy();
            default:
                throw new \Exception("Metode pembayaran '{$method}' tidak didukung!");
        }
    }
}

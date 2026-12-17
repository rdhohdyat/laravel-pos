<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\Payment\PaymentFactory;
use App\Services\Payment\CashPaymentStrategy;
use App\Services\Payment\NonCashPaymentStrategy;

class PaymentStrategyTest extends TestCase
{
    /**
     * Test CashPaymentStrategy calculates change correctly.
     */
    public function test_cash_payment_calculates_correct_change()
    {
        $strategy = new CashPaymentStrategy();
        
        // Kasus uang pas
        $change = $strategy->calculateChange(50000, 50000);
        $this->assertEquals(0, $change);

        // Kasus uang lebih
        $change = $strategy->calculateChange(45000, 50000);
        $this->assertEquals(5000, $change);
    }

    /**
     * Test CashPaymentStrategy throws exception when money is insufficient.
     */
    public function test_cash_payment_insufficient_amount_throws_exception()
    {
        $strategy = new CashPaymentStrategy();

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Uang tunai yang diterima kurang dari total belanja!");

        $strategy->calculateChange(50000, 40000);
    }

    /**
     * Test NonCashPaymentStrategy always returns zero change.
     */
    public function test_non_cash_payment_always_returns_zero_change()
    {
        $strategy = new NonCashPaymentStrategy();

        // Untuk debit/QRIS uang diterima dianggap pas
        $change = $strategy->calculateChange(50000, 50000);
        $this->assertEquals(0, $change);

        $change = $strategy->calculateChange(75000, null);
        $this->assertEquals(0, $change);
    }

    /**
     * Test PaymentFactory creates correct instances.
     */
    public function test_payment_factory_creates_correct_strategy_instances()
    {
        $this->assertInstanceOf(CashPaymentStrategy::class, PaymentFactory::make('Tunai'));
        $this->assertInstanceOf(NonCashPaymentStrategy::class, PaymentFactory::make('Debit Card'));
        $this->assertInstanceOf(NonCashPaymentStrategy::class, PaymentFactory::make('QRIS'));
    }

    /**
     * Test PaymentFactory throws exception on unsupported payment methods.
     */
    public function test_payment_factory_unsupported_method_throws_exception()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Metode pembayaran 'Gopay' tidak didukung!");

        PaymentFactory::make('Gopay');
    }
}

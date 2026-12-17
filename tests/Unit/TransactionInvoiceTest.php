<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionInvoiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Invoice number pertama hari ini harus berakhiran 0001.
     * [Encapsulation] Logika pembuatan invoice disembunyikan di dalam model.
     */
    public function test_first_invoice_of_the_day_ends_with_0001()
    {
        // Tidak ada transaksi sama sekali di DB (RefreshDatabase sudah bersihkan)
        $invoiceNumber = Transaction::generateInvoiceNumber();

        $todayStr = Carbon::now()->format('Ymd');
        $expected = 'TRX-' . $todayStr . '0001';

        $this->assertEquals($expected, $invoiceNumber);
    }

    /**
     * Test: Format invoice number harus dimulai dengan 'TRX-'.
     */
    public function test_invoice_number_has_correct_prefix()
    {
        $invoiceNumber = Transaction::generateInvoiceNumber();

        $this->assertStringStartsWith('TRX-', $invoiceNumber);
    }

    /**
     * Test: Format invoice number harus mengandung tanggal hari ini.
     */
    public function test_invoice_number_contains_today_date()
    {
        $invoiceNumber = Transaction::generateInvoiceNumber();
        $todayStr = Carbon::now()->format('Ymd');

        $this->assertStringContainsString($todayStr, $invoiceNumber);
    }

    /**
     * Test: Invoice kedua hari ini harus berakhiran 0002.
     * Kita buat 1 transaksi dulu, lalu generate invoice baru.
     */
    public function test_second_invoice_of_the_day_ends_with_0002()
    {
        $todayStr = Carbon::now()->format('Ymd');

        // Buat 1 transaksi dengan invoice pertama
        Transaction::factory()->create([
            'invoice_number' => 'TRX-' . $todayStr . '0001',
        ]);

        // Generate invoice berikutnya
        $invoiceNumber = Transaction::generateInvoiceNumber();
        $expected = 'TRX-' . $todayStr . '0002';

        $this->assertEquals($expected, $invoiceNumber);
    }

    /**
     * Test: Panjang invoice number harus selalu 16 karakter.
     * Format: TRX-YYYYMMDDXXXX = 4 + 1 + 8 + 4 = 17 karakter
     * 
     * INI ADALAH TEST YANG SENGAJA SALAH UNTUK DI-FIX OLEH USER.
     * Coba hitung sendiri: "TRX-" (4) + "-" (1) + "20260720" (8) + "0001" (4) = 17
     * Tapi assertion di bawah ini mengecek panjang = 16 (SALAH).
     */
    public function test_invoice_number_length_is_correct()
    {
        $invoiceNumber = Transaction::generateInvoiceNumber();

        // HINT: Hitung karakter dari "TRX-202607200001"
        // T-R-X---2-0-2-6-0-7-2-0-0-0-0-1 = berapa? Perbaiki angka di bawah ini!
        $this->assertEquals(16, strlen($invoiceNumber),
            'Panjang invoice number salah! Hitung ulang: "TRX-" + tanggal(8) + urutan(4) = berapa karakter?'
        );
    }
}

<?php

namespace App\Services\Export;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * KONSEP OOP:
 * 1. ABSTRAKSI (Abstraction): Kelas ini dideklarasikan sebagai 'abstract' karena merupakan cetak biru
 *    dan tidak bisa diinstansiasi secara langsung.
 * 2. ENKAPSULASI (Encapsulation): Properti $data dan $filename dibatasi aksesnya menggunakan 'protected'.
 * 3. PEWARISAN (Inheritance): Menjadi superclass (induk) yang mewariskan logika method export() ke subclass.
 */
abstract class BaseExporter
{
    protected Collection $data;
    protected string $filename;

    public function __construct(Collection $data)
    {
        $this->data = $data;
        $this->filename = 'transaksi_' . now()->format('Ymd_His');
    }

    /**
     * Get the delimiter character for CSV.
     */
    abstract protected function getDelimiter(): string;

    /**
     * Get the file extension.
     */
    abstract protected function getExtension(): string;

    /**
     * Get custom response headers.
     */
    protected function getHeaders(): array
    {
        $fullFilename = $this->filename . $this->getExtension();
        return [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fullFilename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];
    }

    /**
     * Export data to StreamedResponse (Inheritance core logic)
     */
    public function export(): StreamedResponse
    {
        $callback = function () {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM so Excel/CSV applications open correctly
            fwrite($handle, "\xEF\xBB\xBF");

            // Header row
            fputcsv($handle, [
                'No. Invoice',
                'Kasir',
                'Total Item',
                'Subtotal (Rp)',
                'Total Harga (Rp)',
                'Uang Diterima (Rp)',
                'Kembalian (Rp)',
                'Metode Pembayaran',
                'Status',
                'Tanggal Transaksi',
            ], $this->getDelimiter());

            // Data rows
            foreach ($this->data as $trx) {
                fputcsv($handle, [
                    $trx->invoice_number,
                    $trx->user ? $trx->user->name : 'System',
                    $trx->total_items,
                    $trx->subtotal,
                    $trx->total_price,
                    $trx->cash_received,
                    $trx->cash_change,
                    $trx->payment_method,
                    $trx->status,
                    $trx->transaction_date->format('d/m/Y H:i'),
                ], $this->getDelimiter());
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $this->getHeaders());
    }
}

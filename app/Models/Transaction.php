<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'invoice_number',
    'total_items',
    'subtotal',
    'total_price',
    'cash_received',
    'cash_change',
    'payment_method',
    'status',
    'transaction_date'
])]
class Transaction extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
        ];
    }

    /**
     * Get the user (Cashier/Admin) who processed this transaction.
     * 
     * [AGREGASI] Hubungan longgar. Jika User (Kasir) dihapus, 
     * riwayat transaksi tetap aman dan tidak ikut terhapus.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the line items of this transaction.
     * 
     * [KOMPOSISI] Hubungan erat. Jika objek Transaction dihapus,
     * seluruh objek TransactionDetail di dalamnya wajib ikut terhapus.
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Generate unique Invoice Number (Encapsulation)
     */
    public static function generateInvoiceNumber(): string
    {
        $todayStr = \Carbon\Carbon::now()->format('Ymd');
        $latestTrx = self::whereDate('created_at', \Carbon\Carbon::today())
            ->orderBy('id', 'desc')
            ->first();
        
        $seq = 1;
        if ($latestTrx) {
            $parts = explode('-', $latestTrx->invoice_number);
            if (count($parts) === 2) {
                $lastSeq = substr($parts[1], 8); // remove date prefix
                $seq = intval($lastSeq) + 1;
            }
        }
        return 'TRX-' . $todayStr . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}

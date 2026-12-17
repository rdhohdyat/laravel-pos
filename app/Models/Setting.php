<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'store_name',
    'store_logo',
    'store_address',
    'phone_number',
    'receipt_footer',
    'tax_enabled',
    'tax_percentage',
    'tax_name',
])]
class Setting extends Model
{
    /**
     * Ambil setting aktif (row pertama), atau buat default jika belum ada.
     */
    public static function getActive(): self
    {
        return self::first() ?? self::create([
            'store_name' => 'SIPPOS',
            'store_logo' => 'assets/media/logos/logo-demo9.svg',
            'store_address' => 'Jl. Umban Sari No. 1, Rumbai, Pekanbaru, Riau',
            'phone_number' => '0812-3456-7890',
            'receipt_footer' => 'Terima kasih telah berbelanja. Kepuasan Anda adalah prioritas kami.',
            'tax_enabled' => true,
            'tax_percentage' => 11.00,
            'tax_name' => 'PPN',
        ]);
    }
}

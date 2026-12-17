<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::where('status', 'Active')->get();

        if ($users->isEmpty() || $products->isEmpty()) {
            return;
        }

        $paymentMethods = ['Tunai', 'Debit Card', 'QRIS'];
        $statuses = ['Lunas', 'Pending', 'Batal'];

        // Let's create transactions for the last 10 days
        for ($i = 0; $i < 25; $i++) {
            $user = $users->random();
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            
            // 85% Lunas, 10% Pending, 5% Batal
            $randStatusVal = rand(1, 100);
            if ($randStatusVal <= 85) {
                $status = 'Lunas';
            } elseif ($randStatusVal <= 95) {
                $status = 'Pending';
            } else {
                $status = 'Batal';
            }

            // Create some transaction date in the last 10 days
            $date = Carbon::now()->subDays(rand(0, 10))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

            // Generate invoice number e.g. TRX-202607200001
            $invoiceNumber = 'TRX-' . $date->format('Ymd') . str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            // Select 1 to 5 random products for the details
            $numProducts = rand(1, 5);
            $selectedProducts = $products->random($numProducts);

            $totalItems = 0;
            $subtotal = 0;

            $detailsData = [];

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 4);
                $prodSubtotal = $product->selling_price * $qty;

                $totalItems += $qty;
                $subtotal += $prodSubtotal;

                $detailsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $product->selling_price,
                    'quantity' => $qty,
                    'subtotal' => $prodSubtotal,
                ];
            }

            $discountPct = rand(0, 1) ? 0 : [0, 5, 10][rand(0, 2)]; // Sometimes discount
            $discountVal = $subtotal * ($discountPct / 100);
            $taxRate = 0.11; // 11% tax matching the setting or standard PPN
            $taxVal = ($subtotal - $discountVal) * $taxRate;
            $totalPrice = round($subtotal - $discountVal + $taxVal);

            // Cash received calculations
            if ($paymentMethod === 'Tunai') {
                // Round cash received to nearest 5000 or 10000 above total price
                $cashReceived = ceil($totalPrice / 10000) * 10000;
                if ($cashReceived < $totalPrice) {
                    $cashReceived += 10000;
                }
                $cashChange = $cashReceived - $totalPrice;
            } else {
                $cashReceived = $totalPrice;
                $cashChange = 0;
            }

            // If Batal, maybe cash received / change is 0
            if ($status === 'Batal') {
                $cashReceived = 0;
                $cashChange = 0;
            }

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'invoice_number' => $invoiceNumber,
                'total_items' => $totalItems,
                'subtotal' => $subtotal,
                'total_price' => $totalPrice,
                'cash_received' => $cashReceived,
                'cash_change' => $cashChange,
                'payment_method' => $paymentMethod,
                'status' => $status,
                'transaction_date' => $date,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            foreach ($detailsData as $detail) {
                $detail['transaction_id'] = $transaction->id;
                $detail['created_at'] = $date;
                $detail['updated_at'] = $date;
                TransactionDetail::create($detail);
            }
        }
    }
}

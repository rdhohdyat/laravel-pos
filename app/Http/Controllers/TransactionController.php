<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->get();
        return view('transaction', compact('transactions'));
    }

    /**
     * Display the specified transaction details.
     */
    public function show($id)
    {
        $transaction = Transaction::with(['user', 'details.product'])->findOrFail($id);
        $setting = \App\Models\Setting::getActive();
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $transaction->id,
                'invoice_number' => $transaction->invoice_number,
                'cashier_name' => $transaction->user ? $transaction->user->name : 'System',
                'subtotal' => $transaction->subtotal,
                'total_price' => $transaction->total_price,
                'cash_received' => $transaction->cash_received,
                'cash_change' => $transaction->cash_change,
                'payment_method' => $transaction->payment_method,
                'status' => $transaction->status,
                'transaction_date' => $transaction->transaction_date->format('d M Y, h:i a'),
                'details' => $transaction->details->map(function($detail) {
                    return [
                        'product_name' => $detail->product_name,
                        'selling_price' => $detail->selling_price,
                        'quantity' => $detail->quantity,
                        'subtotal' => $detail->subtotal,
                    ];
                }),
                'setting' => [
                    'store_name' => $setting->store_name,
                    'store_logo' => $setting->store_logo ? asset('storage/' . $setting->store_logo) : null,
                    'store_address' => $setting->store_address,
                    'phone_number' => $setting->phone_number,
                    'receipt_footer' => $setting->receipt_footer,
                    'tax_enabled' => $setting->tax_enabled,
                    'tax_name' => $setting->tax_name,
                    'tax_percentage' => $setting->tax_percentage,
                ]
            ]
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'format'         => 'required|in:csv,excel',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'export_status'  => 'nullable|in:Lunas,Pending,Batal',
            'payment_method' => 'nullable|in:Tunai,Debit Card,QRIS',
        ]);

        $query = Transaction::with('user');

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('export_status')) {
            $query->where('status', $request->export_status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->get();

        // Menggunakan Inheritance & Polymorphism Exporter
        $exporter = \App\Services\Export\ExporterFactory::make($request->input('format'), $transactions);
        return $exporter->export();
    }

    /**
     * Store a new transaction from checkout.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|in:Cash,Debit,QRIS',
            'discount' => 'nullable|numeric|min:0|max:100',
            'cash_received' => 'nullable|numeric|min:0',
        ]);

        try {
            $result = DB::transaction(function () use ($request) {
                $user = Auth::user();
                $cart = $request->cart;
                $paymentMethodRaw = $request->payment_method;
                $paymentMethodMap = [
                    'Cash' => 'Tunai',
                    'Debit' => 'Debit Card',
                    'QRIS' => 'QRIS'
                ];
                $paymentMethod = $paymentMethodMap[$paymentMethodRaw];
                $discountPct = floatval($request->input('discount', 0));
                
                // 1. Calculate totals from DB to prevent tampering
                $subtotal = 0;
                $totalItems = 0;
                $detailsToCreate = [];

                foreach ($cart as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['id']);
                    
                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok untuk produk '{$product->name}' tidak mencukupi!");
                    }

                    $itemSubtotal = $product->selling_price * $item['qty'];
                    $subtotal += $itemSubtotal;
                    $totalItems += $item['qty'];

                    // Reduce stock
                    $product->decrement('stock', $item['qty']);

                    $detailsToCreate[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'purchase_price' => $product->purchase_price,
                        'selling_price' => $product->selling_price,
                        'quantity' => $item['qty'],
                        'subtotal' => $itemSubtotal,
                    ];
                }

                // Discount and tax calculations
                $discountVal = $subtotal * ($discountPct / 100);
                $taxRate = 0.11; // 11% PPN
                $taxVal = ($subtotal - $discountVal) * $taxRate;
                $totalPrice = round($subtotal - $discountVal + $taxVal);

                // 2. Polymorphism: Process payment change calculation using PaymentStrategy
                $paymentProcessor = \App\Services\Payment\PaymentFactory::make($paymentMethod);
                $cashReceived = ($paymentMethod === 'Tunai') ? floatval($request->cash_received) : $totalPrice;
                $cashChange = $paymentProcessor->calculateChange($totalPrice, $cashReceived);

                // 3. Encapsulation: Generate Invoice Number
                $invoiceNumber = Transaction::generateInvoiceNumber();

                // 4. Create Transaction
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'invoice_number' => $invoiceNumber,
                    'total_items' => $totalItems,
                    'subtotal' => $subtotal,
                    'total_price' => $totalPrice,
                    'cash_received' => $cashReceived,
                    'cash_change' => $cashChange,
                    'payment_method' => $paymentMethod,
                    'status' => 'Lunas',
                    'transaction_date' => Carbon::now(),
                ]);

                // 3. Create Details
                foreach ($detailsToCreate as $detail) {
                    $detail['transaction_id'] = $transaction->id;
                    TransactionDetail::create($detail);
                }

                return $transaction;
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'invoice_number' => $result->invoice_number,
                'transaction_id' => $result->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}

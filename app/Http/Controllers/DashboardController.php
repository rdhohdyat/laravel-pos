<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // ── 1. RINGKASAN METRIK (KPIs) ────────────────────────────────────
        $todayRevenue = Transaction::where('status', '!=', 'Batal')
            ->whereDate('transaction_date', $today)
            ->sum('total_price');

        $monthRevenue = Transaction::where('status', '!=', 'Batal')
            ->whereMonth('transaction_date', $today->month)
            ->whereYear('transaction_date', $today->year)
            ->sum('total_price');

        $todayTransactions = Transaction::whereDate('transaction_date', $today)->count();

        $lowStockProducts = Product::where('status', 'Active')
            ->where('stock', '<=', 5)
            ->count();

        // ── 2. LOG AKTIVITAS POS HARI INI ────────────────────────────────
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get()
            ->map(function ($trx) {
                $time = $trx->created_at->format('H:i');
                $cashier = $trx->user ? $trx->user->name : 'Kasir';
                
                if ($trx->status === 'Batal') {
                    return [
                        'time' => $time,
                        'badge_color' => 'danger',
                        'content' => "Transaksi <a href='/transaction' class='text-primary'>#{$trx->invoice_number}</a> dibatalkan oleh kasir"
                    ];
                } elseif ($trx->status === 'Pending') {
                    return [
                        'time' => $time,
                        'badge_color' => 'warning',
                        'content' => "Transaksi <a href='/transaction' class='text-primary'>#{$trx->invoice_number}</a> tertunda — Rp " . number_format($trx->total_price, 0, ',', '.')
                    ];
                } else {
                    return [
                        'time' => $time,
                        'badge_color' => 'primary',
                        'content' => "Transaksi baru <a href='/transaction' class='text-primary'>#{$trx->invoice_number}</a> oleh <strong>{$cashier}</strong> — Rp " . number_format($trx->total_price, 0, ',', '.')
                    ];
                }
            });

        // ── 3. TOP SELLING PRODUCTS ──────────────────────────────────────
        $getTopProducts = function ($startDate) {
            return TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->leftJoin('products', 'transaction_details.product_id', '=', 'products.id')
                ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                ->select(
                    'transaction_details.product_name',
                    'transaction_details.selling_price',
                    'categories.name as category_name',
                    'products.status as product_status',
                    'products.image as product_image',
                    DB::raw('SUM(transaction_details.quantity) as total_qty')
                )
                ->where('transactions.status', '!=', 'Batal')
                ->where('transactions.transaction_date', '>=', $startDate)
                ->groupBy(
                    'transaction_details.product_id', 
                    'transaction_details.product_name', 
                    'transaction_details.selling_price', 
                    'categories.name', 
                    'products.status',
                    'products.image'
                )
                ->orderBy('total_qty', 'desc')
                ->take(5)
                ->get();
        };

        $topProductsMonth = $getTopProducts($today->copy()->startOfMonth());
        $topProductsWeek = $getTopProducts($today->copy()->startOfWeek());
        $topProductsDay = $getTopProducts($today->copy()->startOfDay());

        // ── 4. CHART: TREN PENJUALAN 7 HARI TERAKHIR ─────────────────────
        $salesLabels = [];
        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $rev = Transaction::where('status', '!=', 'Batal')
                ->whereDate('transaction_date', $date)
                ->sum('total_price');
            $salesLabels[] = $date->format('d M');
            $salesData[] = intval($rev);
        }

        // ── 5. CHART: METODE PEMBAYARAN ──────────────────────────────────
        $paymentDistribution = Transaction::where('status', '!=', 'Batal')
            ->whereMonth('transaction_date', $today->month)
            ->whereYear('transaction_date', $today->year)
            ->select('payment_method', DB::raw('count(*) as count'), DB::raw('sum(total_price) as total_amount'))
            ->groupBy('payment_method')
            ->get();

        $paymentLabels = [];
        $paymentCounts = [];
        $paymentAmounts = [];
        $totalPaymentCount = max(1, $paymentDistribution->sum('count'));

        foreach ($paymentDistribution as $p) {
            $paymentLabels[] = $p->payment_method;
            $paymentCounts[] = $p->count;
            $paymentAmounts[] = intval($p->total_amount);
        }

        // ── 6. CHART: PENJUALAN PER KATEGORI PRODUK ─────────────────────────
        $categorySales = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->leftJoin('products', 'transaction_details.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                DB::raw("COALESCE(categories.name, 'Tanpa Kategori') as category_name"),
                DB::raw("SUM(transaction_details.quantity) as total_qty"),
                DB::raw("SUM(transaction_details.subtotal) as total_amount")
            )
            ->where('transactions.status', '!=', 'Batal')
            ->whereMonth('transactions.transaction_date', $today->month)
            ->whereYear('transactions.transaction_date', $today->year)
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_qty', 'desc')
            ->get();

        $categoryLabels = [];
        $categoryQtyData = [];
        $categoryAmountData = [];

        foreach ($categorySales as $cs) {
            $categoryLabels[] = $cs->category_name;
            $categoryQtyData[] = intval($cs->total_qty);
            $categoryAmountData[] = intval($cs->total_amount);
        }

        if (empty($categoryLabels)) {
            $categoryLabels = ['Makanan', 'Minuman', 'Snack'];
            $categoryQtyData = [0, 0, 0];
            $categoryAmountData = [0, 0, 0];
        }

        return view('dashboard', compact(
            'todayRevenue',
            'monthRevenue',
            'todayTransactions',
            'lowStockProducts',
            'recentTransactions',
            'topProductsMonth',
            'topProductsWeek',
            'topProductsDay',
            'salesLabels',
            'salesData',
            'paymentLabels',
            'paymentCounts',
            'paymentAmounts',
            'totalPaymentCount',
            'categoryLabels',
            'categoryQtyData',
            'categoryAmountData'
        ));
    }
}

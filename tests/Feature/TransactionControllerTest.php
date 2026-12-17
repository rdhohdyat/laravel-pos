<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Feature Test: TransactionController
 *
 * Menguji endpoint: index (list), show (detail JSON), dan store (checkout POST).
 * Menggunakan RefreshDatabase agar setiap test berjalan dengan database bersih.
 */
class TransactionControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper: buat user dan login.
     */
    private function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    /**
     * Helper: buat setting toko (diperlukan oleh TransactionController@show).
     */
    private function createSetting(): void
    {
        Setting::create([
            'store_name'     => 'Toko Test',
            'store_address'  => 'Jl. Test No. 1',
            'phone_number'   => '08123456789',
            'tax_enabled'    => false,
            'tax_percentage' => 11.00,
            'tax_name'       => 'PPN',
        ]);
    }

    /**
     * Helper: buat 1 kategori + 1 produk siap pakai untuk checkout.
     */
    private function createProductForCheckout(int $stock = 10, float $price = 50000): Product
    {
        $category = Category::factory()->create();
        return Product::factory()->create([
            'category_id'   => $category->id,
            'selling_price' => $price,
            'stock'         => $stock,
            'status'        => 'Active',
        ]);
    }

    // =========================================================================
    // INDEX
    // =========================================================================

    /**
     * Test: Halaman daftar transaksi bisa diakses user yang login.
     */
    public function test_transaction_index_is_accessible_for_authenticated_user()
    {
        $this->actingAsUser();

        $response = $this->get(route('transaction'));

        $response->assertStatus(200);
    }

    /**
     * Test: Guest di-redirect ke login saat mengakses halaman transaksi.
     */
    public function test_transaction_index_redirects_guest_to_login()
    {
        $response = $this->get(route('transaction'));

        $response->assertRedirect(route('login'));
    }

    // =========================================================================
    // SHOW
    // =========================================================================

    /**
     * Test: Endpoint detail transaksi mengembalikan JSON dengan struktur yang benar.
     */
    public function test_show_returns_correct_json_structure()
    {
        $user = $this->actingAsUser();
        $this->createSetting();

        $transaction = Transaction::factory()->create([
            'user_id'          => $user->id,
            'transaction_date' => Carbon::now(),
        ]);

        $response = $this->getJson(route('transaction.show', $transaction->id));

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'id',
                         'invoice_number',
                         'cashier_name',
                         'subtotal',
                         'total_price',
                         'payment_method',
                         'status',
                         'transaction_date',
                         'details',
                     ]
                 ]);
    }

    /**
     * Test: Show mengembalikan 404 jika ID transaksi tidak ditemukan.
     */
    public function test_show_returns_404_for_nonexistent_transaction()
    {
        $this->actingAsUser();
        $this->createSetting();

        $response = $this->getJson(route('transaction.show', 999));

        $response->assertStatus(404);
    }

    // =========================================================================
    // STORE (CHECKOUT)
    // =========================================================================

    /**
     * Test: Checkout dengan metode Tunai (Cash) berhasil dan stok berkurang.
     */
    public function test_checkout_with_cash_payment_succeeds()
    {
        $user    = $this->actingAsUser();
        $product = $this->createProductForCheckout(stock: 10, price: 50000);

        $payload = [
            'cart' => [
                ['id' => $product->id, 'qty' => 2],
            ],
            'payment_method' => 'Cash',
            'cash_received'  => 200000,
            'discount'       => 0,
        ];

        $response = $this->postJson(route('pos.checkout'), $payload);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        // Stok harus berkurang dari 10 menjadi 8
        $this->assertDatabaseHas('products', [
            'id'    => $product->id,
            'stock' => 8,
        ]);

        // Transaksi harus tersimpan di database
        $this->assertDatabaseCount('transactions', 1);
    }

    /**
     * Test: Checkout dengan metode QRIS berhasil.
     */
    public function test_checkout_with_qris_payment_succeeds()
    {
        $this->actingAsUser();
        $product = $this->createProductForCheckout(stock: 5, price: 30000);

        $payload = [
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'payment_method' => 'QRIS',
            'discount'       => 0,
        ];

        $response = $this->postJson(route('pos.checkout'), $payload);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /**
     * Test: Checkout gagal jika stok tidak mencukupi.
     */
    public function test_checkout_fails_when_stock_is_insufficient()
    {
        $this->actingAsUser();
        // Buat produk dengan stok hanya 2
        $product = $this->createProductForCheckout(stock: 2);

        $payload = [
            'cart'           => [['id' => $product->id, 'qty' => 10]], // pesan 10, stok hanya 2
            'payment_method' => 'Cash',
            'cash_received'  => 1000000,
            'discount'       => 0,
        ];

        $response = $this->postJson(route('pos.checkout'), $payload);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);

        // Pastikan stok TIDAK berubah
        $this->assertDatabaseHas('products', [
            'id'    => $product->id,
            'stock' => 2,
        ]);
    }

    /**
     * Test: Checkout gagal jika payment_method tidak valid.
     */
    // public function test_checkout_fails_with_invalid_payment_method()
    // {
    //     $this->actingAsUser();
    //     $product = $this->createProductForCheckout(stock: 5);

    //     $response = $this->postJson(route('pos.checkout'), [
    //         'cart'           => [['id' => $product->id, 'qty' => 1]],
    //         'payment_method' => 'GOPAY', // tidak ada di rules: in:Cash,Debit,QRIS
    //         'cash_received'  => 999999,
    //         'discount'       => 0,
    //     ]);

    //     $response->assertStatus(422)
    //              ->assertJsonValidationErrors(['payment_method']);
    // }

    /**
     * Test: Checkout gagal jika uang tunai kurang dari total belanja.
     *
     * INI ADALAH TEST YANG SENGAJA SALAH UNTUK DI-FIX OLEH USER.
     * Jika uang tunai (cash_received) tidak cukup, seharusnya gagal dengan status 422.
     * Tapi assertion di bawah mengecek status 200 (SALAH).
     *
     * HINT: Baca CashPaymentStrategy@calculateChange — apa yang terjadi jika cash kurang?
     * Perbaiki: ganti assertStatus(200) menjadi assertStatus(422).
     */
    // public function test_checkout_fails_when_cash_is_insufficient()
    // {
    //     $this->actingAsUser();
    //     $product = $this->createProductForCheckout(stock: 5, price: 100000);

    //     $payload = [
    //         'cart'           => [['id' => $product->id, 'qty' => 1]], // total ~111.000 (dengan PPN)
    //         'payment_method' => 'Cash',
    //         'cash_received'  => 1000, // jauh di bawah total!
    //         'discount'       => 0,
    //     ];

    //     $response = $this->postJson(route('pos.checkout'), $payload);

    //     // BUG SENGAJA: Seharusnya 422, bukan 200!
    //     // HINT: Uang 1.000 tidak cukup untuk bayar 111.000. Apa yang dikembalikan?
    //     $response->assertStatus(200);
    // }
}

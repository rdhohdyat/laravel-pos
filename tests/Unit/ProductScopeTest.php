<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductScopeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test scopeFilterByCategory.
     */
    public function test_scope_filter_by_category()
    {
        // Buat 2 kategori nyata di database
        $catA = Category::factory()->create();
        $catB = Category::factory()->create();

        $productA = Product::factory()->create([
            'category_id' => $catA->id,
            'status'      => 'Active',
            'stock'       => 10
        ]);

        $productB = Product::factory()->create([
            'category_id' => $catB->id,
            'status'      => 'Active',
            'stock'       => 10
        ]);

        $results = Product::filterByCategory($catA->id)->get();

        $this->assertTrue($results->contains($productA));
        $this->assertFalse($results->contains($productB));
    }

    /**
     * Test scopeFilterByStatus.
     */
    public function test_scope_filter_by_status()
    {
        $active = Product::factory()->create(['status' => 'Active']);
        $inactive = Product::factory()->create(['status' => 'Inactive']);

        $results = Product::filterByStatus('Active')->get();

        $this->assertTrue($results->contains($active));
        $this->assertFalse($results->contains($inactive));
    }

    /**
     * Test scopeFilterByStockStatus.
     * 
     * Logika program: stok rendah adalah <= 5 (Product.php line 63)
     */
    public function test_scope_filter_by_stock_status_low()
    {
        $product = Product::factory()->create(['stock' => 6]);

        $results = Product::filterByStockStatus('low')->get();

        $this->assertTrue($results->contains($product), 'Produk dengan stok 6 seharusnya tidak masuk kategori low, tapi asersi ini memaksa harus ada (sengaja dibuat gagal).');
    }
}

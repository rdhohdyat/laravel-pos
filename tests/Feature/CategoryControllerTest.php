<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Feature Test: CategoryController
 *
 * Menguji CRUD endpoint kategori melalui HTTP request nyata.
 * Ini adalah Feature Test karena melibatkan: HTTP, Auth, dan Database.
 */
class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper: buat user dan login sebagai user tersebut.
     */
    private function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    // =========================================================================
    // INDEX
    // =========================================================================

    /**
     * Test: Halaman kategori bisa diakses oleh user yang sudah login.
     */
    public function test_category_index_is_accessible_for_authenticated_user()
    {
        $this->actingAsUser();

        $response = $this->get(route('category.index'));

        $response->assertStatus(200);
    }

    /**
     * Test: Halaman kategori TIDAK bisa diakses tanpa login (redirect ke login).
     */
    public function test_category_index_redirects_guest_to_login()
    {
        $response = $this->get(route('category.index'));

        $response->assertRedirect(route('login'));
    }

    // =========================================================================
    // STORE
    // =========================================================================

    /**
     * Test: Kategori baru berhasil disimpan ke database.
     */
    public function test_store_creates_new_category_in_database()
    {
        $this->actingAsUser();

        $response = $this->post(route('category.store'), [
            'name'        => 'Minuman Segar',
            'description' => 'Berbagai minuman dingin dan segar.',
            'icon'        => 'fas fa-coffee',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'Minuman Segar',
        ]);
    }

    /**
     * Test: Validasi gagal jika nama kategori kosong.
     */
    public function test_store_fails_if_name_is_empty()
    {
        $this->actingAsUser();

        $response = $this->post(route('category.store'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories', 0);
    }

    /**
     * Test: Validasi gagal jika nama kategori sudah ada (duplicate).
     */
    public function test_store_fails_if_name_is_duplicate()
    {
        $this->actingAsUser();
        Category::factory()->create(['name' => 'Makanan']);

        $response = $this->post(route('category.store'), [
            'name' => 'Makanan', // nama yang sama
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories', 1); // tetap 1, bukan 2
    }

    // =========================================================================
    // UPDATE
    // =========================================================================

    /**
     * Test: Kategori berhasil diperbarui.
     */
    public function test_update_modifies_category_in_database()
    {
        $this->actingAsUser();
        $category = Category::factory()->create(['name' => 'Nama Lama']);

        $response = $this->put(route('category.update', $category), [
            'name'        => 'Nama Baru',
            'description' => 'Deskripsi diperbarui.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Nama Baru']);
        $this->assertDatabaseMissing('categories', ['name' => 'Nama Lama']);
    }

    /**
     * Test: Update boleh memakai nama yang sama (untuk kategori itu sendiri).
     */
    public function test_update_allows_keeping_the_same_name()
    {
        $this->actingAsUser();
        $category = Category::factory()->create(['name' => 'Nama Sama']);

        $response = $this->put(route('category.update', $category), [
            'name' => 'Nama Sama', // nama tidak berubah
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    // =========================================================================
    // DESTROY
    // =========================================================================

    /**
     * Test: Kategori berhasil dihapus jika tidak punya produk.
     */
    public function test_destroy_deletes_category_without_products()
    {
        $this->actingAsUser();
        $category = Category::factory()->create();

        $response = $this->delete(route('category.destroy', $category));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /**
     * Test: Kategori TIDAK bisa dihapus jika masih ada produk yang terkait.
     *
     * INI ADALAH TEST YANG SENGAJA SALAH UNTUK DI-FIX OLEH USER.
     * Logika di controller: kategori yang punya produk harus mengembalikan 'error' di session.
     * Tapi assertion di bawah ini mengecek 'success' (SALAH).
     * Perbaiki: ganti assertSessionHas('success') menjadi assertSessionHas('error').
     */
    // public function test_destroy_fails_if_category_has_products()
    // {
    //     $this->actingAsUser();
    //     $category = Category::factory()->create();

    //     // Buat produk yang terhubung ke kategori ini
    //     Product::factory()->create(['category_id' => $category->id]);

    //     $response = $this->delete(route('category.destroy', $category));

    //     $response->assertRedirect();

    //     // BUG: Seharusnya 'error', bukan 'success'!
    //     // HINT: Baca kembali CategoryController@destroy, apa yang di-return jika ada produk?
    //     $response->assertSessionHas('success');

    //     // Kategori seharusnya TIDAK terhapus
    //     $this->assertDatabaseHas('categories', ['id' => $category->id]);
    // }
}

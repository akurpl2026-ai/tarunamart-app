<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_products_index_page()
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('TarunaMart');
    }

    public function test_can_create_product_with_photos()
    {
        Storage::fake('public');

        $photo1 = UploadedFile::fake()->image('barang1.jpg');
        $photo2 = UploadedFile::fake()->image('barang2.jpg');

        $response = $this->post('/products', [
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Laptop ASUS ROG',
            'kategori'    => 'Elektronik',
            'harga'       => 15000000,
            'stok'        => 5,
            'fotos'       => [$photo1, $photo2]
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success');

        // Pastikan data barang masuk ke database
        $this->assertDatabaseHas('products', [
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Laptop ASUS ROG'
        ]);

        $product = Product::where('kode_barang', 'BRG001')->first();

        // Pastikan catatan foto masuk ke database
        $this->assertCount(2, $product->photos);

        // Pastikan file fisik tersimpan
        foreach ($product->photos as $photo) {
            Storage::disk('public')->assertExists($photo->foto_path);
        }
    }

    public function test_can_update_product_photos_and_delete_old_photos()
    {
        Storage::fake('public');

        // 1. Buat produk awal dengan satu foto
        $initialPhoto = UploadedFile::fake()->image('foto_awal.jpg');
        
        $product = Product::create([
            'kode_barang' => 'BRG002',
            'nama_barang' => 'Kaos Hitam Polos',
            'kategori'    => 'Pakaian',
            'harga'       => 50000,
            'stok'        => 20,
        ]);

        $path = $initialPhoto->store('products', 'public');
        $photoObj = ProductPhoto::create([
            'product_id' => $product->id,
            'foto_path'  => $path
        ]);

        Storage::disk('public')->assertExists($path);

        // 2. Lakukan update (tambah foto baru, hapus foto lama)
        $newPhoto = UploadedFile::fake()->image('foto_baru.jpg');

        $response = $this->put("/products/{$product->id}", [
            'kode_barang' => 'BRG002',
            'nama_barang' => 'Kaos Hitam Polos Premium',
            'kategori'    => 'Pakaian',
            'harga'       => 55000,
            'stok'        => 15,
            'hapus_fotos' => [$photoObj->id],
            'fotos'       => [$newPhoto]
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success');

        // Pastikan data produk diperbarui
        $this->assertDatabaseHas('products', [
            'id'          => $product->id,
            'nama_barang' => 'Kaos Hitam Polos Premium',
            'harga'       => 55000
        ]);

        // Pastikan foto lama dihapus dari database dan disk
        $this->assertDatabaseMissing('product_photos', ['id' => $photoObj->id]);
        Storage::disk('public')->assertMissing($path);

        // Pastikan foto baru ditambahkan ke database dan disk
        $this->assertCount(1, $product->fresh()->photos);
        $newPhotoRecord = $product->fresh()->photos->first();
        Storage::disk('public')->assertExists($newPhotoRecord->foto_path);
    }

    public function test_can_delete_product_along_with_its_photos()
    {
        Storage::fake('public');

        $product = Product::create([
            'kode_barang' => 'BRG003',
            'nama_barang' => 'Keripik Singkong',
            'kategori'    => 'Makanan',
            'harga'       => 10000,
            'stok'        => 50,
        ]);

        $photoFile = UploadedFile::fake()->image('keripik.jpg');
        $path = $photoFile->store('products', 'public');
        ProductPhoto::create([
            'product_id' => $product->id,
            'foto_path'  => $path
        ]);

        Storage::disk('public')->assertExists($path);

        // Hapus produk
        $response = $this->delete("/products/{$product->id}");
        $response->assertRedirect('/products');
        $response->assertSessionHas('success');

        // Pastikan produk terhapus dari DB
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        // Pastikan data foto terhapus dari DB (karena cascade delete)
        $this->assertDatabaseMissing('product_photos', ['product_id' => $product->id]);
        // Pastikan file fisik terhapus dari storage
        Storage::disk('public')->assertMissing($path);
    }
}

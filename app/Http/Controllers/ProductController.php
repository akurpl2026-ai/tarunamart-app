<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPhoto; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Tambahkan ini

class ProductController extends Controller
{
    /**
     * MENGAMBIL DAN MENAMPILKAN SEMUA DATA BARANG
     * 
     * Fungsi ini bertugas mengambil seluruh data barang dari database 
     * (termasuk relasi foto-fotonya) dan mengirimkannya ke tampilan (view) daftar barang.
     */
    public function index()
    {
        // Ambil semua data produk beserta fotonya (Eager Loading)
        $products = Product::with('photos')->get();
        // Tampilkan halaman resources/views/products/index.blade.php sambil membawa data $products
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    /**
     * MENYIMPAN DATA BARANG BARU BESERTA FOTO
     * 
     * Fungsi ini menerima data dari form tambah barang, melakukan validasi, 
     * menyimpan data barang ke tabel products, mengupload file foto ke server, 
     * dan menyimpannya ke tabel product_photos.
     */
    public function store(Request $request)
    {
        // 1. Validasi data yang dikirimkan user (memastikan tidak ada yang kosong/salah tipe)
        $request->validate([
            'kode_barang' => 'required|unique:products,kode_barang', // Kode harus unik
            'nama_barang' => 'required',
            'kategori'    => 'required|in:Elektronik,Pakaian,Makanan,ATK',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|numeric|min:0',
            'fotos.*'     => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi ekstensi dan ukuran file foto
        ]);

        // 2. Simpan data barang (kecuali input file foto) ke database
        $product = Product::create($request->except('fotos'));

        // 3. Proses penyimpanan (upload) foto jika ada foto yang dilampirkan
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                // Simpan file fisik foto ke folder storage/app/public/products
                $path = $foto->store('products', 'public');
                // Simpan path foto ke dalam database agar terhubung dengan barang tersebut
                ProductPhoto::create([
                    'product_id' => $product->id,
                    'foto_path'  => $path
                ]);
            }
        }

        // 4. Kembali ke halaman daftar barang dengan pesan sukses
        return redirect()->route('products.index')->with('success', 'Barang beserta foto berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $product->load('photos');
        return view('products.edit', compact('product'));
    }

    /**
     * MEMPERBARUI DATA BARANG
     * 
     * Fungsi ini bertugas menyimpan perubahan data barang dari halaman edit.
     * Termasuk menangani proses penghapusan foto lama dan penambahan foto baru.
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validasi input baru (pengecualian ID barang saat mengecek kode_barang yang unik)
        $request->validate([
            'kode_barang' => 'required|unique:products,kode_barang,' . $product->id,
            'nama_barang' => 'required',
            'kategori'    => 'required|in:Elektronik,Pakaian,Makanan,ATK',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|numeric|min:0',
            'fotos.*'     => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 2. Update data barang di database (abaikan input file foto dan array hapus foto)
        $product->update($request->except(['fotos', 'hapus_fotos']));

        // 3. Fitur Hapus Foto Lama: jika user mencentang foto untuk dihapus pada halaman edit
        if ($request->has('hapus_fotos')) {
            $photosToDelete = ProductPhoto::whereIn('id', $request->hapus_fotos)->get();
            foreach ($photosToDelete as $photo) {
                Storage::disk('public')->delete($photo->foto_path); // Hapus file fisiknya dari folder storage
                $photo->delete(); // Hapus data (record) foto dari database
            }
        }

        // 4. Fitur Tambah Foto Baru: jika user melampirkan foto baru saat mengedit
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('products', 'public');
                ProductPhoto::create([
                    'product_id' => $product->id,
                    'foto_path'  => $path
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Data Barang dan Foto berhasil diperbarui!');
    }

    /**
     * MENGHAPUS DATA BARANG
     * 
     * Fungsi ini menghapus sebuah barang beserta SELURUH file fotonya.
     */
    public function destroy(Product $product)
    {
        // 1. Hapus semua file fisik foto milik barang ini dari storage agar penyimpanan tidak penuh
        foreach ($product->photos as $photo) {
            Storage::disk('public')->delete($photo->foto_path);
        }
        
        // 2. Hapus data barang dari database (data di tabel product_photos akan otomatis 
        //    terhapus jika ada pengaturan "on delete cascade" pada migrasi database-nya, 
        //    atau dihapus secara manual sebelumnya)
        $product->delete();
        
        return redirect()->route('products.index')->with('success', 'Barang dan seluruh fotonya berhasil dihapus!');
    }
}
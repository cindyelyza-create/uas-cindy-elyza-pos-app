<?php

namespace App\Http\Controllers;

use App\Models\Product;  // Memanggil model Product
use App\Models\Category; // Memanggil model Category untuk dropdown pilihan
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan data produk beserta kategorinya (index)
     */
    public function index()
    {
        // Mengambil data produk beserta relasi kategorinya
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan halaman tambah data produk (create)
     */
    public function create()
    {
        // Mengambil semua data kategori untuk pilihan Dropdown di form produk
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Menyimpan data produk baru ke database (store)
     */
    public function store(Request $request)
    {
        // Validasi input data produk
        $request->validate([
            'category_id' => 'required',
            'name'        => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric'
        ]);

        // Menyimpan data ke dalam tabel products
        Product::create($request->all());

        // Setelah berhasil, arahkan kembali ke halaman daftar produk
        return redirect()->route('products.index');
    }
}
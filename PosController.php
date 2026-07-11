<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Str;

class PosController extends Controller
{
    public function index() {
        $products = Product::all();
        // Ambil isi keranjang dari session (jika kosong, kembalikan array [])
        $cart = session()->get('cart', []);
        return view('pos.index', compact('products', 'cart'));
    }

    public function addToCart(Product $product) {
        $cart = session()->get('cart', []);

        // Cek jika produk sudah ada di keranjang, tambah qty-nya
        if(isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            // Jika belum ada, masukkan sebagai data baru
            $cart[$product->id] = [
                "name" => $product->name,
                "qty" => 1,
                "price" => $product->price,
            ];
        }

        // Simpan pembaruan ke session
        session()->put('cart', $cart);
        return redirect()->back();
    }

    public function checkout() {
        $cart = session()->get('cart', []);

        // Keamanan Database (Batal jika terjadi erro-)
        DB::beginTransaction();
        try {
            $total = 0;
            foreach($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            // 1. Simpan tabel Induk Transaksi
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
                'total_price' => $total,
                'date' => now(),
            ]);

            // 2. Simpan setiap item di keranjang ke Detail Transaksi
            foreach($cart as $id => $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $id,
                    'qty' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                // 3. Kurangi stok barang aslinya
                $product = Product::find($id);
                $product->decrement('stock', $item['qty']);
            }

            DB::commit(); // Berhasil simpan
            session()->forget('cart'); // Bersihkan keranjang

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan jika gagal
            return redirect()->back();
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja
     */
    public function cart()
    {
        // Menggunakan 'products' sesuai relasi di model Cart kamu
        $carts = Cart::with('products')->where('user_id', Auth::id())->get();
        
        return view('user.cart', [
            'titlePage' => 'Your Shopping Bag',
            'carts' => $carts
        ]);
    }

    /**
     * Menyimpan produk ke dalam keranjang
     */
    public function store(Request $request)
    {
        try {
            $cart = Cart::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->first();

            if ($cart) {
                $cart->quantity += $request->quantity;
                $cart->save();
            } else {
                Cart::create([
                    'user_id'    => Auth::id(),
                    'product_id' => $request->product_id,
                    'quantity'   => $request->quantity
                ]);
            }

            return redirect()->back()->with('success', 'Produk masuk ke keranjang belanja!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan produk.');
        }
    }

    /**
     * Menangani input kode promo/diskon
     */
    public function discount(Request $request)
    {
        $promo = Promo::where("name", $request->promo)->first();
        
        if ($promo) {
            return redirect()->back()->with([
                'discount' => $promo->promo,
                'success'  => 'Kode promo berhasil digunakan!'
            ]);
        }
        
        return redirect()->back()->with('error', 'Kode promo tidak valid.');
    }

    /**
     * Menghapus item dari keranjang
     */
    public function delete(Request $request)
    {
        Cart::where('id', $request->id)->where('user_id', Auth::id())->delete();
        return redirect()->back()->with('success', 'Item telah dihapus.');
    }

    /**
     * LOGIKA CHECKOUT UTAMA
     * Menangani pemindahan data dari Cart ke Tabel Order
     */
    public function checkout(Request $request)
    {
        // Validasi input alamat
        $request->validate([
            'address' => 'required|string|min:10',
        ]);

        $carts = Cart::with('products')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang belanja Anda kosong.');
        }

        DB::beginTransaction();
        try {
            // 1. Hitung Total Keseluruhan
            $total = 0;
            foreach ($carts as $c) {
                $total += $c->products->price * $c->quantity;
            }

            // 2. Simpan ke Tabel Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'address' => $request->address,
                'total_price' => $total,
                'status' => 'P' // P = Pending
            ]);

            // 3. Simpan Detail Produk yang dibeli
            foreach ($carts as $c) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $c->product_id,
                    'quantity' => $c->quantity,
                    'price' => $c->products->price
                ]);
            }

            // 4. Kosongkan Keranjang
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            // REDIRECT DENGAN SUCCESS (Ini yang memicu SweetAlert muncul)
            return redirect()->route('home')->with('success', 'Pemesanan Berhasil! Silakan cek riwayat pesanan Anda.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }
}
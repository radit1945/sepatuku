<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menampilkan Riwayat Pesanan (Order History)
     */
    public function order()
    {
        $orders = Order::where('user_id', Auth::id())
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('user.order', [
            'titlePage' => 'Order History',
            'orders' => $orders
        ]);
    }

    /**
     * Memproses Checkout & Kirim ke WhatsApp
     */
    public function checkout(Request $request)
    {
        // 1. Ambil data keranjang user
        $carts = Cart::with('products')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang Anda masih kosong!');
        }

        DB::beginTransaction();

        try {
            // 2. Hitung Subtotal & Siapkan Teks Daftar Produk untuk WhatsApp
            $subtotal = 0;
            $teksProduk = "";
            foreach ($carts as $cart) {
                $subtotal += $cart->products->price * $cart->quantity;
                $teksProduk .= "• " . $cart->products->name . " (" . $cart->quantity . "x)\n";
            }

            // 3. Logika Diskon & Total Bayar
            $discountValue = session('discount') ?? 0;
            $totalBayar = max(0, $subtotal - $discountValue);

            // 4. Simpan Data ke Tabel Orders 
            // Tambahkan 'payment_method' untuk memperbaiki error 1364
            $order = Order::create([
                'user_id'        => Auth::id(),
                'total_price'    => $totalBayar, 
                'address'        => $request->address ?? 'Alamat tidak diisi',
                'discount'       => $discountValue,
                'status'         => 'P', 
                'payment_method' => $request->payment_method, // BARIS INI WAJIB ADA
            ]);

            // 5. Simpan Detail Produk ke Tabel OrderDetails
            foreach ($carts as $cart) {
                OrderDetail::create([
                    'order_id'   => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity'   => $cart->quantity,
                    'price'      => $cart->products->price 
                ]);
            }

            // 6. Bersihkan Keranjang
            Cart::where('user_id', Auth::id())->delete();
            session()->forget('discount');

            DB::commit();

            // 7. SUSUN PESAN WHATSAPP
            $noAdmin = "6285880816462"; 
            
            $pesanWA = "*ORDER BARU - SEPATUKU*\n";
            $pesanWA .= "--------------------------------------\n";
            $pesanWA .= "Nama Pembeli: " . Auth::user()->name . "\n";
            $pesanWA .= "Daftar Produk:\n" . $teksProduk;
            $pesanWA .= "--------------------------------------\n";
            $pesanWA .= "*Total Bayar:* Rp" . number_format($totalBayar, 0, ',', '.') . "\n";
            $pesanWA .= "*Metode:* " . $request->payment_method . "\n";
            $pesanWA .= "*Alamat:* " . ($request->address ?? '-') . "\n\n";
            $pesanWA .= "Mohon segera diproses ya min! Terima kasih.";

            $waUrl = "https://wa.me/" . $noAdmin . "?text=" . urlencode($pesanWA);

            // 8. Redirect ke WhatsApp
            return redirect()->away($waUrl);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Checkout Gagal: ' . $e->getMessage());
        }
    }
}
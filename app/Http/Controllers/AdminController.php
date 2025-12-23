<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Konstruktor Keamanan:
     * Memastikan hanya user dengan role is_admin = 1 yang bisa masuk.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || Auth::user()->is_admin != 1) {
                return redirect('/')->with('error', 'Akses Ditolak! Anda bukan Admin.');
            }
            return $next($request);
        });
    }

    /**
     * ORDER MANAGEMENT
     * Menampilkan daftar pesanan dari user.
     */
    public function orders()
    {
        // Mengambil pesanan beserta data user (relasi)
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    /**
     * CATALOG MANAGEMENT
     * Menampilkan daftar semua produk beserta kategorinya.
     */
    public function products()
{
    $products = Product::with('category')->get();

    // Hanya mengambil kategori dengan nama tertentu
    $categories = Category::whereIn('name', ['Men', 'Women', 'Kids'])->get(); 
    
    return view('admin.products', compact('products', 'categories'));
}

    /**
     * STORE PRODUCT
     * Menambahkan produk baru ke database.
     */
    public function storeProduct(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'description' => 'nullable|string', // Tambahkan ini
    ]);

    $imageName = time() . '.' . $request->image->extension();
    $request->image->move(public_path('img'), $imageName);

    Product::create([
        'name'        => $request->name,
        'price'       => $request->price,
        'image_path'  => $imageName,
        'category_id' => $request->category_id,
        'description' => $request->description ?? '-', // Berikan nilai default jika kosong
    ]);

    return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
}

    /**
     * DELETE PRODUCT
     * Menghapus produk dan file gambarnya dari server.
     */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        
        // Hapus file fisik gambar agar tidak memenuhi storage hosting
        $filePath = public_path('img/' . $product->image_path);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari katalog!');
    }

    /**
     * UPDATE ORDER STATUS
     * Mengubah status pesanan menjadi Selesai (S).
     */
    public function updateStatus($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'S'; 
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui menjadi Selesai!');
    }
}
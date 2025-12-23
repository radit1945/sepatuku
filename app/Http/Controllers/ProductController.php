<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan katalog produk di halaman depan
     */
    public function home(Request $request)
    {
        // 1. Inisialisasi awal query (Gunakan 'category' tanpa S agar sinkron)
        $query = Product::with('category');

        // 2. Fitur Pencarian Nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 3. Fitur Filter Berdasarkan Kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 4. Ambil data produk (Eksekusi Query)
        // Ini penting supaya variabel $products ada isinya
        $products = $query->latest()->get();

        // 5. Ambil semua kategori untuk filter di view
        $categories = Category::all();

        // 6. Menentukan Title Page dinamis
        $titlePage = 'Katalog Koleksi';
        if ($request->category_id == 1) $titlePage = 'Men Collection';
        if ($request->category_id == 2) $titlePage = 'Women Collection';
        if ($request->category_id == 3) $titlePage = 'Kids Collection';

        return view('user.home', [
            'titlePage' => $titlePage,
            'products' => $products,
            'categories' => $categories
        ]);
    }

    /**
     * Menampilkan detail produk
     */
    public function detail($id)
    {
        // Gunakan 'category' agar konsisten
        $product = Product::with('category')->findOrFail($id);
        
        return view('user.detail', [
            'titlePage' => $product->name,
            'product' => $product
        ]);
    }
}
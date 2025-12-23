<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        Category::create([
            'name' => 'Men'
        ]);
        Category::create([
            'name' => 'Women'
        ]);
        Category::create([
            'name' => 'Kids'
        ]);

        // Men - 9 produk
        Product::create([
            'category_id' => 1,
            'name' => 'Sepatu Selop Tutup',
            'price' => 68000,
            'description' => "Sepatu tradisional Jawa yang menutupi seluruh bagian jari kaki hingga punggung kaki, namun terbuka di bagian tumit. Biasanya berbahan kulit atau beludru hitam mengkilap, sering digunakan dalam upacara adat keraton atau pernikahan agar terlihat sangat formal dan gagah.",
            'image_path' => 'men1.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kulit Ukir Jepara',
            'price' => 60000,
            'description' => "Sandal kulit asli dengan hiasan tatah atau ukiran motif flora khas Jepara pada bagian permukaannya. Memberikan kesan mewah dan seni tinggi saat dipakai ke acara formal.",
            'image_path' => 'men2.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Selop Kanvas/Bludru Hitam',
            'price' => 55000,
            'description' => "Alas kaki tertutup di bagian depan namun terbuka di bagian belakang. Biasanya berwarna hitam polos atau dengan sedikit sulaman emas minimalis, sering digunakan pria Jawa untuk beskap atau acara pernikahan.",
            'image_path' => 'men3.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kayu Bakiak Ukir',
            'price' => 50000,
            'description' => "Berbeda dengan bakiak biasa, versi ini memiliki kayu yang dihaluskan dan diukir di bagian sampingnya, dengan pengikat (strap) dari kulit sapi asli untuk kenyamanan ekstra.",
            'image_path' => 'men4.png'
        ]);
         Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kayu motif  batik',
            'price' => 59000,
            'description' => "Berbeda dengan biasa, versi ini memiliki kayu yang dihaluskan dan diukir di bagian sampingnya, dengan pengikat (strap) dari kulit sapi asli untuk kenyamanan ekstra.",
            'image_path' => 'men5.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kayu motif  batik',
            'price' => 59000,
            'description' => "Berbeda dengan biasa, versi ini memiliki kayu yang dihaluskan dan diukir di bagian sampingnya, dengan pengikat (strap) dari kulit sapi asli untuk kenyamanan ekstra.",
            'image_path' => 'men6.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kayu motif  batik',
            'price' => 59000,
            'description' => "Berbeda dengan biasa, versi ini memiliki kayu yang dihaluskan dan diukir di bagian sampingnya, dengan pengikat (strap) dari kulit sapi asli untuk kenyamanan ekstra.",
            'image_path' => 'men7.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kayu motif  batik',
            'price' => 59000,
            'description' => "Berbeda dengan biasa, versi ini memiliki kayu yang dihaluskan dan diukir di bagian sampingnya, dengan pengikat (strap) dari kulit sapi asli untuk kenyamanan ekstra.",
            'image_path' => 'men8.png'
        ]);
        Product::create([
            'category_id' => 1,
            'name' => 'Sandal Kayu motif  batik',
            'price' => 59000,
            'description' => "Berbeda dengan biasa, versi ini memiliki kayu yang dihaluskan dan diukir di bagian sampingnya, dengan pengikat (strap) dari kulit sapi asli untuk kenyamanan ekstra.",
            'image_path' => 'men9.png'
        ]);
        

        // Women - 3 produk
        Product::create([
            'category_id' => 2,
            'name' => 'Kelom Geulis (Tasikmalaya)',
            'price' => 68000,
            'description' => "Secara harfiah berarti sandal kayu yang cantik, Terbuat dari kayu mahoni atau albasia yang dipahat dengan motif bunga dan biasanya memiliki hak (heels), Bagian atasnya sering menggunakan kain bordir atau beludru.",
            'image_path' => 'women1.png'
        ]);
        Product::create([
            'category_id' => 2,
            'name' => 'Selop Bordir Payet',
            'price' => 60000,
            'description' => "Sandal tertutup depan yang dihiasi penuh dengan bordir benang emas dan payet (manik-manik). Sangat aesthetic dan elegan, biasanya dipadukan dengan kebaya Sunda atau Jawa.",
            'image_path' => 'women2.png'
        ]);
        Product::create([
            'category_id' => 2,
            'name' => 'Sandal Tarumpah (Klasik Sunda)',
            'price' => 55000,
            'description' => "Sandal tradisional khas Jawa Barat yang terbuat dari kulit sapi asli dengan desain jepit yang lebih lebar dan jahitan tangan yang sangat rapi. Memberikan kesan etnik yang kuat bagi pemakainya.",
            'image_path' => 'women3.png'
        ]);

        // Kids - 3 produk
        Product::create([
            'category_id' => 3,
            'name' => 'Kelom Anak Mini',
            'price' => 68000,
            'description' => "Versi kecil dari Kelom Geulis Tasikmalaya. Memiliki warna-warna yang lebih cerah dengan lukisan tangan motif kupu-kupu atau bunga agar disukai anak-anak.",
            'image_path' => 'kids1.png'
        ]);
        Product::create([
            'category_id' => 3,
            'name' => 'Selop Anak Batik',
            'price' => 55000,
            'description' => "Selop kecil yang menggunakan lapisan kain batik motif parang atau sogan di bagian luarnya. Cocok digunakan anak-anak saat acara kartinian atau festival budaya di sekolah.",
            'image_path' => 'kids1.png'
        ]);
        Product::create([
            'category_id' => 3,
            'name' => 'Sandal Kulit Jari',
            'price' => 50000,
            'description' => "Sandal kulit dengan pelindung jari di bagian depan agar aman bagi anak-anak saat berjalan, namun tetap menggunakan material kulit tradisional yang awet dan tidak panas.",
            'image_path' => 'kids3.png'
        ]);

        Promo::create([
            'name' => 'promonatal',
            'promo' => 10000
        ]);
        Promo::create([
            'name' => 'promonyepi',
            'promo' => 30000
        ]);
    }
}

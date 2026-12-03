<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Super Admin (Pengelola Mabitpreneur)
        User::create([
            'name' => 'Super Admin Mabitpreneur',
            'email' => 'admin@mabitpreneur.test',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '081200000001',
        ]);

        // 2. Akun Seller (Mahasiswa Penjual) & Tokonya
        $seller = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'seller@mabitpreneur.test',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '081200000002',
            'province_id' => 9, // Jawa Barat
            'city_id' => 79,    // Kota Bogor
            'address' => 'Jl. Tol Jagorawi No. 1, Ciawi, Bogor',
        ]);

        $store = Store::create([
            'user_id' => $seller->id,
            'name' => 'Mabit Merch & Kuliner',
            'slug' => 'mabit-merch-kuliner',
            'description' => 'Produk kreatif dan kuliner buatan mahasiswa komunitas Bina Tauhid.',
            'province_id' => 9,
            'city_id' => 79,
            'address' => 'Kampus Bina Tauhid, Ciawi, Bogor',
            'is_verified' => true,
        ]);

        // 3. Akun Customer (Pembeli)
        User::create([
            'name' => 'Siti Aisyah',
            'email' => 'customer@mabitpreneur.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081200000003',
            'province_id' => 9,
            'city_id' => 78, // Kabupaten Bogor
            'address' => 'Jl. Raya Cibinong No. 45, Kabupaten Bogor',
        ]);

        // 4. Kategori Produk
        $kuliner = Category::create(['name' => 'Kuliner & Snack', 'slug' => 'kuliner-snack']);
        $fashion = Category::create(['name' => 'Fashion & Merch', 'slug' => 'fashion-merch']);
        $buku = Category::create(['name' => 'Buku & ATK', 'slug' => 'buku-atk']);

        // 5. Contoh Produk
        Product::create([
            'store_id' => $store->id,
            'category_id' => $fashion->id,
            'name' => 'Kaos Komunitas Mabitpreneur Cotton Combed 24s',
            'slug' => 'kaos-komunitas-mabitpreneur-24s',
            'description' => 'Kaos eksklusif komunitas mahasiswa Bina Tauhid berbahan cotton combed 24s adem dan nyaman.',
            'price' => 85000,
            'stock' => 25,
            'weight' => 250,
            'is_active' => true,
        ]);

        Product::create([
            'store_id' => $store->id,
            'category_id' => $kuliner->id,
            'name' => 'Keripik Pisang Coklat Lumer Khas Bogor (200gr)',
            'slug' => 'keripik-pisang-coklat-lumer-bogor',
            'description' => 'Camilan renyah dengan balutan coklat premium buatan UMKM mahasiswa.',
            'price' => 22000,
            'stock' => 40,
            'weight' => 250,
            'is_active' => true,
        ]);

        Product::create([
            'store_id' => $store->id,
            'category_id' => $buku->id,
            'name' => 'Planner Harian Mahasiswa Produktif A5',
            'slug' => 'planner-harian-mahasiswa-produktif-a5',
            'description' => 'Buku agenda target kuliah, hafalan, dan bisnis mahasiswa untuk 6 bulan.',
            'price' => 45000,
            'stock' => 15,
            'weight' => 350,
            'is_active' => true,
        ]);
    }
}
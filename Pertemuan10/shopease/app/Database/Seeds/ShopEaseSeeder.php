<?php

namespace Database\Seeds;

use CodeIgniter\Database\Seeder;

class ShopEaseSeeder extends Seeder
{
    public function run()
    {
        // Kategori
        $this->db->table('categories')->insertBatch([
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Peralatan elektronik dan gadget', 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Pakaian dan sepatu', 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Aksesoris pendukung', 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s')],
        ]);

        // Produk
        $this->db->table('products')->insertBatch([
            ['category_id' => 1, 'name' => 'Wireless Headphone', 'slug' => 'wireless-headphone', 'description' => 'Headphone Bluetooth berkualitas tinggi', 'price' => 299000, 'stock' => 20, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 2, 'name' => 'Sneakers Casual', 'slug' => 'sneakers-casual', 'description' => 'Sepatu casual pria nyaman dipakai', 'price' => 350000, 'stock' => 15, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 1, 'name' => 'Smart Watch', 'slug' => 'smart-watch', 'description' => 'Jam tangan digital dengan fitur kesehatan', 'price' => 450000, 'stock' => 10, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 3, 'name' => 'Tas Ransel', 'slug' => 'tas-ransel', 'description' => 'Tas ransel untuk aktivitas sehari-hari', 'price' => 180000, 'stock' => 25, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 2, 'name' => 'Kaos Polos', 'slug' => 'kaos-polos', 'description' => 'Kaos polos bahan katun berkualitas', 'price' => 75000, 'stock' => 50, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 1, 'name' => 'Powerbank 20000mAh', 'slug' => 'powerbank-20000mah', 'description' => 'Powerbank kapasitas besar untuk mobilitas', 'price' => 220000, 'stock' => 18, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 3, 'name' => 'Tumbler Stainless', 'slug' => 'tumbler-stainless', 'description' => 'Tumbler tahan panas dan dingin', 'price' => 95000, 'stock' => 30, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 1, 'name' => 'Mouse Wireless', 'slug' => 'mouse-wireless', 'description' => 'Mouse wireless ergonomis untuk komputer', 'price' => 120000, 'stock' => 35, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 2, 'name' => 'Jam Tangan Pria', 'slug' => 'jam-tangan-pria', 'description' => 'Jam tangan analog gaya klasik', 'price' => 310000, 'stock' => 12, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['category_id' => 3, 'name' => 'Dompet Kulit', 'slug' => 'dompet-kulit', 'description' => 'Dompet kulit asli untuk pria dan wanita', 'price' => 150000, 'stock' => 22, 'image' => null, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ]);

        // User admin default
        $this->db->table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@shopease.id',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'phone' => '08123456789',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // User customer default
        $this->db->table('users')->insert([
            'name' => 'Customer',
            'email' => 'customer@shopease.id',
            'password_hash' => password_hash('customer123', PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => '08123456780',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}

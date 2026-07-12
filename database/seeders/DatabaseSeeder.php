<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        \App\Models\User::create([
            'name' => 'Admin HAKUDA',
            'email' => 'admin@hakuda.com',
            'password' => bcrypt('123456'),
            'role' => 1,
            'phone' => '0123456789',
            'address' => '123 Gundam Street',
        ]);

        // Normal User
        \App\Models\User::create([
            'name' => 'Test User',
            'email' => 'user@hakuda.com',
            'password' => bcrypt('123456'),
            'role' => 0,
            'phone' => '0987654321',
            'address' => '456 Zaku Avenue',
        ]);

        // Categories
        $categories = ['Gundam MG', 'Gundam HG', 'Gundam RG', 'Gundam PG', 'Phụ kiện', 'Công cụ mài lắp'];
        foreach ($categories as $cat) {
            \App\Models\Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
                'description' => 'Chuyên mục ' . $cat,
            ]);
        }

        // Products
        $products = [
            ['name' => 'Gundam Barbatos MG', 'price' => 1200000, 'img' => 'gundam_red.png', 'cat' => 1],
            ['name' => 'Gundam Exia HG', 'price' => 450000, 'img' => 'gundam_blue.png', 'cat' => 2],
            ['name' => 'Gundam Unicorn RG', 'price' => 850000, 'img' => 'gundam_black.png', 'cat' => 3],
            ['name' => 'Zaku II HG', 'price' => 350000, 'img' => 'gundam_zaku.png', 'cat' => 2],
            ['name' => 'Gundam Strike Freedom PG', 'price' => 5500000, 'img' => 'gundam_blue.png', 'cat' => 4],
        ];

        foreach($products as $p) {
            \App\Models\Product::create([
                'category_id' => $p['cat'],
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'price' => $p['price'],
                'price_sale' => $p['price'] * 0.9,
                'image' => $p['img'],
                'summary' => 'Mô hình lắp ráp cao cấp ' . $p['name'] . '. Chi tiết tinh xảo.',
                'description' => 'Mô tả chi tiết về ' . $p['name'] . '...',
                'stock' => rand(5, 50),
                'views' => rand(10, 200),
            ]);
        }

        DB::table('articles')->insert([
            [
                'title' => 'Khám phá chi tiết mẫu Gundam RG Hi-Nu',
                'slug' => 'kham-pha-chi-tiet-mau-gundam-rg-hi-nu',
                'summary' => 'Đánh giá chân thực về một trong những mẫu RG đẹp nhất mọi thời đại.',
                'content' => '<p>Nội dung chi tiết đánh giá mô hình Gundam RG Hi-Nu. Đây là một mẫu có thiết kế đột phá, trang bị đầy đủ vũ khí và độ chi tiết cực cao.</p>',
                'image' => 'article_1.png',
                'is_active' => 1,
                'views' => 1250,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Hướng dẫn kẻ lằn chìm (Panel Line) cho người mới',
                'slug' => 'huong-dan-ke-lan-chim-panel-line-cho-nguoi-moi',
                'summary' => 'Cách sử dụng bút Gundam Marker và Tamiya Panel Line Accent.',
                'content' => '<p>Kẻ lằn chìm giúp làm nổi bật các chi tiết cơ khí trên mô hình của bạn. Hãy cùng xem hướng dẫn chi tiết từng bước nhé.</p>',
                'image' => 'article_2.png',
                'is_active' => 1,
                'views' => 980,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        DB::table('vouchers')->insert([
            [
                'code' => 'HAKUDA50K',
                'discount_type' => 2, // Fixed amount
                'discount_value' => 50000,
                'min_order_value' => 500000,
                'max_discount' => null,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => 1,
                'expires_at' => now()->addDays(30),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'GIAM10PT',
                'discount_type' => 1, // Percentage
                'discount_value' => 10,
                'min_order_value' => 0,
                'max_discount' => 200000,
                'usage_limit' => 50,
                'used_count' => 0,
                'is_active' => 1,
                'expires_at' => now()->addDays(15),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

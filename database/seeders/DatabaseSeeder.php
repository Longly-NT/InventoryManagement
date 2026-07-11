<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_admin')->insert([
            ['admin_id' => 1, 'admin_name' => 'Bunlong',  'admin_img' => '', 'admin_email' => 'LongLong@inventory.com', 'admin_password' => bcrypt('password'), 'admin_phone' => '12345678', 'admin_createat' => now()],
            ['admin_id' => 2, 'admin_name' => 'Senghab',  'admin_img' => '', 'admin_email' => 'HabHab@inventory.com',  'admin_password' => bcrypt('password'), 'admin_phone' => '98765432', 'admin_createat' => now()],
            ['admin_id' => 3, 'admin_name' => 'NangNang', 'admin_img' => '', 'admin_email' => 'NangNang@inventory.com','admin_password' => bcrypt('password'), 'admin_phone' => '11223344', 'admin_createat' => now()],
        ]);

        DB::table('tbl_categories')->insert([
            ['category_id' => 1, 'category_name' => 'Electronics',       'category_createat' => now()],
            ['category_id' => 2, 'category_name' => 'Clothing',          'category_createat' => now()],
            ['category_id' => 3, 'category_name' => 'Food & Beverages',  'category_createat' => now()],
            ['category_id' => 4, 'category_name' => 'Stationery',        'category_createat' => now()],
            ['category_id' => 5, 'category_name' => 'Household',         'category_createat' => now()],
        ]);

        DB::table('tbl_supplier')->insert([
            ['supplier_id' => 1, 'supplier_name' => 'Tech World Co.',   'supplier_img' => '', 'supplier_phone' => '023456789', 'supplier_email' => 'techworld@supply.com',  'category_id' => 1],
            ['supplier_id' => 2, 'supplier_name' => 'Fashion Hub Ltd.', 'supplier_img' => '', 'supplier_phone' => '012987654', 'supplier_email' => 'fashionhub@supply.com', 'category_id' => 2],
            ['supplier_id' => 3, 'supplier_name' => 'FreshMart Supply', 'supplier_img' => '', 'supplier_phone' => '016543210', 'supplier_email' => 'freshmart@supply.com',  'category_id' => 3],
            ['supplier_id' => 4, 'supplier_name' => 'Office Pro Store', 'supplier_img' => '', 'supplier_phone' => '017123456', 'supplier_email' => 'officepro@supply.com',  'category_id' => 4],
        ]);

        DB::table('tbl_product')->insert([
            ['product_id' => 1, 'product_name' => 'Laptop HP 15',          'product_price' => 1250.00, 'product_img' => 'laptop_hp15.jpg',   'category_id' => 1, 'product_createat' => now(), 'product_quantity' => 28,  'product_status' => 'In-stock',  'supplier_id' => 1],
            ['product_id' => 2, 'product_name' => 'T-Shirt Blue L',        'product_price' => 12.50,   'product_img' => 'tshirt_blue.jpg',   'category_id' => 2, 'product_createat' => now(), 'product_quantity' => 100, 'product_status' => 'In-stock',  'supplier_id' => 2],
            ['product_id' => 3, 'product_name' => 'Rice 5kg Jasmine',      'product_price' => 8.75,    'product_img' => 'rice_5kg.jpg',      'category_id' => 3, 'product_createat' => now(), 'product_quantity' => 200, 'product_status' => 'In-stock',  'supplier_id' => 3],
            ['product_id' => 4, 'product_name' => 'Ballpen Black (12pk)',  'product_price' => 2.00,    'product_img' => 'ballpen_black.jpg', 'category_id' => 4, 'product_createat' => now(), 'product_quantity' => 500, 'product_status' => 'In-stock',  'supplier_id' => 4],
            ['product_id' => 5, 'product_name' => 'Samsung Galaxy A55',    'product_price' => 650.00,  'product_img' => 'samsung_a55.jpg',   'category_id' => 1, 'product_createat' => now(), 'product_quantity' => 4,   'product_status' => 'Low-stock', 'supplier_id' => 1],
        ]);

        DB::table('tbl_stock')->insert([
            ['stock_id' => 1, 'product_id' => 1, 'stock_status' => 'In-stock',  'stock_price' => 1000.00, 'stock_quantity' => 28, 'admin_id' => 1, 'supplier_id' => 1],
            ['stock_id' => 2, 'product_id' => 2, 'stock_status' => 'In-stock',  'stock_price' => 7.00,    'stock_quantity' => 100,'admin_id' => 1, 'supplier_id' => 2],
            ['stock_id' => 3, 'product_id' => 3, 'stock_status' => 'In-stock',  'stock_price' => 6.00,    'stock_quantity' => 200,'admin_id' => 2, 'supplier_id' => 3],
            ['stock_id' => 4, 'product_id' => 5, 'stock_status' => 'Low-stock', 'stock_price' => 520.00,  'stock_quantity' => 4,  'admin_id' => 2, 'supplier_id' => 1],
        ]);

        DB::table('tbl_stock_transaction')->insert([
            ['transaction_id' => 1, 'stock_id' => 1, 'transaction_status' => 'In-stock',     'transaction_value' => 1000.00, 'transaction_quantity' => 30, 'admin_id' => 1, 'supplier_id' => 1],
            ['transaction_id' => 2, 'stock_id' => 4, 'transaction_status' => 'In-stock',     'transaction_value' => 520.00,  'transaction_quantity' => 5,  'admin_id' => 2, 'supplier_id' => 1],
            ['transaction_id' => 3, 'stock_id' => 2, 'transaction_status' => 'In-stock',     'transaction_value' => 7.00,    'transaction_quantity' => 100,'admin_id' => 1, 'supplier_id' => 2],
            ['transaction_id' => 4, 'stock_id' => 1, 'transaction_status' => 'Out-of-stock', 'transaction_value' => 1250.00, 'transaction_quantity' => 2,  'admin_id' => 1, 'supplier_id' => 1],
        ]);
    }
}

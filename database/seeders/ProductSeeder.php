<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Brand;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $data = [
            'Electronics' => [
                'Smartphones' => ['Samsung', ['Galaxy S24 Ultra', 'Galaxy A55']],
                'Laptops' => ['Dell', ['XPS 13', 'Inspiron 15']],
            ],
            'Fashion' => [
                'Men\'s Clothing' => ['Levi\'s', ['501 Jeans', 'Trucker Jacket']],
                'Footwear' => ['Nike', ['Air Force 1', 'Air Max 90']],
            ],
            'Home Appliances' => [
                'Refrigerators' => ['Whirlpool', ['265L Double Door', '360L Triple Door']],
                'Microwaves' => ['Samsung', ['28L Convection', '23L Solo']],
            ],
            'Beauty & Personal Care' => [
                'Skincare' => ['Neutrogena', ['Hydro Boost Gel', 'Deep Clean Face Wash']],
                'Makeup' => ['Maybelline', ['Fit Me Foundation', 'Colossal Kajal']],
            ],
            'Grocery' => [
                'Dairy Products' => ['Amul', ['Amul Butter', 'Amul Cheese']],
                'Snacks' => ['Lay’s', ['Classic Salted', 'Magic Masala']],
            ],
        ];

        foreach ($data as $categoryName => $subcategories) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);

            foreach ($subcategories as $subName => [$brandName, $products]) {
                $subcategory = Subcategory::create([
                    'category_id' => $category->id,
                    'name' => $subName,
                    'status' => 1,
                    'slug' => Str::slug($subName),
                ]);

                $brand = Brand::firstOrCreate(
                    [
                        'name' => $brandName,
                        'status' => 1,
                    ],
                    
                    ['slug' => Str::slug($brandName)]
                );

                foreach ($products as $productName) {
                    Product::create([
                        'category_id' => $category->id,
                        'sub_category_id' => $subcategory->id,
                        'brand_id' => $brand->id,
                        'title' => $productName,
                        'slug' => Str::slug($productName),
                        'sku' => strtoupper(Str::random(8)),
                        'barcode' => rand(100000000000, 999999999999),
                        'track_qty' => true,
                        'status' => 1,
                        'qty' => rand(10, 100),
                        'price' => rand(100, 999),
                        'description' => $productName . ' description',
                    ]);
                }
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $data = [
        ['Main Dishes', 'الأطباق الرئيسية', [
            ['Grilled Chicken', 'دجاج مشوي', 35.00],
            ['Beef Burger', 'برجر لحم', 28.00],
            ['Kabsa', 'كبسة', 32.00],
        ]],
        ['Drinks', 'المشروبات', [
            ['Orange Juice', 'عصير برتقال', 12.00],
            ['Coffee', 'قهوة', 10.00],
        ]],
        ['Desserts', 'الحلويات', [
            ['Cheesecake', 'تشيز كيك', 18.00],
            ['Kunafa', 'كنافة', 20.00],
        ]],
    ];

    foreach ($data as [$en, $ar, $items]) {
        $category = Category::firstOrCreate(['name_en' => $en], ['name_ar' => $ar]);

        foreach ($items as [$itemEn, $itemAr, $price]) {
            $category->menuItems()->firstOrCreate(
                ['name_en' => $itemEn],
                ['name_ar' => $itemAr, 'price' => $price, 'is_available' => true]
            );
        }
    }
}
}

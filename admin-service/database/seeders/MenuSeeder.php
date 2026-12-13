<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Safe to run more than once (firstOrCreate by English name).
     */
    public function run(): void
    {
        $data = [
            ['Main Dishes', 'الأطباق الرئيسية', [
                ['Grilled Chicken', 'دجاج مشوي', 35.00],
                ['Beef Burger', 'برجر لحم', 28.00],
                ['Kabsa', 'كبسة', 32.00],
                ['Mandi', 'مندي', 38.00],
                ['Grilled Salmon', 'سلمون مشوي', 45.00],
                ['Lamb Chops', 'ريش غنم', 55.00],
            ]],
            ['Drinks', 'المشروبات', [
                ['Orange Juice', 'عصير برتقال', 12.00],
                ['Coffee', 'قهوة', 10.00],
                ['Arabic Tea', 'شاي عربي', 8.00],
                ['Lemon Mint', 'ليمون بالنعناع', 14.00],
                ['Mineral Water', 'مياه معدنية', 3.00],
            ]],
            ['Desserts', 'الحلويات', [
                ['Cheesecake', 'تشيز كيك', 18.00],
                ['Kunafa', 'كنافة', 20.00],
                ['Umm Ali', 'أم علي', 17.00],
                ['Chocolate Cake', 'كيكة الشوكولاتة', 19.00],
            ]],
            ['Appetizers', 'المقبلات', [
                ['Hummus', 'حمص', 14.00],
                ['Fattoush', 'فتوش', 16.00],
                ['Samosa', 'سمبوسة', 12.00],
                ['Mutabbal', 'متبل', 14.00],
            ]],
            ['Soups', 'الشوربات', [
                ['Lentil Soup', 'شوربة عدس', 13.00],
                ['Chicken Soup', 'شوربة دجاج', 15.00],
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

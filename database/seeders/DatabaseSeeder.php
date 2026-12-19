<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = new User;
        $user->name = 'Admin';
        $user->email = 'admin@store.test';
        $user->password = 'password';
        $user->save();

        $data = [
            'إلكترونيات' => ['هاتف ذكي' => 1200, 'سماعات لاسلكية' => 150, 'شاحن سريع' => 45, 'ساعة ذكية' => 380],
            'ملابس' => ['قميص قطني' => 60, 'بنطال جينز' => 95, 'جاكيت شتوي' => 220],
            'أدوات منزلية' => ['خلاط كهربائي' => 175, 'مكواة بخار' => 130, 'طقم أواني' => 310, 'غلاية ماء' => 70],
            'قرطاسية' => ['دفتر جامعي' => 8, 'أقلام حبر' => 12, 'حقيبة ظهر' => 85],
        ];

        foreach ($data as $categoryName => $products) {
            $category = new Category;
            $category->name = $categoryName;
            $category->save();

            foreach ($products as $name => $price) {
                $product = new Product;
                $product->category_id = $category->id;
                $product->name = $name;
                $product->price = $price;
                $product->quantity = rand(0, 50);
                $product->description = 'منتج من صنف '.$categoryName;
                $product->save();
            }
        }
    }
}

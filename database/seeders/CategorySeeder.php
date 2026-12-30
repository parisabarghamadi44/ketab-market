<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'برنامه نویسی',
                'slug' => 'programming',
                'description' => 'کتاب های آموزش برنامه نویسی'
            ],
            [
                'name' => 'شبکه و امنیت',
                'slug' => 'network-security',
                'description' => 'کتاب های شبکه و امنیت'
            ],
            [
                'name' => 'هوش مصنوعی',
                'slug' => 'artificial-intelligence',
                'description' => 'کتاب های هوش مصنوعی'
            ],
            [
                'name' => 'طراحی وب',
                'slug' => 'web-design',
                'description' => 'کتاب های طراحی وب'
            ],
            [
                'name' => 'پایگاه داده',
                'slug' => 'database',
                'description' => 'کتاب های پایگاه داده'
            ],
            [
                'name' => 'سایر',
                'slug' => 'other',
                'description' => 'سایر موضوعات کتاب'
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
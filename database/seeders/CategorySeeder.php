<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'الملابس',
            'الأجهزة الكهربائية',
            'الكمبيوتر وملحقاته',
            'الهواتف',
            'ألعاب الأطفال',
            'ألعاب الفيديو',
            'الساعات',
            'المفروشات',
            'الكتب',
        ];

        foreach ($names as $i => $name) {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($name, '-') ?: 'cat-'.($i + 1)],
                [
                    'name' => $name,
                    'description' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }
    }
}


<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'پوست خشک',
                'color_code' => '#8C0F57'
            ],
            [
                'name' => 'چین و چروک',
                'color_code' => '#0098A7'

            ],
            [
                'name' => 'جوش‌ و جای جوش',
                'color_code' => '#74BC1F'

            ],
            [
                'name' => 'لک روی پوست',
                'color_code' => '#555195'

            ],
            [
                'name' => 'خارش پوست کف سر',
                'color_code' => '#555195'

            ],
            [
                'name' => 'چربی مو',
                'color_code' => '#74BC1F'

            ],
            [
                'name' => 'ریزش مو',
                'color_code' => '#0098A7'

            ],
            [
                'name' => 'شوره مو',
                'color_code' => '#8C0F57'

            ],
        ];

        foreach ($categories as $index => $category){

            Category::add(
                $category['name'],
                storage_path( 'images/categories/icon/' . ($index + 1) . '.png'),
                storage_path( 'images/categories/picture/' . ($index + 1) . '.png'),
                $category['color_code']
            );

        }
    }
}

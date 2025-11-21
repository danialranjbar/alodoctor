<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ModelType;
use App\Models\Post;
use App\Models\Question;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModelTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ModelType::create([
            'name' => Category::class
        ]);
//        ModelType::create([
//            'name' => Docktor::class
//        ]);
        ModelType::create([
            'name' => Question::class
        ]);
        ModelType::create([
            'name' => Post::class
        ]);
//        ModelType::create([
//            'name' => \App\Http\Controllers\BLog\CategoryController::class
//        ]);




    }
}

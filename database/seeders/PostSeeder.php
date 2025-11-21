<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $post = [
            'title' => 'عنوان مقاله',
            'short_description' => 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون'
            . 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون',
            'description' =>
                'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون'
            .'<h3>عنوان یک</h3>'
                .'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون'
            .'<h3>عنوان دو</h3>'
                .'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون'
            .'<h3>عنوان سه</h3>'
                .'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون'
            .'<h3>عنوان چهار</h3>'
                .'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون'
            ,
            'category_id' => 1,
            'picture_path' =>  storage_path( 'images/7eb3df5f4db060325eb7a2ee62793db7.png'),
        ];

        for($i = 1; $i < 11; $i++){
            for($j = 0 ; $j < 8; $j++){
                $description =
                    $post['description'] .
                    '<div class="highlight my-4">' .
                    $post['short_description'] .
                    '</div>' .
                    $post['description'];
                Post::add(
                    $post['title'] . $j . $i,
                    $description,
                    $post['short_description'],
                    $j+1,
                    $post['picture_path'],
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{

    private function rmDir($path){
        if(!is_dir($path)){
            return;
        }
        $files = glob($path . '/*');
        foreach($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
            if(is_dir($file)){
                $this->rmDir($file);
            }
        }
        rmdir($path);
    }
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->rmDir(Storage::disk('local')->path('question'));
        $this->rmDir(Storage::disk('public')->path('images'));

        $this->call([
            AnswerTypeSeeder::class,
            StatusSeeder::class,
            FileTypeSeeder::class,
            QuestionTypeSeeder::class,
            ModelTypeSeeder::class,
            CategorySeeder::class,
            UserTypeSeeder::class,
            UserSeeder::class,
            QuestionSeeder::class,
            PostSeeder::class,
        ]);
    }
}

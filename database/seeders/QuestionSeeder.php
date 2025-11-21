<?php

namespace Database\Seeders;

use App\Models\File;
use App\Models\FileType;
use App\Models\Question;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for($i = 1; $i < 8; $i++){
            for($j = 1; $j < 10; $j++){
                $question = Question::Add(
                    2,
                    $i,
                    Question::QUESTION_TYPE_PUBLIC,
                    ' برای جلوگیری از چین چروک چه کار کنم؟'
                );
                $file_path = storage_path( 'images/7eb3df5f4db060325eb7a2ee62793db7.png');
                $file_name = basename($file_path);
                $file = File::upload(
                    $file_name,
                    $file_path,
                    false,
                    false,
                    'question/1/'
                );
                $question->images()->sync([$file->id]);
                $file->notIsTemp();
                srand(time());
                if(rand(0,10) < 5){
                    $question->active();
                    if(rand(0,10) < 5) {
                        $question->DoctorAnswer(
                            3,
                            ' توضیحات ارسالی کامل نمی باشد' . $j . $i
                        );
                    }
                }
            }

        }
    }
}

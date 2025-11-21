<?php

namespace Database\Seeders;

use App\Models\AnswerType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnswerTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AnswerType::create([
            'name' => 'patient'
        ]);
        AnswerType::create([
            'name' => 'doctor'
        ]);

    }
}

<?php

namespace Database\Seeders;

use App\Models\UserType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UserType::create([
            'name' => 'Doctor'
        ]);
        UserType::create([
            'name' => 'Patient'
        ]);
        UserType::create([
            'name' => 'Admin'
        ]);


    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::AddAdmin(
            'admin',
            '09367802379',
            User::Status_ACTIVE
        );
        User::AddPatient(
            'test',
//            'test',
            '09990000000',
//            '123qwe',
            User::Status_ACTIVE
        );

        $doctor_image_path = storage_path('images/e2e01fe767b7b92e05260ff51820c2e3.png');
        for($i=0; $i < 20; $i++){
            $mobile = '099900000';
            $mobile_suffix = '0' . ($i+1);
            $mobile_suffix = substr($mobile_suffix, strlen($mobile_suffix) -2, 2);
            $mobile .= $mobile_suffix;
            User::AddDoctor(
                'doctor ' . $i,
//                $i,
                $mobile ,
//                '123qwe',
                'پزشک عمومی',
                User::Status_ACTIVE,
                $doctor_image_path
            );
        }

    }
}

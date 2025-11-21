<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(){
        $navigation = [
            [
                'title' => 'خانه',
                'url' => route('home'),
            ],
            [
                'title' => 'لیست پزشکان',
                'url' => route('doctor.list'),
            ],
        ];
        return view('doctor',[
            'navigation' => $navigation,
            'title' => 'لیست پزشکان',
            'subtitle' => '',
        ]);
    }
    public function show($doctor_id){
        $filters['doctor_id'] = $doctor_id;
        $doctor = User::getDoctor($doctor_id);
        if(!$doctor instanceof User){
            abort(404);
        }
        $navigation = [
            [
                'title' => 'خانه',
                'url' => route('home'),
            ],
            [
                'title' => 'لیست پزشکان',
                'url' => route('doctor.list'),
            ],
            [
                'title' => 'دکتر ' . $doctor->getFullName(),
                'url' => route('doctor.show',['doctor_id' => $doctor->id]),
            ],

        ];
        return view('question_list',[
            'filters' => $filters,
            'title' => 'دکتر ' . $doctor->getFullName(),
            'page' => 'doctor-single',
            'background' => '#5A0737',
            'sub_title' => $doctor->title,
            'navigation'=> []
            ]);
    }

}

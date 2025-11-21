<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class DashboardController extends Controller
{
    public function index(){

        return view('dashboard.profile');
    }

    public function question(){

//        if(auth()->user()->user_type_id === User::TYPE_USER_DOCTOR){
//            return view('dashboard.doctor.dashboard');
//        }

        if(auth()->user()->isPatient()){
            return view('dashboard.questions', [
                'filters' => [
                    'user_id' => auth()->id()
                ]
            ]);
        }
        return view('dashboard.questions', [
            'filters' => [
//                'doctor_id' => auth()->id(),
                'is_answered' => 0
            ]
        ]);
    }



    public function store(Request $request){

        if(auth()->user()->user_type_id === User::TYPE_USER_DOCTOR){

        }
        else{
            $user = auth()->user();
            if($request->has('full_name')){
                $user->full_name = $request->get('full_name');
            }
            if($request->has('province')){
                $user->province = $request->get('province');
            }
            if($request->has('city')){
                $user->city = $request->get('city');
            }
            if($request->has('birthday')){
                $user->birthday = Jalalian::fromFormat('Y/m/d', $request->get('birthday'))->toCarbon()->format('Y-m-d') ;
            }
            if($request->has('gender')){
                $user->gender = $request->get('gender');
            }
            $user->save();
        }
        return redirect(route('dashboard.index'));

    }




}

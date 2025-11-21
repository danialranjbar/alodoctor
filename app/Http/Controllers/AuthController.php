<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
   public function index()
   {
       Session::forget('mobile');
        return view('auth.index');
   }
   public function logout()
   {
       \auth()->logout();
        return redirect(route('home'));
   }


   public function check(Request $request)
   {
       $data = $request->all();
       if(!empty($data['mobile'])){
           $data['mobile'] =  User::convert($data['mobile']);
       }
       $validate = Validator::make($data,[
           'mobile' =>[
               'required',
               'numeric',
               'digits:11'
           ]
       ]);
       if($validate->fails()){
           return response()->json([
               'error' => 'فیلد موبایل قابل قبول نیست',
               'csrf_token' => csrf_token()
           ]);
       }
       $mobile = $data['mobile'];
       $user = User::getUserWithMobile($mobile);
       Session::put('mobile', $mobile);
       if(!$user instanceof User){
           return response()->json([
               'register' => true,
               'mobile' => $mobile,
               'csrf_token' => csrf_token()
           ]);
       }
       $user->sendOtp();
       return response()->json([
           'login' => 'کد با موفقیت ارسال شد',
           'mobile' => $mobile,
           'csrf_token' => csrf_token()
       ]);

   }

   public function register(Request $request)
   {
       $validate = Validator::make($request->all(), [
           'full_name' =>[
               'required',
               'min:3'
           ],
       ]);
       if($validate->fails()){
           return response()->json([
               'error' => 'فیلد نام قابل قبول نیست',
               'csrf_token' => csrf_token()
           ]);
       }
       if(!Session::has('mobile')){
           return response()->json([
               'error' => 'خطا در شماره همراه',
               'check' => true,
               'csrf_token' => csrf_token()
           ]);
       }


       $user = User::AddPatient(
           $request->full_name,
           Session::get('mobile')
       );
       $user->sendOtp();
       return response()->json([
           'success' => 'با موفقیت ثبت نام شدید',
           'csrf_token' => csrf_token()
       ]);

   }

   public function login(Request $request)
   {
       $validate = Validator::make($request->all(), [
           'otp' =>[
               'required',
               'numeric',
               'digits:4',
           ],
       ]);
       if($validate->fails()){
           return response()->json([
               'error' => 'فیلد کد قابل قبول نیست',
               'csrf_token' => csrf_token()
           ]);
       }
       if(!Session::has('mobile')){
           return response()->json([
               'error' => 'خطا در شماره همراه',
               'check' => true,
               'csrf_token' => csrf_token()
           ]);
       }
       $mobile = Session::get('mobile');
       Session::forget('mobile');
       $user = User::getUserWithMobile($mobile);
       if(!$user instanceof User){
           return response()->json([
               'error' => 'خطایی رخ داده است',
               'csrf_token' => csrf_token()
           ]);
       }
       if(Hash::check($request->get('otp'), $user->otp)){
           Auth::login($user);
           return response()->json([
               'success' => 'با موفقیت وارد شدید'
           ]);
       }
       return response()->json([
           'error' => 'خطایی رخ داده است',
           'csrf_token' => csrf_token()
       ]);

   }

}

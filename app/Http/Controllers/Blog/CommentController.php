<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Helper\Sms;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\FlareClient\Http\Exceptions\NotFound;

class CommentController extends Controller
{
    public function store(Request $request){
        $validate = Validator::make($request->all(),[
            'otp' =>[
                'required',
                'numeric',
                'digits:4'
            ],
        ]);
        if($validate->fails()){
            return response()->json([
                'error' => $validate->errors()->first(),
                'csrf_token' => csrf_token()
            ]);
        }
        if(!session()->has('comment_detail')){
            return response()->json([
                'error' => 'خطایی رخ داده است مجددا تلاش نمایید',
                'csrf_token' => csrf_token()
            ]);
        }
        $detail = session()->get('comment_detail');
        if($detail['expire'] < time()){
            return response()->json([
                'error' => 'کد منقضی شده است',
                'csrf_token' => csrf_token()
            ]);
        }
//        return response()->json([
//            $detail,
//            $detail['code'],
//            md5($detail['expire'] . $request->get('code') . $detail['mobile'])
//        ]);
        if($detail['code'] !== md5($detail['expire'] . $request->get('otp') . $detail['mobile']) ){
            return response()->json([
                'error' => 'کد اشتباه می باشد',
                'csrf_token' => csrf_token()
            ]);
        }
        try {
            $post = Post::getWithId($detail['id']);
        }
        catch (NotFound $e){
            return response()->json([
                'error' => 'پست یافت نشد.',
                'csrf_token' => csrf_token()
            ]);
        }
        session()->remove('comment_detail');
        $post->addComment(
            $detail['name'],
            $detail['mobile'],
            $detail['comment'],
        );
        return response()->json([
            'success' => 'نظر شما با موفقیت ثبت شد بعد از تایید نمایش داده خواهد شد.',
            'csrf_token' => csrf_token()
        ]);
    }

    public function otp(Request $request, $id){
        $validate = Validator::make($request->all(),[
            'name' =>[
                'required',
                'min:4'
            ],
            'mobile' =>[
                'required',
                'numeric',
                'digits:11'
            ],
            'comment' =>[
                'required',
                'min:10'
            ],
        ]);
        if($validate->fails()){
            return response()->json([
                'error' => $validate->errors()->first(),
                'csrf_token' => csrf_token()
            ]);
        }
        $mobile = '0' . (int)$request->get('mobile');
        if(strlen($mobile) !== 11){
            return response()->json([
                'error' => 'فیلد موبایل قابل قبول نیست',
                'csrf_token' => csrf_token()
            ]);
        }
        try {
            Post::getWithId($id);
        }
        catch (NotFound $e){
            return response()->json([
                'error' => 'پست یافت نشد.',
                'csrf_token' => csrf_token()
            ]);
        }

        $code = rand(1000,9999);
        $expire = time() +120;
        if(config('app.env') === 'local'){
            $code = 1234;
        }
        session()->put('comment_detail', [
            'name' => $request->name,
            'mobile' => $request->mobile,
            'comment' => $request->comment,
            'code' => md5($expire . $code . $mobile),
            'expire' => $expire,
            'id' => $id
        ]);

        Sms::sendVerificationSms($request->mobile, $code);

        return response()->json([
            'success' => 'کد با موفقیت ارسال شد',
            'code' => $code,
            'csrf_token' => csrf_token()
        ]);
    }


    public function storeUserLogin(Request $request, $id){
        if(!auth()->check()){
            return response()->json([
                'error' => $validate->errors()->first(),
                'csrf_token' => csrf_token()
            ]);
        }
        $validate = Validator::make($request->all(),[
            'comment' =>[
                'required',
                'min:10'
            ],
        ]);
        if($validate->fails()){
            return response()->json([
                'error' => $validate->errors()->first(),
                'csrf_token' => csrf_token()
            ]);
        }
        try {
            $post = Post::getWithId($id);
        }
        catch (NotFound $e){
            return response()->json([
                'error' => 'پست یافت نشد.',
                'csrf_token' => csrf_token()
            ]);
        }
        $post->addComment(
            auth()->user()->full_name,
            auth()->user()->mobile,
            $request->get('comment'),
        );
        return response()->json([
            'success' => 'نظر شما با موفقیت ثبت شد بعد از تایید نمایش داده خواهد شد.',
            'csrf_token' => csrf_token()
        ]);
    }

}

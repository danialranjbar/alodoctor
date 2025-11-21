<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{

    public function index()
    {
        if(!is_file(Storage::path('settings.json'))){
            $data = $this->getDefaultsValue();
            $this->storeData($data);
            unset($data);
        }
        $data = json_decode(Storage::get('settings.json'), true);
        return view('dashboard.admin.settings',['data' => $data]);
    }

    public function store(Request $request){
        $data = $request->get('data');
        $defaultData = $this->getDefaultsValue();
        $storeData = [];
        foreach ($defaultData as $key => $value){
            $storeData[$key] = $value;
            if(isset($data[$key])){
                $storeData[$key] = $data[$key];
            }
        }
        $this->storeData($storeData);
        return back();
    }

    private function storeData($data){
        Storage::put('settings.json', json_encode($data));
    }

   private function getDefaultsValue()
   {
       return [
           'title' => 'الو دکتر',
           'sub_title' => 'بستری برای مطرح کردن دغدغه های زیبایی شما در حوزه پوست و مو',
           'text_1' => 'همچنین میتوانید سوالات خود را از پزشکان الو دکتر بپرسید',
           'text_2' => ' الو دکتر فضایی برای پرسیدن سوالات شما در حوزه پوست و مو از پزشکان ماهر',
           'text_3' => 'پرسش خود را از پزشکان ما بپرسید',
           'text_4' => ' الو دکتر بستری فراهم کرده تا شما بتوانید به راحتی پرسش خود را در حوزه پوست و مو از پزشکان بپرسید',
           'text_5' => 'پرسش خود را از میان سوالات کاربران پیدا کنید',
           'text_6' => ' هر روزه تعداد زیادی پرسش در حوزه پوست و مو از پزشکان الو دکتر پرسیده میشود، با دیدن پرسش های پر تکرار سریعتر پاسخ خود را دریافت کنید.',
           'text_7' => ' برای مشاهده پرسش ها یک دسته بندی را انتخاب نمایید',
           'text_8' => ' پرسش خود را از پزشکان ما بپرسید ',
           'text_9' => 'الو دکتر بستری فراهم کرده تا شما بتوانید به راحتی پرسش خود را در حوزه پوست و مو از پزشکان بپرسید الو دکتر بستری فراهم کرده تا شما بتوانید به راحتی پرسش خود را در حوزه پوست و مو از پزشکان بپرسید ',
           'text_10' => ' لورم ایپسوم یک متن',
           'text_11' => ' لورم ایپسوم یک متن',
           'text_12' => ' لورم ایپسوم یک متن',
           'text_13' => ' یه خط متن درباره الودکتر و مای فارمایه خط متن درباره الودکتر و مای فارمایه خط متن درباره الودکتر و مای فارمایه خط متن درباره الودکتر و مای فارما ',
           'text_14' => 'راهنمایی های لازم برای اینکه سوال کاربر راحت منتشر بشه، شامل چه مواردی باشه پزشک پاسخ نمیده، شامل چه مواردی باشه تایید نمیشه و غیره... سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیازلورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز',
       ];
   }
}

<?php

namespace App\View\Components\Dashboard\Subcomponents;

use Illuminate\View\Component;

class ProfileForm extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $province_list = [
            'تهران',
            'گیلان',
            'آذربایجان شرقی',
            'خوزستان',
            'فارس',
            'اصفهان',
            'خراسان رضوی',
            'قزوین',
            'سمنان',
            'قم',
            'مرکزی',
            'زنجان',
            'مازندران',
            'گلستان',
            'اردبیل',
            'آذربایجان غربی',
            'همدان',
            'کردستان',
            'کرمانشاه',
            'لرستان',
            'بوشهر',
            'کرمان',
            'هرمزگان',
            'چهارمحال و بختیاری',
            'یزد',
            'سیستان و بلوچستان',
            'ایلام',
            'کهگلویه و بویراحمد',
            'خراسان شمالی',
            'خراسان جنوبی',
            'البرز',
        ];
        return view('components.dashboard.subcomponents.profile-form',[
            'user' => auth()->user(),
            'province_list' => $province_list
        ]);
    }
}

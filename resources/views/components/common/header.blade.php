<!DOCTYPE html>
<html style="font-size: 16px;" lang="en" dir="rtl"><head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
    <meta name="description" content="">
    <title>{{$title}}</title>
    @vite([
    'resources/css/custom.css',
    'resources/css/responsive.css',
//    'resources/css/customised_bootstrap.css', /* Customised bootstrap */
//    'resources/js/jquery.js',
    'resources/css/app.css',
    'resources/js/app.js',
    ])
    <script src="{{asset('js/jquery.js')}}"></script>

    <script type="application/ld+json">{
		"@context": "http://schema.org",
		"@type": "Organization",
		"name": "",
		"logo": "images/image26.png"
}
    </script>
    <meta name="theme-color" content="#478ac9">
    <meta property="og:title" content="Home">
    <meta property="og:type" content="website">
    <meta data-intl-tel-input-cdn-path="intlTelInput/">
</head>
<body data-home-page="Home.html" data-home-page-title="Home" class="u-body u-xl-mode" data-lang="en">
<header class="menue u-clearfix u-custom-color-4 u-header u-header" id="sec-3bf7">
    <div class="d-flex flex-row-reverse justify-content-around p-3 align-items-center gap-1">
        <div class="d-flex justify-content-center align-items-center gap-1">
            @if(Route::current()->getName() != 'login')
                <div class="header_login position-relative ">
                    @if(auth()->user())
                        <div class="header__logged_in max-content danielbtn tempted unsetbtn d-flex justify-content-center align-items-center gap-1">
                            <img
                                src="{{asset('/images/icons/profileGray.png')}}" alt="کاربر">
                            {{auth()->user()->full_name}}

                            <i class="fa fa-chevron-down"></i>
                            <ul class="header_login__dropdown w-100 rounder-0 m-0 card py-1 px-3 position-absolute d-flex flex-column rounded bg-white">
                                <li class="triangle-up header_login__dropdown--triangle-position"></li>
                                <li class="dropdown__item d-flex justify-content-start align-items-center w-100">
                                    <a href="{{route('dashboard.index')}}"
                                       class="dropdown__text fs-6 text-dark m-0 w-100 d-flex justify-content-start align-items-center gap-2">
                                        <img src="{{asset('images/icons/dashboard-purple.png')}}" alt="داشبورد">
                                        داشبورد
                                    </a>
                                </li>
                                <li class="dropdown__item d-flex justify-content-start align-items-center w-100">
                                    <a href="{{route('logout')}}"
                                       class="dropdown__text fs-6 text-dark m-0 w-100 d-flex justify-content-start align-items-center gap-2">
                                        <img src="{{asset('images/icons/logout-small-purple.png')}}" alt="خروج">
                                        خروج
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                    <a href="{{route('login')}}" class="danielbtn d-none d-sm-block tempted border-color-primary">ورود / ثبت نام</a>
                    @endif
                </div>
                <a href="{{route('question.create')}}" class="danielbtn  d-none d-sm-block">سوال کنید</a>
            @endif


        </div>
        <div class="hambergur_and_logo_container d-flex flex-lg-row-reverse justify-content-between gap-3 align-items-center">
            <x-menu.main></x-menu.main>
            <a href="/" class="logo-image-container" data-image-width="152" data-image-height="42">
                <img class="u-logo-image u-logo-image-1" src="/images/image26.png">
            </a>
        </div>
    </div>
</header>

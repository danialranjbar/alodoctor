<x-common.layout :title="$title">
    <x-search.full-width></x-search.full-width>
    <section class="home-two-section u-align-center u-clearfix u-section-2" id="sec-2126">
        <div class="u-align-left u-clearfix danielfullwidth p-1 u-sheet u-sheet-1">
            <p class="headerewwq u-align-center u-text u-text-1">{{\App\Models\Setting::get('text_2')}}</p>
            <div class="u-align-center u-list u-list-1">
                <div class="u-repeater u-repeater-1">

                    <div class="u-container-style u-list-item u-repeater-item">
                        <div class="u-container-layout u-similar-container u-valign-top u-container-layout-2"><span class="u-file-icon u-icon u-icon-2"><img src="images/chat-icon.png" alt=""></span>
                            <h3 style="font-size: 20px !important;" class="u-align-center u-text u-text-default u-text-4">{{\App\Models\Setting::get('text_3')}}</h3>
                            <p class="u-align-center u-text u-text-5"> {{\App\Models\Setting::get('text_4')}}</p><br>
                            <a href="{{route('question.create')}}"  style="  width: 140px;line-height: 40px;" class="register-button u-active-black u-border-1 u-border-active-black u-border-grey-30 u-border-hover-black u-btn u-button-style u-custom-color-3 u-hover-black u-text-active-white u-text-hover-white u-btn-1">سول کنید</a>
                        </div>
                    </div>
                    <div class="u-container-style u-list-item u-repeater-item">
                        <div class="u-container-layout u-similar-container u-valign-top u-container-layout-1"><span class="u-file-icon u-icon u-icon-1"><img src="images/question-directory-icon.png" alt=""></span>
                            <h3 style="font-size: 19px !important;" class="u-align-center u-text u-text-default u-text-2">{{\App\Models\Setting::get('text_5')}}</h3>
                            <p class="u-align-center u-text u-text-3">{{\App\Models\Setting::get('text_6')}}.</p>
                            <a href="{{route('question.list.all')}}"  style="width: 140px;line-height: 40px;background: none !important;border: 3px solid #9d61a8 !important;color: #9d61a8 !important;line-height: 40px;" class="register-button u-active-black u-border-1 u-border-active-black u-border-grey-30 u-border-hover-black u-btn u-button-style u-custom-color-3 u-hover-black u-text-active-white u-text-hover-white u-btn-1">پرسش و پاسخ ها</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <x-category.all-grids></x-category.all-grids>
    <section class="u-clearfix u-container-align-center u-section-4" id="sec-8046">
        <p class="headerewwq u-align-center u-text u-text-1"> سوالات اخیر</p>
        <x-question.list-limit limit="3"/>
    </section>
    <section class="porsesh-ad bg-primary-daniel d-flex flex-column flex-lg-row justify-content-center align-items-center flex-wrap">
        <div class="porsesh-ad__content  p-5">
            <header class="">
                <h3 class="danielclear porsesh-ad__title  text-white"
                    style="font-weight: 700;font-size: 24px;">{{\App\Models\Setting::get('text_8')}}
                </h3>
                <p class="porsesh-ad__sub-title text-white">{{\App\Models\Setting::get('text_9')}}
                </p>
            </header>
            <ul class="">
                <li>
                    <img class="porsesh-ad__icon" src="{{asset('images/skin-type 1.png')}}" alt="آیکون" width="40">
                    <span class="porsesh-ad__list-item text-white">{{\App\Models\Setting::get('text_10')}} </span>
                </li>
                <li>
                    <img class="porsesh-ad__icon" src="{{asset('images/skin-type 1.png')}}" alt="آیکون" width="40">
                    <span class="porsesh-ad__list-item text-white">{{\App\Models\Setting::get('text_11')}}</span>
                </li>
                <li>
                    <img class="porsesh-ad__icon" src="{{asset('images/skin-type 1.png')}}" alt="آیکون" width="40">
                    <span class="porsesh-ad__list-item text-white">{{\App\Models\Setting::get('text_12')}} </span>
                </li>
            </ul>
            <a href="{{route('question.create')}}"
               class=" daniel-margin-vertical-center-sm mt-5 u-border-none u-btn u-btn-round u-button-style u-radius-5 u-white u-btn-1"
               style="color: #9d61a8; -webkit-border-radius: 0px!important;-moz-border-radius: 0px!important;border-radius: 0px!important; width: 30%; margin-right: 100px;">شروع کنید</a>
        </div>
        <div class="porsesh-ad__img-container h-100" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.25), rgba(0,0,0,0.25));
        background-position: top;">
            <img class="w-100 h-100" src="{{asset('images/medical-physician-doctor-man 1.png')}}" alt="">
        </div>
    </section>
    <section class="u-clearfix py-4 u-container-align-center u-section-4" id="sec-8047">
        <p class="headerewwq u-align-center u-text u-text-1 mb-3">پزشکان ما</p>
        <x-doctors.list-carousel limit="10"></x-doctors.list-carousel>
    </section>

    <section class="u-clearfix u-container-align-center u-section-4" id="sec-8048">
        <p class="headerewwq u-align-center u-text u-text-1 mb-3">مقاله های علمی پزشکی</p>

        <x-blog.item-grid></x-blog.item-grid>
    </section>
</x-common.layout>
<style>

    @media screen and (max-width: 575px) {
        .danielclear.u-text-1{
            text-align: center!important;
            margin: unset!important;
            width: 100% !important;
        }
        .daniel-margin-vertical-center-sm{
            margin-left: auto!important;
            margin-right: auto!important;
        }
        .porsesh-ad__title{
            font-size: 1rem!important;
        }
        .porsesh-ad__sub-title{
            font-size: .8rem;
        }
        .porsesh-ad__list-item{
            font-size: .7rem;
        }
    }
</style>

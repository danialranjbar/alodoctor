<x-common.layout>
<div class="login" class="vh-100" style="margin: 100px 0">
    <div class="row h-100"> {{--مرحله اول--}} {{--استایل محتویات هر مرحله بادیگری کمی فرق میکند--}}
        <div class="col-5 p-0 bg-primary-daniel text-white position-relative h-100">
            <div class="d-flex flex-column justify-content-center align-items-center h-100 max-content absolute-center gap-4">
                <div class="logo-container">
                    <img src="{{asset('images/image26-white.png')}}" alt="logo">
                </div>
                <h1 class="fs-4 mb-0">ثبت نام | ورود</h1>
                <h5 class="fs-6 fw-light mt-0">شماره موبایل خود را وارد کنید</h5>
                <input type="number" class="login__number py-2 px-3 text-center"  placeholder='0 9 - -   - - -   - -   - -' style="background: #78365c; border: none;">
                <input type="submit" class="danielbtn tempted py-2 px-3" value="ادامه" >
            </div>
        </div>
        <div class="col-7 p-0 h-100">
            <img class="h-100" src="{{asset('images/loginwall.png')}}" alt="وال پیپر صفحه ورود" style="width: 100%; object-fit: cover;">
        </div>
    </div>
    <div class="row"> {{--مرحله دوم--}}
        <div class="col-5 p-0 bg-primary-daniel text-white position-relative">
            <div class="d-flex flex-column justify-content-center align-items-center h-100 max-content absolute-center gap-4">
                <div class="logo-container">
                    <img src="{{asset('images/image26-white.png')}}" alt="logo">
                </div>
                <h1 class="fs-4 mb-0">ثبت نام | ورود</h1>
                <h5 class="fs-6 fw-light mt-0">لطفا نام و نام خانوادگی خود را وارد کنید</h5>
                <input type="text" class="login__number py-2 px-3 text-center"  placeholder='' style="background: #78365c; border: none;">
                <input type="submit" class="danielbtn tempted py-2 px-3" value="ادامه" >
            </div>
        </div>
        <div class="col-7 p-0">
            <img src="{{asset('images/loginwall.png')}}" alt="وال پیپر صفحه ورود" style="width: 100%;">
        </div>
    </div>
    <div class="row"> {{--مرحله سوم--}}
        <div class="col-5 p-0 bg-primary-daniel text-white position-relative">
            <div class="d-flex flex-column justify-content-center align-items-center h-100 max-content absolute-center gap-4">
                <div class="logo-container">
                    <img src="{{asset('images/image26-white.png')}}" alt="logo">
                </div>
                <h1 class="fs-4 mb-0">
                    کد تایید ارسال شده به
                    <span>09388854146</span>
                    را وارد کن
                </h1>
                <h5 class="fs-6 fw-light m-0" style="color: #dac8d3;">شماره رو اشتباه وارد کردی؟</h5>
                <a href="#" class="fw-light mb-5 text-white text-decoration-underline">اصلاح شماره تلفن</a>
                <input type="number" class="login__number last-step py-2 px-3 text-center"  placeholder='0 9 - -   - - -   - -   - -' style="background: #78365c; border: none;">
                <input type="submit" class="danielbtn last-step tempted py-2 px-3" value="ادامه" >
            </div>
        </div>
        <div class="col-7 p-0">
            <img src="{{asset('images/loginwall.png')}}" alt="وال پیپر صفحه ورود" style="width: 100%;">
        </div>
    </div>
</div>
</x-common.layout>

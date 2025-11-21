<x-common.layout :menu="false" :footer="false" title="ورود به حساب کاربری">
    <div class="login vh-100">
        <div class="h-100 check-step start-step">
            <div class="row h-100">
                <div class="login__action col-12 col-md-5 h-100 p-0 bg-primary-daniel text-white position-relative ">
                    <div
                        class="d-flex h-100 flex-column justify-content-center align-items-center m-auto gap-4">
                        <div class="logo-container invisible">
                            <img id="login-logo" src="{{asset('images/image26-white.png')}}" alt="logo">
                        </div>
                        <div class="dynamic-wrapper p-2">
                            <div
                                class="step dynamic-part m-auto starting-step d-flex flex-column justify-content-center align-items-center max-content gap-4">
                                <h1 class="step-header fs-4 mb-0">ثبت نام | ورود</h1>
                                <h5 class="fs-6 fw-light mt-0">شماره موبایل خود را وارد کنید</h5>
                                <input dir="ltr" type=text id="mobile" class="login__number py-2 px-3 text-center"
                                       placeholder='0 9 - -   - - -   - -   - -'
                                       style="background: #78365c; border: none;">
                                <button type="button" onclick="checkMobile()" class="continue-btn danielbtn tempted py-2 px-3"
                                        >ادامه</button>
                                <div class="error"></div>
                            </div>
                            <div
                                class="step  dynamic-part m-auto register-step d-flex flex-column justify-content-center align-items-center max-content gap-4">
                                <h1 class="step-header fs-4 mb-0">ثبت نام | ورود</h1>
                                <h5 class="fs-6 fw-light mt-0">لطفا نام و نام خانوادگی خود را وارد کنید</h5>
                                <div class="error"></div>
                                <input type="text" id="full_name" class="login__number py-2 px-3 text-center"
                                       placeholder=''
                                       style="background: #78365c; border: none;">
                                <button onclick="register()" class="continue-btn danielbtn tempted py-2 px-3"
                                        >ادامه</button>
                            </div>
                            <div
                                class="step  dynamic-part m-auto login-step d-flex flex-column justify-content-center align-items-center max-content gap-4">
                                <h1 class="step-header fs-4 mb-0">
                                    کد تایید ارسال شده به
                                    <span id="mobile-text"></span>
                                    را وارد کن
                                </h1>
                                <h5 class="fs-6 fw-light m-0" style="color: #dac8d3;">شماره رو اشتباه وارد کردی؟</h5>
                                <a href="{{route('login')}}" class="fw-light mb-5 text-white text-decoration-underline">اصلاح
                                    شماره تلفن</a>
                                <div class="error"></div>
                                <input type="number" id="otp" class="login__number last-step py-2 px-3 text-center"
                                       placeholder='- - - -' style="background: #78365c; border: none;">
                                <button onclick="login()" class="continue-btn danielbtn last-step tempted py-2 px-3"
                                        >ادامه</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="login__wallpaper d-none d-md-block col-md-7 p-0 h-100">
                    <img id="login-wall" class="h-100" src="{{asset('images/loginwall.png')}}" alt="وال پیپر صفحه ورود"
                         style="width: 100%; object-fit: cover">
                </div>
            </div>
        </div>
    </div>
    <script>
        function changeStep(howMuch=1,next=true) {
            // console.log('howMuch::',howMuch,'next::',next)
            let matrixString = ($('.dynamic-part').css('transform'));
            let matrixArray = (matrixString.split(','));
            let transformValue = (matrixArray[5]);
            let transformValueConverted = parseInt(transformValue);
            $('#mobile-text').html(mobile)
            transformValueConverted = transformValueConverted || 0;
            // console.log(matrixString,matrixArray,transformValue,transformValueConverted)
            if (next) {
                $('.dynamic-part').css('transform', `translateY(${transformValueConverted - 380 * howMuch }px)`);
            }else{
                $('.dynamic-part').css('transform', `translateY(${transformValueConverted + 380 * howMuch }px)`);
            }
        }

        /* FOR TESTING PERPUSOES*/
        // $('.step-header').on('click',function (){
        //     changeStep(1,false);
        // })

        // $('#login-wall').on('click',function (){
        //     changeStep(1);
        // })
        /*-----------------------*/

        let csrf_token = '{{ csrf_token() }}'

        let mobile = '';
        function checkMobile() {
            let data = {
                '_token': csrf_token,
                'mobile': $('#mobile').val()
            }
            jQuery.ajax({
                url: '{{route('auth.check')}}',
                type: 'post',
                data: data,
                beforeSend: function () {
                    $('.error').html('')
                    $('.continue-btn').prepend('<div class="spinner-border mx-1 spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>')
                },
                complete: function (){
                    $('.continue-btn').find('.spinner-border').remove();
                },
                success: function (json) {
                    csrf_token = json.csrf_token;
                    if(json.mobile){
                        mobile = json.mobile;
                    }
                    if (json.error) {
                        $('.error').html(json.error)
                    } else if (json.register) {
                        // hideSteps();
                        changeStep(1);
                        // showRegister();
                    } else if (json.login) {
                        // hideSteps();
                        changeStep(2);
                        // showLogin();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    $('.error').html('خطایی رخ داده است')
                    console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                }
            });
        }

        function register() {
            let data = {
                '_token': csrf_token,
                'full_name': $('#full_name').val()
            }
            jQuery.ajax({
                url: '{{route('auth.register')}}',
                type: 'post',
                data: data,
                beforeSend: function () {
                    $('.error').html('')
                    $('.continue-btn').prepend('<div class="spinner-border mx-1 spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>')
                },
                complete:function (){
                    $('.continue-btn').find('.spinner-border').remove();
                },
                success: function (json) {
                    csrf_token = json.csrf_token;
                    if (json.error) {
                        $('.error').html(json.error)
                        if (json.check) {
                            // hideSteps();
                            // changeStep();
                            // showCheck()
                        }
                    } else if (json.success) {
                        // hideSteps();
                        changeStep(1);
                        // showLogin();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    $('.error').html('خطایی رخ داده است')
                    console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                }
            });
        }

        function login() {
            let data = {
                '_token': csrf_token,
                'otp': $('#otp').val()
            }
            jQuery.ajax({
                url: '{{route('auth.login')}}',
                type: 'post',
                data: data,
                beforeSend: function () {
                    $('.error').html('')
                    $('.continue-btn').prepend('<div class="spinner-border mx-1 spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>')
                },
                compelete:function (){
                    $('.continue-btn').find('.spinner-border').remove();
                },
                success: function (json) {
                    csrf_token = json.csrf_token;
                    if (json.error) {
                        $('.error').html(json.error)
                    } else if (json.success) {
                        location.replace('{{route('dashboard.index')}}')
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    $('.error').html('خطایی رخ داده است')
                    console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                }
            });
        }

        function showCheck() {
            $('.check-step').removeClass('d-none');
        }

        function showLogin() {
            $('#mobile-text').html(mobile)
            $('.login-step').removeClass('d-none');
        }

        function showRegister() {
            $('.register-step').removeClass('d-none');
        }

        function hideSteps() {
            $('.step').addClass('d-none');
        }
    </script>
</x-common.layout>

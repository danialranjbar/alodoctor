<section class="comment-form mt-5 p-5 mb-5" style="background: #fff">
    <div class="pb-4" style="font-size: 18px">نظر خود را درباره این مقاله بنویسید</div>
        @if(!auth()->check())
        <div class="form_wrapper d-flex gap-2 align-items-center">
            <div class="form-group w-100">
                <label for="name" class="text-muted">نام و نام خانوادگی</label>
                <div class="input_wrapper d-flex bg-white">
                    <img class="obj-contain" src="{{asset('/images/icons/profile-purple.png')}}" alt="">
                    <input class="form-control destroy-input" name="name" id="name" value="" type="text" placeholder="نام و نام خانوادگی">
                </div>
            </div>
            <div class="form-group w-100">
                <label for="mobile" class="text-muted">شماره موبایل</label>
                <div class="input_wrapper d-flex bg-white">
                    <img class="obj-contain" src="{{asset('/images/icons/call.png')}}" alt="">
                    <input class="form-control destroy-input" name="mobile" id="mobile" value="" type="text" placeholder="شماره موبایل" dir="ltr">
                </div>
            </div>
        </div>
        @endif
        <div class="form-group">
            <label for="comment" class="text-muted">متن نظر</label>
           <textarea id="comment" class="form-control rounded-0 no-bootstrap-outline" rows="5"></textarea>
        </div>
        <input id="send-otp-button" type="submit" class="danielbtn mt-3 m-1" onclick="sendOtp()" value="ارسال نظر"/>
        <div class="error"></div>
        <div class="success"></div>
    <script>
        let csrf_token = '{{ csrf_token() }}';
        @if(auth()->check())
            function sendOtp(){
                let data= {
                    'comment': $('#comment').val(),
                    '_token': csrf_token,
                }
                jQuery.ajax({
                    url: '{{route('blog.comment.send.login',['id' => $post->id])}}',
                    type: 'post',
                    data: data,
                    beforeSend: function () {
                        $('.error').html('')
                        $('#send-otp-button').prepend('<div class="spinner-border mx-1 spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>')
                    },
                    complete:function (){
                        $('#send-otp-button').find('.spinner-border').remove();
                    },
                    success: function (json) {
                        csrf_token = json.csrf_token;
                        if (json.error) {
                            $('.error').html(json.error)
                        } else if (json.success) {
                            $('.success').html(json.success);
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        $('.error').html('خطایی رخ داده است')
                        console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            }
        @else
            function sendOtp(){
                let data= {
                    'name': $('#name').val(),
                    'mobile': $('#mobile').val(),
                    'comment': $('#comment').val(),
                    '_token': csrf_token,
                }
                jQuery.ajax({
                    url: '{{route('blog.comment.otp',['id' => $post->id])}}',
                    type: 'post',
                    data: data,
                    beforeSend: function () {
                        $('.error').html('')
                        $('#send-otp-button').prepend('<div class="spinner-border mx-1 spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>')
                    },
                    complete:function (){
                        $('#send-otp-button').find('.spinner-border').remove();
                    },
                    success: function (json) {
                        csrf_token = json.csrf_token;
                        if (json.error) {
                            $('.error').html(json.error)
                        } else if (json.success) {
                            $('#comment_mobile').html($('#mobile').val());
                            $('.otp-verify-container').show();
                            startTimer(120);
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        $('.error').html('خطایی رخ داده است')
                        console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            }
            let remain_resend_time;
            let interval;
            function startTimer(time){
                remain_resend_time = time;
                showTimer();
                $('#resendOtpButton').removeAttr('onclick');

                interval =setInterval(function (){
                    remain_resend_time --;
                    showTimer();
                    if(remain_resend_time === 0){
                        $('#resendOtpButton').attr('onclick', 'sendOtp()');
                        stopTimer();
                    }
                }, 1000);
            }
            function stopTimer(){
                clearInterval(interval);
            }
            function showTimer(){
                let minutes = ('0' + Math.floor(remain_resend_time / 60)).slice(-2);
                let sec = ('0' + remain_resend_time % 60).slice(-2);
                $('.resend__count_down').html(minutes + ':' + sec);
                if(remain_resend_time === 0){
                    $('.resend__count_down').html('');
                }
            }
            function sendComment(){
                let data= {
                    'otp': $('#digit-1').val() + $('#digit-2').val() + $('#digit-3').val() + $('#digit-4').val() ,
                    '_token': csrf_token,
                }
                jQuery.ajax({
                    url: '{{route('blog.comment.store',['id' => $post->id])}}',
                    type: 'post',
                    data: data,
                    beforeSend: function () {
                        $('.error').html('')
                        $('#send-otp-button').prepend('<div class="spinner-border mx-1 spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>')
                    },
                    complete:function (){
                        $('#send-otp-button').find('.spinner-border').remove();
                    },
                    success: function (json) {
                        csrf_token = json.csrf_token;
                        if (json.error) {
                            $('.error').html(json.error)
                        } else if (json.success) {
                            $('.otp-verify-container').hide();
                            $('.success').html(json.success);
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        $('.error').html('خطایی رخ داده است')
                        console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                    }
                });
            }
        @endif

    </script>
</section>


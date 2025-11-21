<div style="width: 100%;
    background: #ccc;
    height: 100%;
    display: none;
    position: fixed;
    top: 0px;
    left: 0px;
    z-index: 99;" class="otp-verify-container">
    <div class="single-comment-send-otp">
        <div style="background: #fff;padding: 30px;" class="d-flex flex-column justify-content-center align-items-center h-100 max-content absolute-center gap-4">
            <div class="logo-container">
                <img src="{{asset('images/image26-white.png')}}" alt="logo">
            </div>
            <div class="fs-4 mb-0">
                کد تایید ارسال شده به
                <span id="comment_mobile"></span>
                را وارد کن
            </div>
            <h5 class="fw-light m-0">شماره رو اشتباه وارد کردی؟</h5>
            <a href="" onclick="$('.otp-verify-container').hide();stopTimer();return false;" class="eslah fw-light mb-5 text-decoration-underline">اصلاح شماره تلفن</a>
            <div class="digit-group d-flex justify-content-center align-items-center gap-2" dir="ltr">
                <input type="number" pattern="\d*" max="9" min="0" class="digit digit-square text-center rounded-0"  id="digit-1" name="digit-1" data-next="digit-2" placeholder="-">
                <input type="number" pattern="\d*" max="9" min="0" class="digit digit-square text-center rounded-0"  id="digit-2" name="digit-2" data-next="digit-3" data-previous="digit-1" placeholder="-">
                <input type="number" pattern="\d*" max="9" min="0" class="digit digit-square text-center rounded-0"  id="digit-3" name="digit-3" data-next="digit-4" data-previous="digit-2" placeholder="-">
                <input type="number" pattern="\d*" max="9" min="0" class="digit digit-square text-center rounded-0"  id="digit-4" name="digit-4" data-previous="digit-3" placeholder="-">
                <script>
                    $('.digit-group').find('input').each(function() {
                        $(this).attr('maxlength', 1);
                        $(this).on('keyup', function(e) {
                            var parent = $($(this).parent());

                            if (e.keyCode === 8 || e.keyCode === 37) {
                                var prev = parent.find('input#' + $(this).data('previous'));

                                if (prev.length) {
                                    $(prev).select();
                                }
                            } else if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 65 && e.keyCode <= 90) || (e.keyCode >= 96 && e.keyCode <= 105) || e.keyCode === 39) {
                                var next = parent.find('input#' + $(this).data('next'));

                                if (next.length) {
                                    $(next).select();
                                }
                                else {
                                    sendComment();
                                }
                            }
                        });
                    });
                </script>
            </div>
            <div class="resend d-flex justify-content-center align-items-center gap-2">
                <time class="resend__count_down"></time>
                <div id="resendOtpButton" class="d-flex justify-content-center align-items-center gap-2 curp">
                    <span>ارسال مجدد</span>
                    <img src="{{asset('/images/icons/backward-5-seconds.png')}}" alt="">
                </div>
            </div>
            <div class="error"></div>
            <div class="success"></div>
            <input id="sendCommentButton" onclick="sendComment()" type="button" class="danielbtn py-2 px-3" value="تایید و ارسال">
        </div>
    </div>
</div>
<style>
    .single-comment-send-otp .eslah {
        color: var(--primary);
    }
</style>

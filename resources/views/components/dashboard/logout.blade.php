<div class="logout-wrapper  in-the-sky bg-blur position-fixed vh-100 vw-100">
    <div class="logout-dialog bxsh-bottom-right d-flex flex-column justify-content-center align-items-center absolute-center p-3">
        <div>
            <img src="{{asset('images/icons/logout-big.png')}}" alt="خروچ" class="icon">
        </div>
        <p>آیا مطمئن هستید که میخواهید خارج شوید؟</p>
        <div class="d-flex justify-content-around align-items-center gap-4">
            <a href="{{route('logout')}}" id="logout-close-btn" class="danielbtn tempted btn-white">بله</a>
            <button id="logout-cancel-btn" class="danielbtn btn-white">خیر</button>
        </div>
    </div>
</div>
<script>
    $('.logout-wrapper').on('click',function (e){
        $('.logout-wrapper').toggleClass('in-the-sky')
    })
    $('#logout-cancel-btn').on('click',function (e){
        $('.logout-wrapper').toggleClass('in-the-sky')
    })
</script>

<div class="w-100 h-100 backdropfilter in-the-sky position-fixed">
    <section class="container bxsh-bottom-right attached-photo absolute-center bg-white m-auto min-content p-3">
        <header class="d-flex justify-content-start align-items-center text-primary-daniel gap-2">
            <img src="{{asset('images/icons/attachment.png')}}" alt="ضمیمه">
            <h3 class="fs-6 m-0" style="color: var(--primary);">عکس ضمیمه</h3>
        </header>
        <div class="content d-flex gap-4 flex-wrap p-3">
            @php($images = $question->images()->get())
            <div class="main-photo__container">
                <img id="main-photo" src="{{$images->first()->getUrl()}}"
                     alt="عکس بیمار">
            </div>
            @foreach($images as $image)
                <div class="secondary-photo__container curp">
                    <img class="secondary-photo"
                         src="{{$image->getUrl()}}"
                         alt="عکس های دیگر بیمار"
                    >
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center align-items-center mt-5">
            <button id="close-attached-photo" class="danielbtn tempted border-color-primary rectangular" type="button">بستن</button>
        </div>
    </section>
</div>
<script>
    $('.attached-photo').on('click',function(e){
        e.stopPropagation();
    })
    $('.backdropfilter').on('click',function(e){
        $(this).toggleClass('in-the-sky')
        e.stopPropagation();
    });
    $('#close-attached-photo').on('click',function(e){
        $('.backdropfilter').toggleClass('in-the-sky')
        e.stopPropagation();
    })
    $('.secondary-photo').on('click',function (e){
        e.stopPropagation();
        let mainSrc = $('#main-photo').prop("src");

        $('#main-photo').attr("src", e.target.src);
        $(this).attr("src",mainSrc)

    })
</script>

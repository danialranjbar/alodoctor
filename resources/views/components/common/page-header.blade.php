<section
    class="position-relative page-header {{$page}}-page-header page-header u-align-center u-clearfix u-section-2 mb-3 overflow-hidden">

    @if(Route::is('category.show') or Route::is('blog.index'))
        <div class="header_color p-3 d-block d-md-none" style="
         background-color: {{$background}};
         z-index: -1;
         ">
            <div
                class="w-100 position-relative" {{--style="background: url({{asset('images/category_header_plus_plus.svg')}});"--}}>
                <img class="w-100" src="{{ asset('images/category_header_plus_plus.svg') }}"
                     alt="مثبت هدر دسته بندی به علاوه کادر">
                @if(!empty($image))
                    <img class="sub-image "
                         src="{{$image}}"
                         alt="{{$title}}"

                         @if(Route::is('blog.index'))

                             style="width: 107%;
                                    position: absolute;
                                    bottom: 13%;
                                    left: -16%;"

                         @else

                             style="width: 53%;
                                     position: absolute;
                                     bottom: 13%;
                                     left: 13%;"

                        @endif
                    >
                @endif
            </div>
            <div class="page-header-content w-100 text-right"
                 style="right: 40%">
                <x-common.navigation :navigation="$navigation"></x-common.navigation>
                <div class="page-title w-100 ">
                    <h1 class="dfz dfz-h1">{{$title}}</h1>
                </div>
                <div class="page-sub-title w-100 ">
                    <h2 class="dfz dfz-h2">{{$subtitle}}</h2>
                </div>
                <a href="#" class="danielbtn tempted mt-5 mb-3 d-block max-content mx-auto">اطلاعات بیشتر</a>
            </div>
        </div>
        <div class="d-none d-md-block">
            <div class="header_color "
                 style="
         background-color: {{$background}};
         z-index: -1;
         ">

                <img class="w-100 d-none d-sm-block d-xl-none " src="{{asset('images/category_header_background.svg')}}"
                     alt="بکگراند تبلت">

                <img class="w-100 d-none d-xl-block" src="{{asset('images/other_header_background.svg')}}"
                     alt="بکگراند دسکتاپ">
            </div>
            @if(!empty($image))
                <img class="sub-image" src="{{$image}}" alt="{{$title}}"
                     style="
             height: 100%;
             position: absolute;
             @if(Route::current()->getName() == 'blog.index')
             left: 0px;
             @else
             left: 10%;
             @endif
             top:50%;
             -webkit-transform: translateY(-50%);-moz-transform: translateY(-50%);-ms-transform: translateY(-50%);-o-transform: translateY(-50%);transform: translateY(-50%);
              ">
            @endif
            @if(!empty($cover))
                <div style="
             background: #696262;
             opacity: 0.5;
             width: 100%;
             position: absolute;
             left: 50%;
             top:50%;
             -webkit-transform: translate(-50%,-50%) scaleX(-1);-moz-transform: translate(-50%,-50%) scaleX(-1);-ms-transform: translate(-50%,-50%) scaleX(-1);-o-transform: translate(-50%,-50%) scaleX(-1);transform: translate(-50%,-50%) scaleX(-1);
              ">
                    <img class="cover" style="width: 100%" src="{{$cover}}" alt="{{$title}}"
                    >
                </div>
            @endif

            <div class="page-header-content  max-content text-right position-absolute top-50 translate-middle"
                 style="right: 40%">
                <x-common.navigation :navigation="$navigation"></x-common.navigation>
                <div class="page-title w-100 ">
                    <h1 class="dfz dfz-h1">{{$title}}</h1>
                </div>
                <div class="page-sub-title w-100 ">
                    <h2 class="dfz dfz-h2">{{$subtitle}}</h2>
                </div>
            </div>
        </div>

    @else
        <div class="header_color "
             style="
         background-color: {{$background}};
         z-index: -1;
         ">

            <img class="w-100 mobile_header d-block d-sm-none " src="{{asset('images/fresmobileback.svg')}}"
                 alt="بکگراند موبایل">


            <img class="w-100 d-none d-sm-block d-xl-none " src="{{asset('images/category_header_background.svg')}}"
                 alt="بکگراند تبلت">

            <img class="w-100 d-none d-xl-block" src="{{asset('images/other_header_background.svg')}}"
                 alt="بکگراند دسکتاپ">
        </div>
        @if(!empty($image))
            <img class="sub-image" src="{{$image}}" alt="{{$title}}"
                 style="
             height: 100%;
             position: absolute;
             @if(Route::current()->getName() == 'blog.index')
             left: 0px;
             @else
             left: 10%;
             @endif
             top:50%;
             -webkit-transform: translateY(-50%);-moz-transform: translateY(-50%);-ms-transform: translateY(-50%);-o-transform: translateY(-50%);transform: translateY(-50%);
              ">
        @endif
        @if(!empty($cover))
            <div class="header_cover_container" style="
             background: #696262;
             opacity: 0.5;
             width: 100%;
             position: absolute;
             left: 50%;
             top:50%;
             -webkit-transform: translate(-50%,-50%) scaleX(-1);-moz-transform: translate(-50%,-50%) scaleX(-1);-ms-transform: translate(-50%,-50%) scaleX(-1);-o-transform: translate(-50%,-50%) scaleX(-1);transform: translate(-50%,-50%) scaleX(-1);
              ">
                <img class="cover w-100 h-100" style="object-fit:cover;" src="{{$cover}}" alt="{{$title}}"
                >
            </div>
        @endif

        <div class="page-header-content  max-content text-right position-absolute top-50 translate-middle"
             style="right: 40%">
            <x-common.navigation :navigation="$navigation"></x-common.navigation>
            <div class="page-title w-100 ">
                <h1 class="dfz dfz-h1">{{$title}}</h1>
            </div>
            <div class="page-sub-title w-100 ">
                <h2 class="dfz dfz-h2">{{$subtitle}}</h2>
            </div>
        </div>
    @endif

</section>
{{--
<script>
    setTimeout(function (){
        let ratio = 1920 /685;
        let height = window.screen.width / ratio -5;
        let category_header = document.getElementsByClassName('category-page-header');
        if(category_header.length > 0 ){
            category_header[0].setAttribute('style','height: '+ Math.floor(height) + 'px')
        }
        let blog_header = document.getElementsByClassName('blog-home-page-header');
        if(blog_header.length > 0 ){
            blog_header[0].setAttribute('style','height: '+ Math.floor(height) + 'px')
        }

    }, 500)
</script>
--}}

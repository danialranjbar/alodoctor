<nav class="u-menu u-menu-dropdown u-offcanvas" data-responsive-from="MD">

    {{--MD hambeggur icon--}}
    <div class="menu-collapse" style="font-size: 1rem; letter-spacing: 0px; font-weight: 700; text-transform: uppercase;">
        <a class="u-button-style u-custom-active-border-color u-custom-border u-custom-border-color u-custom-borders u-custom-hover-border-color u-custom-left-right-menu-spacing u-custom-padding-bottom u-custom-text-color u-custom-text-hover-color u-custom-top-bottom-menu-spacing u-nav-link u-text-active-palette-1-base u-text-hover-palette-2-base" href="#">
            <img id="menu-hamburger" src="{{asset('images/icons/menu.png')}}" alt="منو">
{{--            <svg class="u-svg-link" viewBox="0 0 24 24"><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#menu-hamburger"></use></svg>--}}
{{--            <svg class="u-svg-content" version="1.1"  viewBox="0 0 16 16" x="0px" y="0px" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg"><g><rect y="1" width="16" height="2"></rect><rect y="7" width="16" height="2"></rect><rect y="13" width="16" height="2"></rect>--}}
{{--                </g></svg>--}}
        </a>
    </div>

    {{--MD nav menu--}}
    <div class="u-custom-menu u-nav-container">
        <ul class="u-nav u-align-right u-spacing-30 u-unstyled u-nav-1">
            <li class="u-nav-item">
                <a class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-base u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90" href="#" style="padding: 10px 0px;">دسته بندی</a>
                <div class="u-nav-popup">
                    <div class="category_list position-absolute d-flex flex-wrap justify-content-between align-items-start bg-white" style="min-width: 500px">
                        <ul>
                            @foreach($categories as $category)
                               @if($loop->odd)
                                    <li class="category_list__item">
                                        <a class="fw-light w-100 d-block py-2 px-4" href="{{route('category.show',['category_id' => $category->id])}}">
                                            <img src="{{$category->icon()->first()->getUrl()}}" alt="{{$category->name}}">
                                            {{$category->name}}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                        <hr class="category_list___separator">
                        <ul>
                            @foreach($categories as $category)
                                @if($loop->even)
                                    <li class="category_list__item ">
                                        <a class="fw-light w-100 d-block py-2 px-4" href="{{route('category.show',['category_id' => $category->id])}}">
                                            <img src="{{$category->icon()->first()->getUrl()}}" alt="{{$category->name}}">
                                            {{$category->name}}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </li><li class="u-nav-item"><a class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-base u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90" href="{{route('question.list.all')}}" style="padding: 10px 0px;">پرسش و پاسخ</a>
            </li><li class="u-nav-item"><a class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-base u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90" href="{{route('doctor.list')}}" style="padding: 10px 0px;">پزشکان</a>
            </li><li class="u-nav-item"><a class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-base u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90" href="{{route('blog.index')}}" style="padding: 10px 0px;">بلاگ</a>
            </li>
        </ul>
    </div>

    {{-- roll in menu --}}
    <div class="u-custom-menu u-nav-container-collapse">
        <div class="u-black u-container-style u-inner-container-layout u-opacity u-opacity-95 u-sidenav">
            <div class="u-inner-container-layout u-sidenav-overflow">
                <div class="u-menu-close curp"></div>
                <ul class=" d-flex flex-column u-align-center u-nav u-popupmenu-items u-unstyled u-nav-3" style="height: 80%;">
                    <li class="u-nav-item"><a href="/" class="u-button-style u-nav-link">صفحه اصلی</a></li>
                    <li class="u-nav-item">
                        <a class="category_items_link u-button-style u-nav-link d-flex justify-content-center align-items-center gap-2" href="#" >
                            دسته بندی
                            <i class="fa fa-chevron-up"></i>
                        </a>
                        <div class="category_items_wrapper overflow-hidden">
                            <ul class="d-flex flex-column ps-3 u-h-spacing-20 u-nav u-unstyled u-v-spacing-10"
                                style="padding-right: 1rem; font-size: .65rem;">
                                @foreach($categories as $category)
                                    <li class="u-nav-item d-flex justify-content-start align-items-center gap-1">
                                        <img src="{{$category->icon()->first()->getUrl()}}" alt="{{$category->name}}" width="20"
                                             height="20">
                                        <a class="u-button-style u-nav-link"
                                           href="{{route('category.show',['category_id' => $category->id])}}">{{$category->name}}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                    <li class="u-nav-item">
                        <a class="u-button-style u-nav-link" href="{{route('question.list.all')}}">
                            پرسش و پاسخ
                        </a>
                    </li>
                    <li class="u-nav-item">
                        <a class="u-button-style u-nav-link" href="{{route('doctor.list')}}">
                            پزشکان
                        </a>
                    </li>
                    <li class="u-nav-item">
                        <a class="u-button-style u-nav-link" href="{{route('blog.index')}}">
                            بلاگ
                        </a>
                    </li>
                    @if(auth()->user())
                    <li class="u-nav-item mt-auto d-sm-none">
                        <a href="{{route('logout')}}" class="u-button-style u-nav-link">خروج</a>
                    </li>
                    @else
                        <li class="u-nav-item mt-auto d-sm-none">
                            <a href="{{route('login')}}" class="u-button-style u-nav-link">ورود / ثبت نام</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="u-black u-menu-overlay u-opacity u-opacity-70"></div>
    </div>
</nav>

<aside class="dashboard__side col-3 p-0 d-none d-lg-flex flex-column justify-content-between align-self-start align-items-start p-4 panel position-sticky ">
    <ul class="panel__menu p-0 w-100">
        @if(auth()->user()->isAdmin())
            <li class="panel__menu-item p-2 w-100">
                <a  class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3" href="{{route('dashboard.admin.blog.post.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/profile.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">مدیریت پست</span>
                </a>
            </li>
            <li class="panel__menu-item p-2 w-100">
                <a class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3"
                   href="{{route('dashboard.admin.doctor.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/clipboard-tick.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">مدیریت پزشکان</span>
                </a>
            </li>
            <li class="panel__menu-item p-2 w-100">
                <a class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3"
                   href="{{route('dashboard.admin.admin.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/clipboard-tick.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">مدیریت مدیران</span>
                </a>
            </li>
            <li class="panel__menu-item p-2 w-100">
                <a  class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3" href="{{route('dashboard.ticket.index')}}">
                            <span class="panel__icon">
                                <img src="{{ asset('images/icons/chart-2.png')}}" alt="">
                            </span>
                    <span class="panel__text text-white">مدیریت تیکت ها</span>
                </a>
            </li>

            <li class="panel__menu-item p-2 w-100">
                <a class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3"
                   href="{{route('dashboard.admin.question.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/chart-2.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">تایید سوالات</span>
                </a>
            </li>

            <li class="panel__menu-item p-2 w-100">
                <a class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3"
                   href="{{route('dashboard.admin.comment.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/chart-2.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">تایید نظرات</span>
                </a>
            </li>

            <li class="panel__menu-item p-2 w-100">
                <a class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3"
                   href="{{route('dashboard.admin.settings.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/chart-2.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">تنظیمات</span>
                </a>
            </li>





        @else
        <li class="panel__menu-item p-2 w-100">
            <a  class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3" href="{{route('dashboard.index')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/profile.png')}}" alt="">
                </span>
                <span class="panel__text text-white">حساب کاربری</span>
            </a>
        </li>
        <li class="panel__menu-item p-2 w-100">
            <a  class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3" href="{{route('dashboard.question')}}">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/clipboard-tick.png')}}" alt="">
                </span>
                <span class="panel__text text-white">پرسش ها</span>
            </a>
        </li>
            <li id="list_item_support" class="panel__menu-item p-2 w-100">
                <a href="#" class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3">
                <span class="panel__icon">
                    <img src="{{ asset('images/icons/chart-2.png')}}" alt="">
                </span>
                    <span class="panel__text text-white">پشتیبانی</span>
                </a>

                <ul class="sub-menu w-100">
                    <li class="panel__menu-item sub-menu__item p-2 w-100 active transition-3ms @if(!$isRouteAboutTickets) serat-al-mostakhim @endif"> {{--پنل منو آیتمی که اکتیو باشه--}}
                        <a href="{{route('dashboard.ticket.create')}}"
                           class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3">
                    <span class="panel__icon"> {{--آیکونش نمایش داده میشه - و فلشش ظاهر میشه--}}
                        <img class="paykan @if(!$isTicketsCreate) serat-al-mostakhim @endif"
                             src="{{asset('images/icons/chevron-left.png')}}" alt="پیکان">
                    </span>
                            <span class="text-white">تیکت جدید</span>
                        </a>
                    </li>
                    <li class="panel__menu-item sub-menu__item p-2 w-100 transition-3ms @if(!$isRouteAboutTickets) serat-al-mostakhim @endif">
                        <a href="{{route('dashboard.ticket.index')}}"
                           class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3">
                    <span class="panel__icon ">
                        <img class="paykan @if(!$isTicketIndex) serat-al-mostakhim @endif"
                             src="{{asset('images/icons/chevron-left.png')}}" alt="پیکان">
                    </span>
                            <span class="text-white">تاریخچه تیکت ها</span>
                        </a>
                    </li>
                </ul>
            </li>

        @endif
    </ul>
    <div class="panel__menu-item p-2 w-100">
        <a href="{{route('logout')}}" id="panel__menu__logout" class="panel__link d-block w-100 d-flex gap-3 justify-content-start align-items-center p-3">
            <span class="panel__logout__icon"><img src="{{ asset('images/icons/logout.png')}}" alt="خروج"></span>
            <span  class="panel__logout__text text-white">خروج</span>
        </a>
    </div>
</aside>
<x-dashboard.logout/>
<script>
    // $('#logout').on('click',function(){
    // })

    $('#panel__menu__logout').on('click',function (e){
        e.preventDefault();
        $('.logout-wrapper').toggleClass('in-the-sky')
    })
    $('.panel__menu-item#list_item_support').on('click',function(){
        $(this).find('.sub-menu__item').each(function(){
            $(this).removeClass('serat-al-mostakhim');
        })

    })
    $('.panel__menu-item:not(#list_item_support)').on('click',function(){
        $('.panel__menu-item#list_item_support').find('.sub-menu__item').each(function(){
            $(this).addClass('serat-al-mostakhim');
        })
    })
    $('.sub-menu__item').on('click',function (){
        $('.sub-menu__item .paykan').addClass('serat-al-mostakhim')
        $(this).find('.serat-al-mostakhim').removeClass('serat-al-mostakhim')
    })
</script>


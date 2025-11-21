<div class="mobile-panel bxsh-blur bg-white position-fixed border border-top bottom-0 w-100 d-lg-none">
    <ul class="mobile-panel__list d-flex justify-content-around align-items-center ">
        <li class="mobile-panel__item">
            @php
                $isTicketIndex = Route::is('dashboard.ticket.index');
                $isTicketShow = Route::is('dashboard.ticket.show');
                $isTicketsCreate = Route::is('dashboard.ticket.create');
                $isProfile = Route::is('dashboard.index');
                $isQuestion = Route::is('dashboard.question');
                $isRouteAboutTickets = $isTicketsCreate || $isTicketIndex || $isTicketShow;
            @endphp
            <a href="{{route('dashboard.index')}}"
               class="mobile-panel__link d-flex flex-column justify-content-center align-items-center">
                <span class="mobile-panel__image">
                     @if($isProfile)
                        <img src="{{asset('/images/icons/Profile-purple-solid.png')}}" alt="">
                    @else
                        <img src="{{asset('/images/icons/profileGray.png')}}" alt="">

                    @endif
                </span>
                <span class="mobile-panel__title "  @if($isProfile)style="color: var(--primary);" @endif>حساب کاربری</span>
            </a>


        </li>
        <li class="mobile-panel__item">
            <a href="{{route('dashboard.question')}}"
               class="mobile-panel__link d-flex flex-column justify-content-center align-items-center">
                <span class="mobile-panel__image">
                     @if($isQuestion)
                        <img src="{{asset('/images/icons/clipboard-tick-purple-solid.png')}}" alt="">
                    @else
                        <img src="{{asset('/images/icons/clipboard-tick-gray.png')}}" alt="">
                    @endif
                </span>
                <span class="mobile-panel__title " @if($isQuestion)style="color: var(--primary);" @endif>سوالات من</span>
            </a>

        </li>
        <li class="mobile-panel__item">
            <a href="{{route('dashboard.ticket.index')}}"
               class="mobile-panel__link d-flex flex-column justify-content-center align-items-center">
                <span class="mobile-panel__image">
                     @if($isRouteAboutTickets)
                        <img src="{{asset('/images/icons/dashboard-purple-bordered.png')}}" alt="">
                    @else
                        <img src="{{asset('/images/icons/chart-gray.png')}}" alt="">
                    @endif
                </span>
                <span class="mobile-panel__title " @if($isRouteAboutTickets)style="color: var(--primary);" @endif>پشتیبانی</span>

            </a>
        </li>
    </ul>
</div>

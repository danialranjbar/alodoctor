<x-common.layout title="پنل کاربر">
    <div class="dashboard position-relative mb-3">
        <x-dashboard.subcomponents.ticket-mobile-upper-buttons/>
        <div class="dashboard_content_wrapper mt-2 container-md mx-auto row flex-nowrap">
            @php
                $isTicketIndex = Route::is('dashboard.ticket.index');
                $isTicketShow = Route::is('dashboard.ticket.show');
                $isTicketsCreate = Route::is('dashboard.ticket.create');
                $isProfile = Route::is('dashboard.index');
                $isQuestion = Route::is('dashboard.question');
            @endphp
            <x-dashboard.subcomponents.panel
                :isTicketIndex="$isTicketIndex"
                :isTicketShow="$isTicketShow"
                :isTicketsCreate="$isTicketsCreate"
            /> {{--col-3--}}
            <div class="dashboard__main p-0 col-sm-12 col-lg-9">
                @yield('leftPanel')
            </div>
        </div>
        <x-dashboard.subcomponents.panel-mobile
            :isTicketIndex="$isTicketIndex"
            :isTicketShow="$isTicketShow"
            :isTicketsCreate="$isTicketsCreate"
            :isProfile="$isProfile"
            :isQuestion="$isQuestion"
        />
    </div>
</x-common.layout>

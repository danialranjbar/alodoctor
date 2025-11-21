<section class="ticket-detail-upper-strip d-flex justify-content-between align-items-center ">
    <div class="d-flex justify-content-around align-items-center gap-2 text-primary-daniel">
        <h3 class="fs-6">جزئیات تیکت</h3>
            @switch($ticket->status)
                @case(\App\Models\Ticket::STATUS_CLOSED)
                    <span>بسته شده</span>
                    @break
                @case(\App\Models\Ticket::STATUS_PENDING)
                    <span>پرسیده شده</span>
                    @break
                @case(\App\Models\Ticket::STATUS_ANSWERED)
                    <span>پاسخ داده شده</span>
                    @break
            @endswitch


        <span>در</span>
        <time>{{jdate($ticket->ticketResponse()->latest()->first()->created_at)->format('d F Y')}}</time>
    </div>
    <div class="d-flex justify-content-around align-items-center gap-2 text-secondary">
        <a href="{{route('dashboard.ticket.index')}}" class="text-secondary">بازگشت</a>
        <img src="{{asset('/images/icons/left-flesh.png')}}" alt="پیکان">
    </div>
</section>

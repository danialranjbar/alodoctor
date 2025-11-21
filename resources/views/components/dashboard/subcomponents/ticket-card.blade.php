<div class="ticket-card position-relative card p-3 bg-white d-flex flex-column gap-2 justify-content-between align-items-center">
    <a href="{{route('dashboard.ticket.show',['ticket_id' => $ticket->id])}}">
        <div style="text-align: right">{{$ticket->ticketResponse()->where('type', \App\Models\TicketResponse::TYPE_USER)->oldest()->first()->response}}</div>
    </a>
        <div class="meta w-100 d-flex justify-content-between align-items-center">
            @switch($ticket->status )
                @case(\App\Models\Ticket::STATUS_PENDING)
                    <span class="btn btn-success bg-pending-daniel border-0" style="cursor: auto;">درانتظار پاسخ</span>
                @break
                @case(\App\Models\Ticket::STATUS_CLOSED)
                    <span class="btn btn-success bg-success-daniel border-0" style="cursor: auto;">بسته شده</span>
                @break
            @endswitch
            <time>{{jdate($ticket->updated_at)->format('d F Y')}}</time>
        </div>
</div>

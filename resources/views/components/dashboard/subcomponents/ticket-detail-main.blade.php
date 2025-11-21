<section class=" ticket-detail px-4">
    <x-dashboard.subcomponents.ticket-detail-upper-strip :ticket="$ticket" />
    <hr class="text-primary-daniel mt-0 bg-primary-daniel--darken" style="height: 2px; opacity: 1">
    <section class="ticket-detail__content position-relative">
        @foreach($ticket->ticketResponse()->oldest()->get() as $response)
            @if($response->type === \App\Models\TicketResponse::TYPE_USER)
                <div class="ticket-detail__content__box ticket-detail__content__question my-4">
                    <p class="m-0">{{$response->response}}</p>
                    <time class="d-block max-content mt-2" style="margin-right: auto;">{{jdate($response->created_at)->format('d F Y')}}</time>
                </div>
            @else
                <div class="ticket-detail__content__box ticket-detail__content__answer my-4">
                    <div>{{$response->response}}</div>
                    <time class="d-block max-content mt-2" style="margin-right: auto;">{{jdate($response->created_at)->format('d F Y')}}</time>
                </div>
            @endif
        @endforeach
        @if(auth()->user()->isAdmin())
                @switch($ticket->status)
                    @case(\App\Models\Ticket::STATUS_CLOSED)
                        <footer class="ticket-detail__status text-muted max-content mx-auto" style="margin-top: 50px;">
                            این تیکت بسته شده است
                        </footer>
                        @break
                    @case(\App\Models\Ticket::STATUS_PENDING)
                        <form class="form-group" action="{{route('dashboard.ticket.answer',['ticket_id'=>$ticket->id])}}" method="POST">
                            <textarea style="width: 100%; height: 500px;" name="response" placeholder="متن پاسخ"></textarea>
                            @csrf
                            <button type="submit" class="btn bg-primary-daniel text-white d-block my-3" style="margin-right: auto; -webkit-border-radius: 0px;-moz-border-radius: 0px;border-radius: 0px;">ارسال پاسخ</button>
                        </form>
                        @break
                    @case(\App\Models\Ticket::STATUS_ANSWERED)

                        @break
                @endswitch
        @else
                @switch($ticket->status)
                    @case(\App\Models\Ticket::STATUS_CLOSED)
                        <footer class="ticket-detail__status text-muted max-content mx-auto" style="margin-top: 50px;">
                            این تیکت بسته شده است
                        </footer>
                        @break
                    @case(\App\Models\Ticket::STATUS_PENDING)
                        <div class="max-content" style="margin: auto;">
                            <img src="{{asset('/images/icons/loading.png')}}" alt="درحال لود">
                        </div>
                        @break
                    @case(\App\Models\Ticket::STATUS_ANSWERED)
                        <form class="form-group" action="{{route('dashboard.ticket.answer',['ticket_id'=>$ticket->id])}}" method="POST">
                            <textarea style="width: 100%; height: 500px;" name="response" placeholder="متن پاسخ"></textarea>
                            @csrf
                            <button type="submit" class="btn bg-primary-daniel text-white d-block my-3" style="margin-right: auto; -webkit-border-radius: 0px;-moz-border-radius: 0px;border-radius: 0px;">ارسال پاسخ</button>
                        </form>
                        @break
                @endswitch
        @endif



    </section>
</section>

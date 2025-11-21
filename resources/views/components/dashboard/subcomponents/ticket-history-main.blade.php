<div class=" history_main d-flex flex-column gap-2">
    @foreach($tickets as $ticket)
        <x-dashboard.subcomponents.ticket-card :ticket="$ticket"/>
        <div class="list-block-sparator d-none d-lg-block"></div>
    @endforeach
    {{$tickets->links()}}
</div>

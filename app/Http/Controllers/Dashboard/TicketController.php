<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        if(auth()->user()->isAdmin()){
            $tickets = Ticket::query()
//                ->where('status', Ticket::STATUS_PENDING)
                ->orderBy('updated_at', 'desc')
                ->paginate(10);
        }
        else{
            $tickets = auth()->user()->tickets()->orderBy('updated_at', 'desc')->paginate(10);
        }
        return view('dashboard.tickets', ['tickets' => $tickets]);
    }

    public function create(){
        return view('dashboard.ticketCreate');
    }

    public function show($ticket_id){
        $ticket = Ticket::find($ticket_id);

        if(!$ticket instanceof  Ticket){
            throw new \Exception('ticket not found');
        }
        if(
            !auth()->user()->isAdmin() &&
            $ticket->user_id !== auth()->id()
        ){
            throw new \Exception('Access denied');
        }

        return view('dashboard.ticketShow',['ticket' => $ticket]);
    }

    public function store(Request $request){
        $request->validate([
            'response' => [
                'required',
                'string'
            ]
        ]);

        Ticket::addTicket($request->get('response'));

        return redirect(route('dashboard.ticket.index'));
    }

    public function answer(Request $request,$ticket_id){
        $request->validate([
            'response' => [
                'required',
                'string'
            ]
        ]);
        $ticket = Ticket::find($ticket_id);

        if(!$ticket instanceof  Ticket){
            throw new \Exception('ticket not found');
        }
        if(
            $ticket->user_id !== auth()->id()&&
            !auth()->user()->isAdmin()
        ){
            throw new \Exception('Access denied');
        }
        if(
            $ticket->status !== Ticket::STATUS_ANSWERED  &&
            !auth()->user()->isAdmin()
        ){
            throw new \Exception('Access denied');
        }

        if(
            $ticket->status !== Ticket::STATUS_PENDING  &&
            auth()->user()->isAdmin()
        ){
            throw new \Exception('Access denied');
        }

        $ticket->addAnswer($request->get('response'));

        return redirect(route('dashboard.ticket.show',['ticket_id' => $ticket_id]));
    }
}

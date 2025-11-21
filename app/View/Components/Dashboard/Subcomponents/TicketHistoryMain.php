<?php

namespace App\View\Components\dashboard\subcomponents;

use Illuminate\View\Component;

class ticketHistoryMain extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public $tickets
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.dashboard.subcomponents.ticket-history-main');
    }
}

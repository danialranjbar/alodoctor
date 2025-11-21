<?php

namespace App\View\Components\Dashboard\Subcomponents;

use Illuminate\View\Component;

class PanelMobile extends Component
{
    public $isRouteAboutTickets;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public $isTicketIndex,
        public $isTicketsCreate,
        public $isTicketShow,
        public $isProfile,
        public $isQuestion
    )
    {
        $this->isRouteAboutTickets = $this->isTicketsCreate || $this->isTicketIndex || $this->isTicketShow;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.dashboard.subcomponents.panel-mobile');
    }
}

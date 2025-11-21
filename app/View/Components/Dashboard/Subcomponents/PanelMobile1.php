<?php

namespace App\View\Components\Dashboard\Subcomponents;

use Illuminate\View\Component;

class PanelMobile1 extends Component
{
//    public $isTicketIndex;
//    public $isTicketsCreate;
//    public $isTicketShow;
    public $isRouteAboutTickets;
//    public $isProfile;
//    public $isQuestion;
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
//        $this->isTicketIndex = $isTicketIndex;
//        $this->isTicketShow = $isTicketShow;
//        $this->isTicketsCreate = $isTicketsCreate;
//        $this->isProfile = $isProfile;
//        $this->isQuestion = $isQuestion;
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

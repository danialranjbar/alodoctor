<?php

namespace App\View\Components\Dashboard\Subcomponents;

use Illuminate\View\Component;

class ProfileHeader extends Component
{

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public $user,
        public $background = ''
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.dashboard.subcomponents.profile-header');
    }
}

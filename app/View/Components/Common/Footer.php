<?php

namespace App\View\Components\Common;

use Illuminate\View\Component;

class Footer extends Component
{
    /**
     * @var bool
     */
    private bool $footer;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($footer = true)
    {
        $this->footer = $footer;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.common.footer',[
            'footer' => $this->footer
        ]);
    }
}

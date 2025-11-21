<?php

namespace App\View\Components\Common;

use Illuminate\View\Component;

class Layout extends Component
{
    /**
     * @var bool
     */
    private bool $menu;
    /**
     * @var bool
     */
    private bool $footer;

    /**
     * @var string
     */
    private string $title;



    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        bool $menu = true,
        bool $footer = true,
        string $title = '',
    )
    {
        $this->menu = $menu;
        $this->footer = $footer;
        $this->title = $title;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.common.layout',get_object_vars($this));
    }
}

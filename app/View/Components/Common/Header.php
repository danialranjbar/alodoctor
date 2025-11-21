<?php

namespace App\View\Components\Common;

use Illuminate\View\Component;

class Header extends Component
{
    /**
     * @var bool
     */
    private bool $menu;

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
        string $title,
        bool $menu = true,
    )
    {
        $this->menu = $menu;
        $this->title = config('app.name') . ' | ' . $title;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.common.header')->with(get_object_vars($this));
    }
}

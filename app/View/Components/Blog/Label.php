<?php

namespace App\View\Components\Blog;

use Illuminate\View\Component;

class Label extends Component
{
    private $label;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($label)
    {
        $this->label = $label;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.blog.label',[
            'label' => $this->label
        ]);
    }
}

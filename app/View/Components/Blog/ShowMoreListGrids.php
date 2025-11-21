<?php

namespace App\View\Components\Blog;

use Illuminate\View\Component;

class ShowMoreListGrids extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(public $posts, public array $filters = [])
    {
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.blog.show-more-list-grids',[
            'posts'=> $this->posts,
            'filters' => $this->filters
        ]);
    }
}

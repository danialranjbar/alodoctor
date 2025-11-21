<?php

namespace App\View\Components\Blog;

use Illuminate\View\Component;

class SingleCommentList extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(public $post)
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
        return view('components.blog.single-comment-list', ['post' => $this->post]);
    }
}

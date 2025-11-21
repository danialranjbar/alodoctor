<?php

namespace App\View\Components\Question;

use Illuminate\View\Component;

class ListShowMore extends Component
{
    /**
     * @var array
     */
    private $filters;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.question.list-show-more', [
            'filters' => $this->filters
        ]);
    }
}

<?php

namespace App\View\Components\Question;

use App\Models\Question;
use Illuminate\View\Component;

class Single extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public Question $question,
        public string $background = ''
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
        return view('components.question.single');
    }
}

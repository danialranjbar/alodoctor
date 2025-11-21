<?php

namespace App\View\Components\Question;

use Illuminate\View\Component;

class DoctorAnswer extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public $question,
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
        return view('components.question.doctor-answer');
    }
}

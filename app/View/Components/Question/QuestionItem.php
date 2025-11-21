<?php

namespace App\View\Components\Question;

use Illuminate\View\Component;

class QuestionItem extends Component
{
    private $question;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($question)
    {
        $this->question = $question;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.question.question-item',[
            'question'=>  $this->question
        ]);
    }
}

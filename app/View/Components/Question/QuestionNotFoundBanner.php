<?php

namespace App\View\Components\Question;

use App\Models\Category;
use Illuminate\View\Component;

class QuestionNotFoundBanner extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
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
        $categories = Category::all();
        return view('components.question.question-not-found-banner');
    }
}

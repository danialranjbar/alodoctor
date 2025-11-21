<?php

namespace App\View\Components\Question;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\View\Component;

class ListLimit extends Component
{
    /**
     * @var int
     */
    private int $limit;

    /**
     * Create a new component instance.
     *
     * @param int $limit
     * @return void
     */
    public function __construct(int $limit)
    {
        $this->limit = $limit;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $questions = Question::GetLatestQuestions($this->limit);
        $categories_class = [
            'bade-color1',
            'bade-color2',
            'bade-color3',
        ];

        $results = [];
        $i = 0;
        foreach ($questions as $question){
            $category = $question->category()->first();
            $results[] = [
                'question' => $question,
                'category' => $category,
                'patient_question' => $question->question()->answer,
                'doctor_answer' => $question
                    ->answers()
                    ->where('answer_type_id', Answer::ANSWER_TYPE_DOCTOR)
                    ->first(),
                'category_color' =>  $categories_class[$i]
            ];
            $i++;
            if($i === count($categories_class)){
                $i = 0;
            }
        }

        return view('components.question.list-limit', ['questions' => $results]);
    }
}

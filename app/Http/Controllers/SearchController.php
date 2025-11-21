<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        $q = \request()->get('q');
        $navigation = [
            [
                'title' => 'test',
                'url' => '#',
            ],
            [
                'title' => 'test',
                'url' => '#',
            ],
            [
                'title' => 'test',
                'url' => '#',
            ],

        ];
        $filter = [
            'q' => $q
        ];
        $total = Question::query()
            ->leftJoin('answers','questions.id', '=', 'answers.question_id')
            ->where('answers.answer_type_id', Answer::ANSWER_TYPE_PATIENT)
            ->where('answers.answer', 'like', '%' . $q. '%')
            ->count()
        ;

        return view('search')
            ->with('navigation', $navigation)
            ->with('subtitle', $total . ' نتیجه')
            ->with('title', 'نتایج جست و جو ' .$q)
            ->with('filters', $filter);
    }
}

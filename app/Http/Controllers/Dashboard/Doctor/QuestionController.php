<?php

namespace App\Http\Controllers\Dashboard\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function answer($code)
    {
        $question = Question::getWithCode($code);
        if(!$question instanceof Question){
            abort(404);
        }


        return view('dashboard.doctor.question.answer', [
            'question' => $question,
            'title' => 'ثبت پاسخ'
        ]);
    }

    public function store(Request $request, $code){
        $request->validate([
            'answer' => [
                'required',
//                'min:50'
            ]
        ]);
        $question = Question::getWithCode($code);
        if(!$question instanceof Question){
            abort(404);
        }
        $question->DoctorAnswer(
            auth()->id(),
            $request->get('answer')
        );
        return redirect(route('dashboard.question'));
    }

}

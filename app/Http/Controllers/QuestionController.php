<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuestionController\ImageRequest;
use App\Http\Requests\QuestionController\Store;
use App\Models\Answer;
use App\Models\Category;
use App\Models\File;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class QuestionController extends Controller
{

    public function create(){
        return view('question_create',[
            'title' => ' ثبت سوال جدید',
            'sub_title' => '',
            'navigation' => [],
        ]);
    }
    public function store(Store $request){
        $age = (
            $request->has('age') &&
            !empty($request->get('age'))
        )? (int)$request->get('age') : null;
       $height = (
            $request->has('height') &&
            !empty($request->get('height'))
        )? (int)$request->get('height') : null;
       $weight = (
            $request->has('weight') &&
            !empty($request->get('weight'))
        )? (int)$request->get('weight') : null;
       $question_type_id = (
            $request->has('question_type_id') &&
            !empty($request->get('question_type_id'))
        )? (int)$request->get('question_type_id') : null;

       $gender = (
            $request->has('gender') &&
            !empty($request->get('gender'))
        )? (int)$request->get('gender') : null;



        $question = Question::Add(
            auth()->id(),
            $request->category_id,
            $request->question_type_id,
            $request->question,
            $age,
            $height,
            $weight,
            $gender,
            $request->sickness_history ?? null,
            $request->drugs_got ?? null,
        );

        $file_ids = [];
        if($request->has('files')){
            $files= $request->get('files');
            if(count($files)>2){
                abort(402);
            }
            $count = 0;
            foreach ($files as $file_id){
                if(!empty($file_id)){
                    $file = File::find(decrypt($file_id));
                    if($file instanceof File){
                        if($count < 2) {
                            $file_ids[] = $file->id;
                            $file->notIsTemp();
                        }
                        else{
                            $file->remove();
                        }
                        $count++;
                    }
                }
            }
        }

        if(count($file_ids) > 0){
            $question->images()->sync($file_ids);
        }

        return redirect(route('question.show',['code' => $question->code]));
    }
    public function image(ImageRequest $request){
        $file_name = auth()->id() . '_' . time() . '.'. $request->file->getExtension();
        $file_path = $request->file->getPathname();

        $file = File::upload($file_name, $file_path, false, true, '/question/' . auth()->id() . '/');
        return \response()->json([
            'id' => encrypt($file->id)
        ]);
    }

    public function all(){

        $filters = [];

        $navigation = [
            [
                'title' => 'خانه',
                'url' => route('home'),
            ],
            [
                'title' => 'تمام سوالات',
                'url' => route('question.list.all'),
            ],
        ];
        return view('question_list',[
            'filters' => $filters,
            'title' => 'لیست تمام پرسش ها ',
            'sub_title' => '',
            'background' => '#5A0737',
            'page' => 'all_questions',
            'navigation'=> $navigation
        ]);
    }

    public function list(Request $request){
        $questions = Question::query()
            ->select('questions.*');
        if($request->has('doctor_id')){
            $questions = $questions->where('questions.doctor_id', $request->get('doctor_id'));
        }
        if($request->has('user_id')){
            $user_id = $request->get('user_id');
            if(auth()->id() && !auth()->user()->isAdmin()){
                $user_id = auth()->id();
            }
            $questions = $questions->where('questions.user_id',$user_id);
        }
        else{
            $questions = $questions->where('questions.status_id', Question::STATUS_ACTIVE);
        }
        if($request->has('category_id')){
            $questions = $questions->where('questions.category_id', $request->get('category_id'));
        }

        if($request->has('q')){
            $questions = $questions
                ->leftJoin('answers','questions.id', '=', 'answers.question_id')
                ->where('answers.answer_type_id', Answer::ANSWER_TYPE_PATIENT)
                ->where('answers.answer', 'like', '%' . $request->get('q'). '%');
        }

        if(auth()->check()){
            if(auth()->user()->isPatient()){
                $user_id = auth()->id();
                $questions = $questions->where(function ($query) use ($user_id) {
                    $query->orWhere('questions.user_id', $user_id)
                        ->orWhere('questions.question_type_id', Question::QUESTION_TYPE_PUBLIC);
                });
            }
            else if($request->has('is_answered')){
                $questions = $questions->where('questions.is_answered', (int)$request->get('is_answered'));
            }
        }
        else{
            $questions = $questions->where('questions.question_type_id', Question::QUESTION_TYPE_PUBLIC);
        }

        $questions = $questions
            ->orderBy('questions.id', 'desc')
            ->simplePaginate(10);
        $result = [];
        $categories_class = [
            'bade-color1',
            'bade-color2',
            'bade-color3',
        ];
        $i = 0;
        foreach ($questions as $question){
            if($question instanceof Question){
                $category = $question->category()->first();
                $doctor_answer = $question
                    ->answers()
                    ->where('answer_type_id', Answer::ANSWER_TYPE_DOCTOR)
                    ->first();
                $item = [
                    'created_at' => jdate($question->created_at)->format('d F Y'),
                    'visit_count' => $question->visit_count,
                    'code' => $question->code,
                    'is_answered' => (int)$question->is_answered,
                    'patient_question' => $question->question()->answer,
                    'doctor_answer' => $doctor_answer ? $doctor_answer->answer : 'در انتظار پاسخ',
                    'category_color' =>  $categories_class[$i],
                    'category_name' =>  $category->name
                ];

                $result[] = $item;
                $i++;
                if($i === count($categories_class)){
                    $i = 0;
                }
            }
        }
        $json = [
            'questions' => $result,
            'has_more_page' => $questions->hasMorePages()
        ];
        return response()->json($json);
    }

    public function show(string $code){
        $question = Question::getWithCode($code);
        if(!$question instanceof Question){
            abort(404);
        }
        if($question->question_type_id === Question::QUESTION_TYPE_PRIVATE && auth()->id() !== $question->user_id){
            abort(403);
        }
        $category = $question->category()->first();
        $navigation = [
            [
                'title' => 'خانه',
                'url' => route('home'),
            ],
            [
                'title' => $category->name,
                'url' => route('category.show', ['category_id' => $category->id]),
            ],
        ];
        return view('question_show',[
            'question' => $question,
            'title' => 'نمایش سوال',
            'sub_title' => '',
            'background' => $category->color_code,
            'navigation' => $navigation,
        ]);
    }

    public function reply(){
        //TODO show question
    }



    public function like($code){
        $question = Question::getWithCode($code);
        if(!$question instanceof Question){
            abort(404);
        }
        if($question->question_type_id === Question::QUESTION_TYPE_PRIVATE && auth()->id() !== $question->user_id){
            abort(403);
        }
        $question->like(auth()->id());
        return back();
    }



    public function dislike($code){
        $question = Question::getWithCode($code);
        if(!$question instanceof Question){
            abort(404);
        }
        if($question->question_type_id === Question::QUESTION_TYPE_PRIVATE && auth()->id() !== $question->user_id){
            abort(403);
        }
        $question->like(auth()->id());
        return back();
    }








}

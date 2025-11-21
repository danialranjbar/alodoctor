<?php

namespace App\Http\Requests\QuestionController;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Store extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'category_id' => [
                'required',
                'numeric',
                Rule::exists('categories', 'id')
            ],
            'question_type_id' =>[
                'required',
                'numeric',
                'max:2',
                'min:1'
            ],
            'question' =>[
                'required',
                'string',
                'min:10'
            ],
            'age' =>[
                'numeric',
                'nullable'
            ],
            'height' =>[
                'numeric',
                'nullable'
            ],
            'weight' =>[
                'numeric',
                'nullable'
            ],
            'sickness_history' =>[
                'string',
                'nullable'
            ],
            'drugs_got' =>[
                'string',
                'nullable'
            ],





        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'انتخاب دسته بندی الزامی می باشد.',
            'category_id.numeric' => 'انتخاب دسته بندی الزامی می باشد.',
            'category_id.exists' => 'انتخاب دسته بندی الزامی می باشد.',
            'question.required' => 'متن سوال الزامی می باشد.',
            'question.min' => 'متن سوال باید حداقل 10 کاراکتر باشد.',

        ];
    }
}

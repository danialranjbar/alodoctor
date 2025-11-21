<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        //TODO show list of categories
    }
    public function show($category_id)
    {
        $filters['category_id'] = $category_id;
        $category = Category::find($category_id);
        if(!$category instanceof Category){
            abort(404);
        }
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

        return view('question_list',[
            'page' => 'category',
            'background' => $category->color_code,
            'image' => $category->picture()->first()->getUrl(),
            'filters' => $filters,
            'title' =>  $category->name,
            'sub_title' => sprintf('کاربران %s پرسش در این دسته بندی مطرح کرده اند.', $category->question_count),
            'navigation'=> []
        ]);
    }
}

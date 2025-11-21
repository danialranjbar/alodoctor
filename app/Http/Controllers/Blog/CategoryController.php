<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(int $id){
        $category = Category::find($id);
        if(!$category){
            abort(404);
        }

        return view('blog.list',[
            'category'=> $category,
            'title'=> $category->name,
            'filters' => ['category_id' =>$category->id],
            'page' => 'post-category',
        ]);
    }
}

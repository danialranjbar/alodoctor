<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(){
        $q = request()->get('q');
        if(!$q){
            abort(404);
        }

        return view('blog.list',[
            'title'=> 'جست و جو ' . $q,
            'filters' => ['q' =>$q],
            'page' => 'post-search',
        ]);

    }

}

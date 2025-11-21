<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(int $post_id){
        $post = Post::find($post_id);
        if(!$post instanceof Post){
            abort(404);
        }
        $category = $post->category()->first();
        $navigation = [
            [
                'title' => 'بلاگ',
                'url' => route('blog.index'),
            ],
            [
                'title' => $category->name,
                'url' => route('blog.category.show', ['id' => $category->id]),
            ],
        ];
        return view('blog.post')->with('post', $post)->with('navigation', $navigation);
    }

    public function list(Request $request){
        $posts = Post::query();

        if($request->has('category_id')){
            $posts = $posts->where('posts.category_id', $request->get('category_id'));
        }
        if($request->has('q')){
            $posts = $posts->where(function ($query) use ($request) {
                $query
                    ->orWhere('posts.short_description', 'like', '%' .$request->get('q') .'%')
                    ->orWhere('posts.description', 'like', '%' .$request->get('q') .'%')
                    ->orWhere('posts.title', 'like', '%' .$request->get('q') .'%')
                ;
            });
        }

        $posts = $posts
            ->orderBy('posts.id', 'desc')
            ->simplePaginate(3);
        $result = [];

        foreach ($posts as $post){
            if($post instanceof Post){
                $result[] = [
                    'image_url' => $post->picture()->first()->getUrl(),
                    'title' => $post->title,
                    'id' => $post->id,
                    'link' => route('blog.post.show',['id' => $post->id]),
                    'label' => $post->category()->first()->name,
                    'short_description' => $post->short_description,
                    'created_at' => jdate($post->created_at)->format('d F Y'),
                ];
            }
        }
        $json = [
            'posts' => $result,
            'has_more_page' => $posts->hasMorePages()
        ];
        return response()->json($json);
    }

}

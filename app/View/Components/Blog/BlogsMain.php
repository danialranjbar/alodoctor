<?php

namespace App\View\Components\Blog;

use App\Models\Post;
use Illuminate\View\Component;

class BlogsMain extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $posts = Post::GetList()->latest()->limit(4)->get();
        $bottom_posts = [];
        $first = true;
        foreach ($posts as $post){
            if($first){
                $first = false;
                $top_post = $post;
                continue;
            }
            $bottom_posts[] = $post;
        }
        return view('components.blog.blogs-main',[
            'top_post' => $top_post,
            'bottom_posts' => $bottom_posts,
        ]);
    }
}

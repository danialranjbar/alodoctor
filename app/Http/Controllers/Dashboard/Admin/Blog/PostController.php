<?php

namespace App\Http\Controllers\Dashboard\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\File;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostController extends Controller
{


    public function index()
    {
        $posts = Post::query()->orderBy('id', 'desc')->paginate(10);
        return view('dashboard.admin.post.list', ['posts' => $posts]);
    }



    public function create()
    {
        $categories = Category::all();
        return view('dashboard.admin.post.form', ['categories' => $categories]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => [
                'required',
                'min:10'
            ],
            'short_description' => [
                'required',
                'min:10'
            ],
            'description_1' => [
                'required',
                'min:200'
            ],
            'description_2' => [
                'required',
                'min:200'
            ],
            'description_3' => [
                'required',
                'min:200'
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id'),
                'numeric',
            ],
            'image' => [
                'required',
                'image',
                'file',
                'max:2048',
            ]

        ]);
        $description =
            $request->get('description_1') .
            '<div class="highlight my-4">' .
            $request->get('description_2') .
            '</div>' .
            $request->get('description_3');
        Post::add(
            $request->get('title'),
            $description,
            $request->get('short_description'),
            (int)$request->get('category_id'),
            $request->image->getPathname()
        );


        return redirect(route('dashboard.admin.blog.post.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }



    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $exp = explode('<div class="highlight my-4">', $post->description);
        $description_1 = $exp[0];
        $exp1 = explode('</div>', $exp[1], 2);
        $description_2 = $exp1[0];
        $description_3 = $exp1[1];
        $categories = Category::all();


        return view('dashboard.admin.post.form', [
            'post' => $post,
            'description_1' => $description_1,
            'description_2' => $description_2,
            'description_3' => $description_3,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => [
                'required',
                'min:10'
            ],
            'short_description' => [
                'required',
                'min:10'
            ],
            'description_1' => [
                'required',
                'min:200'
            ],
            'description_2' => [
                'required',
                'min:200'
            ],
            'description_3' => [
                'required',
                'min:200'
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id'),
                'numeric',
            ],
            'image' => [
                'image',
                'file',
                'max:2048',
            ]

        ]);
        $description =
            $request->get('description_1') .
            '<div class="highlight my-4">' .
            $request->get('description_2') .
            '</div>' .
            $request->get('description_3');
        $post = Post::find($id);
        if(!$post instanceof Post){
            abort(404);
        }
        $post->title = $request->get('title');
        $post->description = $description;
        $post->title = $request->get('title');
        $post->short_description = $request->get('short_description');
        $post->category_id = $request->get('category_id');
        if($request->has('image')){
            $post->picture()->first()->remove();
            $picture_name = basename($request->image->getPathname());
            $picture = File::upload(
                $picture_name,
                $request->image->getPathname(),
                true
            );
            $post->file_id = $picture->id;
        }

        return redirect(route('dashboard.admin.blog.post.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return
     */
    public function destroy($id)
    {
        $post = Post::find($id);
        if(!$post instanceof Post){
            abort(404);
        }
        $post->delete();
        return back();

    }
}

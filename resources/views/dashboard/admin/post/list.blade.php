@extends('dashboard.dashboard')

@section('leftPanel')
    <div class="col-3 text-center">
        <a href="{{route('dashboard.admin.blog.post.create')}}" class="danielbtn  d-none d-sm-block">پست جدید</a>
    </div>
    <table class="table">
        <thead>
        <tr>
            <td>شماره</td>
            <td>عنوان</td>
            <td>توضیح کوتاه</td>
            <td>عملیات</td>
        </tr>
        </thead>
        <tbody>
        @foreach($posts as $post)
            <tr>
                <td>{{$post->id}}</td>
                <td>{{$post->title}}</td>
                <td>{{$post->short_description}}</td>
                <td>
                    <a href="{{route('dashboard.admin.blog.post.edit', ['post' => $post->id])}}">ویرایش</a>
                    <form method="post" action="{{route('dashboard.admin.blog.post.destroy', ['post' => $post->id])}}">
                        <input type="hidden" name="_method" value="DELETE">
                        @csrf
                        <input type="submit" value="حذف">
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $posts->links() }}
@endsection

@extends('dashboard.dashboard')

@section('leftPanel')
            <table class="table">
                <thead>
                    <tr>
                        <td>شماره</td>
                        <td>نام و نام خانوادگی</td>
                        <td>متن نظر</td>
                        <td>عملیات</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comments as $comment)
                        <tr>
                            <td>{{$comment->id}}</td>
                            <td>{{$comment->name}}</td>
                            <td>{{$comment->comment}}</td>
                            <td>
                                <a style="color: green" href="{{route('dashboard.admin.comment.active', ['comment_id' => $comment->id])}}">تایید</a>
                                <a style="color: red" href="{{route('dashboard.admin.comment.reject', ['comment_id' => $comment->id])}}">رد</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
@endsection

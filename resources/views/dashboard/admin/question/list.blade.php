@extends('dashboard.dashboard')

@section('leftPanel')
            <table class="table">
                <thead>
                    <tr>
                        <td>شماره</td>
                        <td>متن سوال</td>
                        <td>سن</td>
                        <td>قد</td>
                        <td>وزن</td>
                        <td>جنسیت</td>
                        <td>سابقه بیماری</td>
                        <td>سابقه مصرف دارو</td>
                        <td>نوع سوال</td>
                        <td>عملیات</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $question)
                        <tr>
                            <td>{{$question->id}}</td>
                            <td>{{$question->question()->answer}}</td>
                            <td>{{$question->age}}</td>
                            <td>{{$question->height}}</td>
                            <td>{{$question->weight}}</td>
                            <td>{{$question->gender}}</td>
                            <td>{{$question->sickness_history}}</td>
                            <td>{{$question->drugs_got}}</td>
                            <td>
                                @if($question->question_type_id === \App\Models\Question::QUESTION_TYPE_PUBLIC)
                                    عمومی
                                @else
                                    خصوصی
                                @endif
                            </td>
                            <td>
                                <a style="color: green" href="{{route('dashboard.admin.question.active', ['question_id' => $question->id])}}">تایید</a>
                                <a style="color: red" href="{{route('dashboard.admin.question.reject', ['question_id' => $question->id])}}">رد</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
@endsection

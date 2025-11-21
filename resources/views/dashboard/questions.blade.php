@extends('dashboard.dashboard')

@section('leftPanel')
    <x-question.list-show-more :filters="$filters"></x-question.list-show-more>
@endsection

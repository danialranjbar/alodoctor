<x-common.layout title="{{$title}}">
    <x-common.page-header
        :title="$title"
        :subtitle="$sub_title"
        :navigation="$navigation"
        page="question-create"
        background="#5A0737"
    ></x-common.page-header>
    <x-question.attention-box/>
    <x-question.create-main/>
</x-common.layout>

<x-common.layout title="{{$title}}">
    <x-common.page-header
        :title="$title"
        :subtitle="$sub_title"
        :navigation="$navigation"
        page="show_question"
        :background="$background"
    ></x-common.page-header>
    <x-question.single :background="$background" :question="$question"></x-question.single>
</x-common.layout>

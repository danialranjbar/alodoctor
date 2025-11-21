<x-common.layout :title="$post->title">
    <x-common.page-header
        :title="$post->title"
        :subtitle=" jdate($post->created_at)->format('d F Y')"
        page="blog-single"
        background="#5A0737"
        :navigation="$navigation"
        cover="{{$post->picture()->first()->getUrl()}}"
    ></x-common.page-header>
    <x-blog.single-main :post="$post"></x-blog.single-main>
</x-common.layout>

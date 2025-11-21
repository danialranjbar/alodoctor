<x-common.layout :title="$title">
    <x-common.page-header
        title="بلاگ تخصصی پوست و مو"
        :subtitle="$title"
        :page="$page"
        :navigation="[]"
        background="#5A0737"
{{--        :background="$category->color_code"--}}
    ></x-common.page-header>

    <section class="position-relative w-100 ">
        <section class="container m-auto w-100" style="">
            <x-blog.show-more-list-grids :posts="[]" :filters="$filters"></x-blog.show-more-list-grids>
        </section>
    </section>

</x-common.layout>

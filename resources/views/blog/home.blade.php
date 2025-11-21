<x-common.layout title="بلاگ تخصصی پوست و مو">
    <x-common.page-header
        title="بلاگ تخصصی پوست و مو"
        subtitle="مقالات مرتبط با پوست و مو"
        page="blog-home"
        :navigation="[]"
        background="#5A0737"
        image="/images/doctor-header.png"
    ></x-common.page-header>
    <section class="position-relative w-100 ">
        <section class="container m-auto w-100" style="">
            <x-blog.blogs-main></x-blog.blogs-main>
        </section>
    </section>

</x-common.layout>

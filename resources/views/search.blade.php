<x-common.layout>
    <x-common.page-header
        :title="$title"
        :subtitle="$subtitle"
        :navigation="$navigation"
        page="search"
        background="#5A0737"
    ></x-common.page-header>
    <section class="u-clearfix u-container-align-center u-section-4" >
        <x-question.list-show-more :filters="$filters"></x-question.list-show-more>
    </section>
</x-common.layout>

<x-common.layout>
    <x-common.page-header title="{{$title}}"  subtitle="{{$sub_title}}"  :navigation="$navigation" page="register" header="1"></x-common.page-header>
    <section class="u-clearfix u-container-align-center u-section-4" >
        <x-question.list-show-more :filters="$filters"></x-question.list-show-more>
    </section>
</x-common.layout>

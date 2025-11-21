<x-common.layout :title="$title">
    <x-common.page-header
        :title="$title"
        :subtitle="$sub_title"
        :navigation="$navigation"
        :page="$page"
        :background="$background"
        :image="$image??''"
    />
    <section class="u-clearfix u-container-align-center u-section-4" >
        <x-question.list-show-more :filters="$filters"/>
    </section>
</x-common.layout>

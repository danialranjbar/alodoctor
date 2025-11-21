<x-common.layout :title="$title">
    <x-common.page-header
        :title="$title"
        :subtitle="$subtitle"
        :navigation="$navigation"
        page="doctor"
        background="#5A0737"
    ></x-common.page-header>
    <section class="u-clearfix u-container-align-center u-section-4" >
        <x-doctors.list-all></x-doctors.list-all>
    </section>
</x-common.layout>

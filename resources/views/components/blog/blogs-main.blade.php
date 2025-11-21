<div class="hero-container row flex-column-reverse flex-lg-row flex-lg-row">
    <div class="col-md-12 col-lg-3 mt-2">
        <x-category.categories-aside/>
    </div>
    <div class="col-md-12 col-lg-9">
        <div class="d-md-block d-lg-none">
            <h2 class="fs-6 text-center fw-bolder">تازه ترین های پزشکی</h2>
        </div>
        <x-blog.blog-tile :post="$top_post"/>
    </div>
</div>
<x-blog.show-more-list-grids :posts="$bottom_posts"></x-blog.show-more-list-grids>

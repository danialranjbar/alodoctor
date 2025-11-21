<div class="u-clearfix u-sheet u-sheet-1 post-list p-4">
    <div class="blog-list d-flex flex-column flex-lg-row post-grids">
        @foreach($posts as $post)
            <x-blog.blog-tile :post="$post"/>
        @endforeach
    </div>
    <div class="show-more-post-button-container">
        <a href="{{route('blog.index')}}" class="show-more-post-button">
            مشاهده همه
        </a>
    </div>
</div>
<style>
    .blog-list{
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
        gap: 1rem;
    }
    .blog-list>*{
        flex-grow: 1;
        flex-shrink: 1;
        flex-basis: 171px;
    }
</style>

<div class="container my-4">
    <div class="row single-main position-relative">
        <x-blog.single-summary/>
        <article id="post" class="col-lg-9 col-md-12">
            <div class="post-description">
                {!! $post->description !!}
            </div>
            <x-blog.single-comment-form :post="$post"/>
            <x-blog.single-comment-list :post="$post"/>
            <x-blog.single-comment-send-otp/>
        </article>

    </div>
</div>


<section class="blog bg-white p-0  position-relative">
    <div class="blog__image-container">
        <a href="{{route('blog.post.show',['id' => $post->id])}}">
            <img class="w-100" src="{{$post->picture()->first()->getUrl()}}" alt={{$post->title}}>
        </a>
        <x-blog.label :label="$post->category()->first()->name"/>
    </div>
    <article class="p-2">
        <h3 class="blog__title">
            <a href="{{route('blog.post.show',['id' => $post->id])}}">
                {{$post->title}}
            </a>
        </h3>
        <p class="blog__excerpt">
            {{$post->short_description}}
        </p>
        <p class="blog__time max-content mb-0">
            ارسال شده در
            <time>{{jdate($post->created_at)->format('d F Y')}} </time>
        </p>
    </article>
</section>
<style>
    .blog__title{
        font-size: 1.2rem;
    }
</style>

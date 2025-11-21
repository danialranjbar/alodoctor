<aside class="bg-white categories ">
    <x-blog.blog-search/>
    <div class="categories-list-wrapper w-100 overflow-x-scroll">
        <ul class="categories-list p-0 m-0 d-flex flex-row flex-lg-column justify-content-center align-items-start">
            @foreach($categories as $category)
                <li class="categories-list__item {{--active--}} d-flex justify-content-between align-items-center w-100">
                    <a  class="w-100 p-2 d-flex justify-content-between align-items-center"
                        href="{{route('blog.category.show',['id' => $category->id])}}">
                        <div class="categories-list__item__content d-flex flex-column flex-lg-row gap-2">
                            <img class="d-block m-auto" src="{{$category->icon()->first()->getUrl()}}" alt="{{$category->name}}" style="max-width: 20px;">
                            <span class="text-center">{{$category->name}}</span>
                        </div>
                        <span class="d-none d-lg-block">{{$category->Posts()->count()}} مقاله</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>

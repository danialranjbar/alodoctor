<header class="blog-search categories__header w-100 d-flex justify-content-center align-items-center">
    <input id="blog_search_query" class="border-0  w-100 h-100" type="text" placeholder="جستجو بین مقالات">
    <button class="danielbtn danielbtn_square" onclick="searchBlog()"><img src="{{asset('/images/search 1.png')}}" alt="search"></button>
</header>
<script>
    function searchBlog(){
        let url = '{{route('blog.post.search')}}/?q='+ $('#blog_search_query').val();
        window.location.assign(url)
    }
</script>

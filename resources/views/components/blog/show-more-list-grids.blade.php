<div class="blogs mt-3 d-flex flex-column justify-content-center align-items-center gap-5">
        <div class="post-items blogs__wrapper d-flex justify-content-center justify-content-lg-between align-items-center flex-wrap gap-3">
            @foreach($posts as $post)
                <x-blog.blog-tile :post="$post"></x-blog.blog-tile>
            @endforeach
        </div>
        <div class="load-result text-center" style="display: none">
            در حال دریافت اطلاعات
        </div>
        <div class="no-result text-center" style="display: none">
            مقاله ای وجود ندارد
        </div>

    <button onclick="nextPage()" class="show-more-post-button danielbtn border-color-primary tempted mb-5">مشاهه بیشتر</button>
</div>
<script>
    let filters = JSON.parse('{!! json_encode($filters) !!}');
    filters.page = 1;
    function loadList(){
        $('.load-result').show();
        jQuery.ajax({
            url: '{{route('blog.post.list.filter')}}'  ,
            type: 'get',
            data: filters,
            success: function (json) {
                $('.load-result').hide();
                json.posts.forEach(function (a){
                    $('.no-result').hide();
                    html = '<section class="post-item blog bg-white p-0  position-relative">'+
                        '<div class="blog__image-container">'+
                        '<a href="'+a.link+'">'+
                        '<img class="w-100" src="' + a.image_url + '" alt="'+a.title+'">'+
                        '</a>'+
                    '<div class="label go-top-right position-absolute">'+
                    a.label +
                    '</div>'+
                        '</div>'+
                    '<article class="p-2">'+
                        '<h3 class="blog__title h5">'+
                            '<a href="'+a.link+'">'+
                                a.title+
                            '</a>'+
                        '</h3>'+
                        '<p class="blog__excerpt">'+
                            a.short_description+
                        '</p>'+
                        '<p class="blog__time max-content mb-0">'+
                            'ارسال شده در'+
                            '<time>'+a.created_at+'</time>'+
                        '</p>'+
                    '</article>'+
                '</section>';
                    $('.post-items').append(html);
                })
                if(!json.has_more_page){
                    $('.show-more-post-button').hide()
                }
                else{
                    $('.show-more-post-button').show()
                }
                if($('.post-item').length === 0){
                    $('.no-result').show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    }
    function nextPage(){
        filters.page += 1;
        loadList();
        return false;
    }
    @if(count($posts) === 0)
        loadList();
    @endif
</script>

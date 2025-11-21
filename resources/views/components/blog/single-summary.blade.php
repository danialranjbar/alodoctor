<aside class="single-blog-sidebar pt-2 ps-4 pe-4 pb-4 mb-4 pb-1 col-lg-3 col-md-12 height-max-content styled-scrollbars">
    <div class="single-blog-sidebar__wrapper card p-4">
        <section class="summary">
            <h3 class="summary__header h6 fw-bolder text-primary-daniel">در این مقاله میخوانید</h3>
            <ul class="summary__list p-0 m-0">
            </ul>
        </section>
        <x-blog.single-social-share/>
    </div>
</aside>

<script>
    $(document).ready(function () {
        $('article#post .post-description h3').each(function (a, b) {
            let subtitle_name = 'subtitle_' + a;
            $(b).attr('id', subtitle_name);
            $('.summary__list').append(
                '<li class="summary__list-item"><a href="#' + subtitle_name + '"> ' + $(b).text() + '</a></li>'
            )
            // $('.summary__list').append(
            //     '<li class="summary__list-item"><a href="#' + subtitle_name + '"> ' + $(b).text() + '</a></li>'
            // )
            // $('.summary__list').append(
            //     '<li class="summary__list-item"><a href="#' + subtitle_name + '"> ' + $(b).text() + '</a></li>'
            // )
            // $('.summary__list').append(
            //     '<li class="summary__list-item"><a href="#' + subtitle_name + '"> ' + $(b).text() + '</a></li>'
            // )
        })
    })
</script>

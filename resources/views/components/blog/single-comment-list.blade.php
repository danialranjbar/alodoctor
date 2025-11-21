@if(count($comments = $post->comments()->get()))
    <section class="comment-list" class="p-5">
        <div class="pb-3"  style="font-size: 18px">نظرات کاربران ({{count($comments)}})</div>
        <div class="row pt-3 ps-2 pe-2 pb-3" style="background: #fff">
            @foreach($comments as $comment)
                <div class="comment-item pb-3" >
                    <div class="comment-title pb-2" dir="rtl">
                        <span class="comment-name float-start ps-2" >
                            {{$comment->name}}
                        </span>
                        <span class="comment-date" style="font-size: 10px;color: #5C5C5C">
                            {{jdate($comment->created_at)->format('d F Y')}}
                        </span>
                    </div>
                    <div class="comment-body pb-3" style="border-bottom: 1px solid #8980A1;">
                        {{$comment->comment}}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif



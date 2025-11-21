<div class="w-100 text-white bg-transparent position-relative" style="height: 284px;">
    <div class="absolute-center text-center">
        <h3 class="text-primary--darken">آیا این سؤال دغدغه شما هم بود؟</h3>
        <div class="d-flex justify-content-center align-items-center gap-2">
            <a class="box bg-white p-3 border border-color-primary d-flex justify-content-between align-items-center gap-3" href="{{route('question.like', ['code' => $question->code])}}">
                <img src="{{asset('images/icons/like-purple.png')}}" alt="پسندیدم">
                <span class="fw-bolder" style="color: var(--primary);">بله</span>
            </a>
            <a class="box bg-white p-3 border  d-flex justify-content-between align-items-center gap-3" href="{{route('question.dislike', ['code' => $question->code])}}">
                <img src="{{asset('images/icons/dislike.png')}}" alt="نپسندیدم">
                <span class="text-muted">خیر</span>
            </a>
        </div>
    </div>
</div>


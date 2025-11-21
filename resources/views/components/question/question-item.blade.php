<div class="question-item">
    <div class="question-detail">
            <div class="meta_desktop meta d-none d-sm-block ">
            <div class="question-category-badge {{$question['category_color']}}">{{$question['category']->name}}</div>
            <div class="question-create-at"> {{jdate($question['question']->created_at)->format('d F Y')}}</div>
            <div class="question-view-count">بازدید {{$question['question']->visit_count}}</div>
        </div>
        <div class="question-body">
            <div class="question w-100">
                <span class="question-term">سوال</span>
                {{$question['patient_question']}}

                <div class="question-footer mt-2 w-100 d-flex justify-content-between align-items-center">
                    <a class="show-details" href="{{route('question.show', ['code' => $question['question']->code])}}">مشاهده جزییات</a>
                    <div class="meta_mobile meta d-block d-sm-none d-flex justify-content-end align-items-center">
                        <div class="question-create-at">22 آذر 1401</div>
                        <div class="question-view-count d-flex justify-content-center align-items-center gap-1"><i class="fal fa-eye"></i>بازدید 743</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="doctor-answer w-100 curp" data-code="{{$question['question']->code}}" onclick="showAnswerBox(this)">
        <div class="doctor-answer-header">
            <div class="doctor-answer-button">
                پاسخ پزشک
                <span class="bottom-arrow-doctor-answer"></span>
            </div>
        </div>
        <div class="doctor-answer-body p-1">
            @if($question['doctor_answer'])
                {{$question['doctor_answer']->answer}}
            @else
                در انتظار پاسخ
            @endif
        </div>
    </div>
</div>

<style>
    .question-footer{
        font-size: .8rem;
    }
    .question-footer .meta{
        font-size: inherit;
    }
    /*.question-item .fal.fa-eye{*/
    /*    font-size: .8rem;*/
    /*}*/
</style>

<script>
    function showAnswerBox(that){
        $(that).find('.doctor-answer-body').slideDown()
        $(that).attr('onclick', 'hidAnswerBox(this)')
        $(that).toggleClass('active')
    }
    function hidAnswerBox(that){
        $(that).find('.doctor-answer-body').slideUp()
        $(that).attr('onclick', 'showAnswerBox(this)')
        $(that).toggleClass('active')
    }
</script>

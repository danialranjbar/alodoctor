<div class="u-clearfix u-sheet{{-- u-sheet-1--}} question-list">

    @foreach($questions as $question)
        <x-question.question-item :question="$question"/>
    @endforeach

    <div class="show-more-question-button-container">
        <a href="{{route('question.list.all')}}" class="danielbtn tempted border-color-primary">
            مشاهده همه
        </a>
    </div>

</div>

<script>
    function showAnswerBox(that){
        $(that).find('.doctor-answer-body').slideDown();
        $(that).attr('onclick', 'hidAnswerBox(this)');
        $(that).toggleClass('active');
        jQuery.ajax({
            url: '{{route('question.show',['code' => 'code'])}}'.replace('code', $(that).data('code'))   ,
            type: 'get',
            success: function (json) {
            },
            error: function (xhr, ajaxOptions, thrownError) {
                console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    }
    function hidAnswerBox(that){
        $(that).find('.doctor-answer-body').slideUp();
        $(that).attr('onclick', 'showAnswerBox(this)');
        $(that).toggleClass('active');
    }

</script>

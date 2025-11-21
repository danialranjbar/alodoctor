<div class="u-clearfix w-100 u-sheet-1 question-list">
    <div class="container question-items">
        <div class="no-result text-center" style="display: none">
            سوالی وجود ندارد
        </div>
    </div>
    <div class="load-result text-center">
        در حال دریافت اطلاعات
    </div>


    <div class="show-more-question-button-container" >
        <button onclick="nextPage()" class="danielbtn tempted border-color-primary" style="display: none">
            مشاهده بیشتر
        </button>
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
    let filters = JSON.parse('{!! json_encode($filters) !!}');
    filters.page = 1;
    function loadList(){
        $('.load-result').show();
        jQuery.ajax({
            url: '{{route('question.list.filter')}}'  ,
            type: 'get',
            data: filters,
            success: function (json) {
                $('.load-result').hide();
                json.questions.forEach(function (a){
                    $('.no-result').hide();
                    @if(auth()->id() &&auth()->user()->isDoctor())
                        let doctor_answer_link = '{{route('dashboard.doctor.question.answer',
                            ['code' => 'code'])}}'.replace('code',a.code);

                    @else
                    @endif
                    html = '<div class="question-item">'+
                        '<div class="question-detail">'+
                        '<div class="meta d-none d-sm-block ">'+
                        '<div class="question-category-badge ' + a.category_color + '">' + a.category_name + '</div>'+
                        '<div class="question-create-at">' + a.created_at + '</div>'+
                        '<div class="question-view-count">بازدید ' + a.visit_count + '</div>'+
                        '</div>'+
                        '<div class="question-body">'+
                        '<div class="question w-100">'+
                        '<span class="question-term">سوال</span>'+
                        a.patient_question +
                        ''+
                        '<div class="question-footer mt-2 w-100 d-flex justify-content-between align-items-center">'+
                        '<a class="show-details" href="'+'{{route('question.show',['code' => 'code'])}}'.replace('code',a.code)+'">مشاهده جزییات</a>'+
                        '<div class="meta d-block d-sm-none d-flex justify-content-end align-items-center">'+
                        ' <div class="question-create-at">' +a.created_at+ '</div>'+
                        '<div class="question-view-count d-flex justify-content-center align-items-center gap-1"><i class="fal fa-eye"></i>بازدید 743</div>'+
                        '</div>'+
                        '</div>'+
                        '</div>'+
                        '</div>'+
                        '</div>'+
                        '<div class="doctor-answer w-100 curp"  data-code="'+a.code+'" onclick="showAnswerBox(this)">'+
                        '<div class="doctor-answer-header">'+
                        '<div class="doctor-answer-button">'+
                        '                                پاسخ پزشک'+
                        '<span class="bottom-arrow-doctor-answer"></span>'+
                        ' </div>'+
                        ' </div>'+
                        ' <div class="doctor-answer-body p-1">'+
                        @if(auth()->id() && auth()->user()->isDoctor())
                            '<a class="danielbtn col-3" href="'+doctor_answer_link+'">ثبت پاسخ</a>' + ' ' +
                        @endif
                        a.doctor_answer +
                        '</div>'+
                        '</div>'+
                        '</div>'+
                        '</div>';
                   $('.question-items').append(html);
                })
                if(!json.has_more_page){
                    $('.show-more-question-button').hide()
                }
                else{
                    $('.show-more-question-button').show()
                }
                if($('.question-item').length === 0){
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
    setTimeout(function (){
        loadList();
    }, 5000);

</script>

<x-common.layout title="{{$title}}">
    <x-common.page-header title="{{$title}}" background="#5A0737"  subtitle=""  :navigation="[]" page="doctor-single" header="1"></x-common.page-header>
    <section class="bg-white">
        <header class="container d-flex justify-content-between p-4">
        <span class="chip chip--approved">
            {{$question->category()->first()->name}}
        </span>
            <span class="question-main__meta d-flex justify-content-around align-items-center gap-2">
            <span class="border border-top-0 border-right-0 border-bottom-0 pe-2" style="border-right: 0px!important;">
                <img src="{{asset('/images/icons/eye.png')}}" alt="بازدید">
                <span class="text-muted">بازدید</span>
                <span class="text-muted">{{$question->visit_count}}</span>
            </span>
            <time class="text-muted">
                 {{jdate($question->created_at)->format('d F Y')}}
            </time>
        </span>
        </header>
        <div class="container wrapper p-4">
            <div class="content">
                <article class="content container d-flex justify-content-between align-items-start">
                    <div class="question">
                        <span class="text-primary--darken">سوال</span>
                        <p class="d-inline">
                            {{$question->question()->answer}}
                        </p>
                    </div>
                </article>
                <div class="additional-info d-flex justify-content-between align-items-center gap-2 mt-4">
                    @if($question->sickness_history !== null)
                        <div class="flat-card additional-info__disease-history p-2">
                            <h3 class="fs-6 text-muted key">سوابق بیماری</h3>
                            <p class="m-0 text-muted value">{{$question->sickness_history}}</p>
                        </div>
                    @endif
                    @if($question->drugs_got !== null)
                        <div class="flat-card additional-info__medicine p-2">
                            <h3 class="fs-6 text-muted key">دارو های درحال مصرف</h3>
                            <p class="m-0 text-muted value">{{$question->drugs_got}}</p>
                        </div>
                    @endif
                    <div
                        class="flat-card additional-info__profile p-2 d-flex justify-content-between gap-3 align-items-center">
                        @if(
                        $question->gender !== null ||
                        $question->age !== null ||
                        $question->height !== null ||
                        $question->weight !== null
                        )
                            <div
                                class=" p-2 d-flex justify-content-start gap-3 align-items-center">
                                @if($question->gender !== null)
                                    <div class="additional-info__profile__batch">
                                        <span class="span text-primary-daniel key">جنسیت</span>
                                        <span class="text-muted value">
                                @if($question->gender === 0)خانم@else آقا@endif</span>
                                    </div>
                                @endif
                                @if($question->age !== null)
                                    <div class="additional-info__profile__batch">
                                        <span class="span text-primary-daniel key">سن</span>
                                        <span class="text-muted value">{{$question->age}}</span>
                                    </div>
                                @endif
                                @if($question->height !== null)
                                    <div class="additional-info__profile__batch">
                                        <span class="span text-primary-daniel key">قد</span>
                                        <span class="text-muted value">{{$question->height}}</span>
                                    </div>
                                @endif
                                @if($question->weight !== null)
                                    <div class="additional-info__profile__batch">
                                        <span class="span text-primary-daniel key">وزن</span>
                                        <span class="text-muted value">{{$question->weight}}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                        @if($question->images()->count() > 0)
                            <div class="additional-info__attachment curp">
                                <img src="{{asset('images/icons/attach.png')}}" alt="ضمیمه">
                                <span class="text-primary-daniel">مشاهده عکس ضمیمه</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div>
                <form method="post" action="{{route('dashboard.doctor.question.answer.store',['code'=> $question->code])}}">
                    @csrf
                    <div class="form-group">
                        <label for="answer">
                            متن جواب
                        </label>
                        <textarea name="answer" id="answer" class="form-text" rows="10" cols="100%" placeholder="متن جواب شما">{{old('answer')}}</textarea>
                    </div>
                    <input class="danielbtn" type="submit" value="ارسال پاسخ">
                </form>
            </div>
        </div>
        @if($question->images()->count() > 0)
            <x-question.attached-photo :question="$question"/>
        @endif

    </section>
    <script>
        $('.additional-info__attachment').on('click',function(){
            console.log('clicked')
            $('.backdropfilter').toggleClass('in-the-sky')
        })
    </script>
</x-common.layout>

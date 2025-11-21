<section class="container doctor-answer bg-white" style="border-top: 2px solid var(--primary)!important;">
    @if($question->is_answered === 1)
        <header class="d-flex justify-content-between align-items-center">
            <h3 class="text-primary-daniel fs-6">پاسخ پزشک</h3>
            <div class="doctor-answer__time text-muted" style="font-size: .7rem;">
                <span class="">ارسال شده در</span>
                <time class="">25 آبان</time>
            </div>
        </header>
        <p style="text-align: justify">
            {{$question->answers()->where('answer_type_id',\App\Models\Answer::ANSWER_TYPE_DOCTOR)->orderBy('id', 'desc')->first()->answer}}
        </p>
        <x-dashboard.subcomponents.profile-header :background="$background" :user="$question->doctor()->first()"/>
    @else
        <p style="text-align: justify">
        <div class="max-content" style="margin: auto;">
            <img src="{{asset('/images/icons/loading.png')}}" alt="درحال لود">
        </div>
        </p>
    @endif

</section>

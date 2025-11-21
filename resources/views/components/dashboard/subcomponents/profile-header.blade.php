<header class="profile__header p-2 d-flex gap-2 justify-content-around align-items-end"
@if($background)
    style="background: {{$background}}"
    @endif
>
    <div class="dr__avatar">
        <img src="{{ asset('images/dr_avatar.png') }}" alt="{{$user->getFullName()}}">
    </div>
    <div class="dr__info d-flex flex-column justify-content-between">
        <div class="dr__name mb-auto">
            دکتر  {{$user->getFullName()}}
        </div>
        <div class="dr__other d-flex gap-5">
            <div class="dr__other__title">{{$user->title}}</div>
{{--            <div class="dr__other__no">شماره نظام پزشکی 112</div>--}}
{{--            <div class="dr__other__exp">12 سال سابقه</div>--}}
        </div>
    </div>
    <div class="dr__date ms-auto">
        از تاریخ {{jdate($user->created_at)->format('d F Y')}}
    </div>
</header>


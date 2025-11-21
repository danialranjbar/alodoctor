<div class="w-100 text-white bg-primary-daniel--darken position-relative" style="
@if(!empty($background))
background-color:{{$background}} !important;
@else
background-color:#0098a7 !important;
@endif

height: 284px;">
    <div class="absolute-center text-center">
        <h3 class="text-white">سوال مورد نظر شما در لیست نبود؟</h3>
        <a href="{{route('question.create')}}" class="danielbtn tempted">سوال کنید</a>
    </div>
</div>

<div class="u-clearfix u-sheet {{--u-sheet-1--}} doctor-list" style="width: 70vw!important;">
    <div class="owl-carousel doctor-grids" style="direction: ltr;text-align: right">
        @foreach($doctors as $doctor)
            <div class="doctor-grid">
                <a href="{{route('doctor.show',['doctor_id' => $doctor->id])}}">
                <div class="image-container">

                        <img src="{{$doctor->image()->first()->getUrl()}}" alt="{{$doctor->getFullName()}}">

                </div>
                <div class="content">
                    <div class="doctor-name">
                       {{$doctor->getFullName()}}
                    </div>
                    <div class="doctor-title">
                        {{$doctor->title}}
                    </div>
                </div>
                </a>
            </div>
        @endforeach

    </div>
</div>

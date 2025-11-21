<div class="u-clearfix u-sheet u-sheet-1 doctor-list">
    <div class="doctors-list-all row pt-5">
        @foreach($doctors as $doctor)
            <div class="doctor-list-item col-xl-3 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <a href="{{route('doctor.show',['doctor_id' => $doctor->id])}}">
                    <div class="doctor-list-item-container">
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
                    </div>
                </a>
            </div>
        @endforeach

    </div>
</div>

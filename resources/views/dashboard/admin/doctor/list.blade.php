@extends('dashboard.dashboard')

@section('leftPanel')
    <div class="col-3 text-center">
        <a href="{{route('dashboard.admin.doctor.create')}}" class="danielbtn  d-none d-sm-block">دکتر جدید</a>
    </div>
    <table class="table">
        <thead>
        <tr>
            <td>شماره</td>
            <td>نام و نام خانوادگی</td>
            <td>موبایل</td>
            <td>عنوان</td>
            <td>تصویر</td>
            <td>وضعیت</td>
            <td>عملیات</td>
        </tr>
        </thead>
        <tbody>
        @foreach($doctors as $doctor)
            <tr>
                <td>{{$doctor->id}}</td>
                <td>{{$doctor->getFullName()}}</td>
                <td>{{$doctor->mobile}}</td>
                <td>{{$doctor->title}}</td>
                <td><img width="50" src="{{$doctor->image()->first()->getUrl()}}"></td>
                <td>
                    @if($doctor->status_id === \App\Models\User::Status_ACTIVE)
                        فعال
                    @elseif($doctor->status_id === \App\Models\User::Status_INACTIVE)
                        غیرفعال
                    @endif
                </td>
                <td>
                    @if($doctor->status_id === \App\Models\User::Status_INACTIVE)
                        <a href="{{route('dashboard.admin.doctor.active', ['doctor_id' => $doctor->id])}}">فعالسازی</a>
                    @elseif($doctor->status_id === \App\Models\User::Status_ACTIVE)
                        <a href="{{route('dashboard.admin.doctor.inactive', ['doctor_id' => $doctor->id])}}">غیرفعالسازی</a>
                    @endif
                    <a href="{{route('dashboard.admin.doctor.edit', ['doctor' => $doctor->id])}}">ویرایش</a>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

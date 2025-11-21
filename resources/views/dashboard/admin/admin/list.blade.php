@extends('dashboard.dashboard')

@section('leftPanel')
    <div class="col-3 text-center">
        <a href="{{route('dashboard.admin.admin.create')}}" class="danielbtn  d-none d-sm-block">مدیر جدید</a>
    </div>
    <table class="table">
        <thead>
        <tr>
            <td>شماره</td>
            <td>نام و نام خانوادگی</td>
            <td>موبایل</td>
            <td>وضعیت</td>
            <td>عملیات</td>
        </tr>
        </thead>
        <tbody>
        @foreach($admins as $admin)
            <tr>
                <td>{{$admin->id}}</td>
                <td>{{$admin->getFullName()}}</td>
                <td>{{$admin->mobile}}</td>
                <td>
                    @if($admin->status_id === \App\Models\User::Status_ACTIVE)
                        فعال
                    @elseif($admin->status_id === \App\Models\User::Status_INACTIVE)
                        غیرفعال
                    @endif
                </td>
                <td>
                    @if($admin->status_id === \App\Models\User::Status_INACTIVE)
                        <a href="{{route('dashboard.admin.admin.active', ['admin_id' => $admin->id])}}">فعالسازی</a>
                    @elseif($admin->status_id === \App\Models\User::Status_ACTIVE)
                        <a href="{{route('dashboard.admin.admin.inactive', ['admin_id' => $admin->id])}}">غیرفعالسازی</a>
                    @endif
                    <a href="{{route('dashboard.admin.admin.edit', ['admin' => $admin->id])}}">ویرایش</a>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

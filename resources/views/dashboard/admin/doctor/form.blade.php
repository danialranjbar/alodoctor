@extends('dashboard.dashboard')

@section('leftPanel')
    <div class="profile-form h-100">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form class="h-100 d-flex flex-column justify-content-between align-items-center" enctype="multipart/form-data"
              method="post"
              @if(isset($user))
                  action="{{route('dashboard.admin.doctor.update',['doctor'=> $user->id])}}"
              @else
                  action="{{route('dashboard.admin.doctor.store')}}"
            @endif
        >
            @if(isset($user))
                @method('put')
            @endif
            <div class="form-group">
                <div class="row">
                    <div class="col-6 mb-3">
                        <label for="full_name" class="form-label">نام و نام خانوادگی</label>
                        <input type="text" name="full_name" value="{{old('full_name',$user->full_name ?? '')}}"
                               class="form-control" id="full_name" aria-describedby="emailHelp"
                               placeholder="نام و نام خانوادگی">
                    </div>
                    <div class="col-6 mb-3">
                        <label for="mobile" class="form-label">شماره موبایل</label>
                        <input type="text" name="mobile" value="{{old('mobile',$user->mobile ?? '')}}"
                               class="form-control" id="mobile" aria-describedby="emailHelp" placeholder="موبایل">
                    </div>
                    <div class="col-6 mb-3">
                        <label for="title" class="form-label">عنوان</label>
                        <input type="text" name="title" value="{{old('title',$user->title ?? '')}}" class="form-control"
                               id="title" aria-describedby="emailHelp" placeholder="عنوان">
                    </div>
                    <div class="col-6 mb-3">
                        <label for="image" class="form-label">تصویر</label>
                        <input type="file" name="image" class="form-control" id="image" aria-describedby="emailHelp"
                               placeholder="تصویر">
                    </div>
                    @csrf
                    <div class="col-3">
                        <input type="submit" value="ذخیره تغییرات"
                               class="btn btn-primary bgd-primary--darken border-0 d-block" style="margin-right: auto;">

                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection

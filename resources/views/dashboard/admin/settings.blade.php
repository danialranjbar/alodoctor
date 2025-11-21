@extends('dashboard.dashboard')

@section('leftPanel')
    <div class="profile-form h-100">
        <form class="h-100 d-flex flex-column justify-content-between align-items-center" enctype="multipart/form-data"
              method="post"
              action="{{route('dashboard.admin.settings.store')}}"
        >
            <div class="form-group">
                <div class="row">
                    @foreach($data as $key => $value)
                        <div class="col-12 mb-3">
                            <textarea name="data[{{$key}}]"
                                      class="form-control">{{$value}}</textarea>
                        </div>
                    @endforeach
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

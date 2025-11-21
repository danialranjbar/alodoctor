@extends('dashboard.dashboard')

@section('leftPanel')
    <link href="{{asset('js/jquery-ui/jquery-ui.min.css')}}" rel="stylesheet">
    <script src="{{asset('js/jquery-ui/jquery-ui.min.js')}}"></script>

    <link href="{{asset('js/summernote/summernote.min.css')}}" rel="stylesheet">
    <script src="{{asset('/js/summernote/summernote.min.js')}}"></script>
    <style>
        .note-editor.note-frame.panel.panel-default{
            width: 100%;
            background: #fff;
        }
    </style>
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
              method="POST"
              @if(isset($post))
                  action="{{route('dashboard.admin.blog.post.update',['post'=> $post->id])}}"
              @else
                  action="{{route('dashboard.admin.blog.post.store')}}"
            @endif
        >
            @if(isset($post))
                @method('put')
            @endif
            <div class="form-group">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="title" class="form-label">عنوان</label>
                        <input type="text" name="title" value="{{old('title',$post->title ?? '')}}" class="form-control"
                               id="title" placeholder="عنوان">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="short_description" class="form-label">توضیح کوتاه</label>
                        <input type="text" name="short_description"
                               value="{{old('short_description',$post->short_description ?? '')}}" class="form-control"
                               id="short_description" placeholder="توضیح کوتاه">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description_1" class="form-label">توضیح بالا</label>
                        <textarea class="form-control" id="description_1" placeholder="توضیح"
                                  name="description_1">{{old('description_1',$description_1 ?? '')}}</textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description_2" class="form-label">توضیح میانی</label>
                        <textarea class="form-control" id="description_2" placeholder="توضیح"
                                  name="description_2">{{old('description_2',$description_2 ?? '')}}</textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description_3" class="form-label">توضیح پایین</label>
                        <textarea class="form-control" id="description_3" placeholder="توضیح"
                                  name="description_3">{{old('description_3',$description_3 ?? '')}}</textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label for="category_id" class="form-label">دسته بندی</label>
                        <select id="category_id" name="category_id">
                            @foreach($categories as $category)
                                <option class="form-control"
                                        @if(old('category_id',$post->category_id ?? 0) === $category->id) selected
                                        @endif value="{{$category->id}}">{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mb-3">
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

    <script>
        $(document).ready(function () {
            $('#description_1').summernote();
            $('#description_2').summernote();
            $('#description_3').summernote();
        });
    </script>
@endsection


<div class="patient-bio p-3">
    <x-question.header-text/>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3">
        <div class="bio-box d-flex justify-content-between align-items-center gap-2 bg-white py-1 px-2">
            <div class="bio-box-info-piece d-flex gap-2 justify-content-start align-items-center">
                <h3 class="bio-box-piece__key fw-bolder m-0">سن</h3>
                <input name="age" class="bio-box-piece__value" type="text" placeholder="70" value="{{old('age')}}">
            </div>
            <div class="bio-box-info-unit">
                <h3 class="text-muted m-0">سال</h3>
            </div>
        </div>
        <div class="bio-box d-flex justify-content-between align-items-center gap-2 bg-white py-1 px-2">
            <div class="bio-box-info-piece d-flex gap-2 justify-content-start align-items-center">
                <h3 class="bio-box-piece__key fw-bolder m-0">قد</h3>
                <input name="height" class="bio-box-piece__value" type="text" placeholder="170" value="{{old('height')}}">
            </div>
            <div class="bio-box-info-unit">
                <h3 class="text-muted m-0">سانتیمتر</h3>
            </div>
        </div>
        <div class="bio-box d-flex justify-content-between align-items-center gap-2 bg-white py-1 px-2">
            <div class="bio-box-info-piece d-flex gap-2 justify-content-start align-items-center">
                <h3 class="bio-box-piece__key fw-bolder m-0">وزن</h3>
                <input name="weight" class="bio-box-piece__value" type="text" placeholder="70" value="{{old('weight')}}">
            </div>
            <div class="bio-box-info-unit">
                <h3 class="text-muted m-0">کیلوگرم</h3>
            </div>
        </div>
        <div class="bio-box gender d-flex justify-content-between align-items-center gap-2 bg-white py-1 px-2">
            <div class="bio-box-info-piece d-flex gap-2 justify-content-between align-items-center">
                <h3 class="bio-box-piece__key fw-bolder m-0">جنسیت</h3>
                <select name="gender" class="bio-box-piece__value p-0 curp w-100 bg-transparent">
                    <option @if(old('gender') === \App\Models\User::GENDER_FEMALE) selected @endif value="{{\App\Models\User::GENDER_FEMALE}}">خانم</option>
                    <option @if(old('gender') === \App\Models\User::GENDER_MALE) selected @endif value="{{\App\Models\User::GENDER_MALE}}">آقا</option>
                </select>
            </div>
        </div>
        <style>
            .bio-box {
                min-width: 210px;
                width: 100%;
            }

            .bio-box-info-piece{
                width: 100%;
                font-size: 12px;
                border: none;
            }
            .bio-box-piece__key{
                font-size: inherit;
                color: var(--primary);
            }
            .bio-box-piece__value{
                border: none;
                color: #359da5;
            }
            .bio-box-info-unit{
                font-size: inherit;
                color: #bebdbd;
            }
            .bio-box-info-unit h3{
                font-size: 12px!important;
            }
        </style>
    </div>
</div>

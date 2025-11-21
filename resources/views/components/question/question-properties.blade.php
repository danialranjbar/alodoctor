<section class="question-properties p-3">
    <h3 class="question-properties__heading fs-6">توجه کنید که در الو دکتر، جهت حفظ حریم خصوصی، سوال شما بدون درج نام کاربری شما ارسال می‌شود.</h3>
    <div class="d-flex flex-column">
        <div class="question-properties__property d-flex flex-row-reverse justify-content-end gap-2 align-items-center">
            <label class="curp" for="private"> سوال به صورت خصوصی منتشر شود.
                <span class="question-properties__property__stress">فقط خودم و پزشک قادر به دیدن سؤال باشیم.</span>
            </label>
            <input @if(old('question_type_id', \App\Models\Question::QUESTION_TYPE_PRIVATE) === \App\Models\Question::QUESTION_TYPE_PRIVATE) checked @endif class="curp" id="private" name="question_type_id" type="radio" value="{{\App\Models\Question::QUESTION_TYPE_PRIVATE}}">
        </div>
        <div class="question-properties__property d-flex flex-row-reverse justify-content-end gap-2 align-items-center">
            <label class="curp" for="public"> سوال به صورت عمومی منتشر شود.
                <span class="question-properties__property__stress">سوال من به همه کاربران نمایش داده شود.</span>
            </label>
            <input @if(old('question_type_id') === \App\Models\Question::QUESTION_TYPE_PUBLIC) checked @endif  class="curp" id="public" name="question_type_id" type="radio" value="{{\App\Models\Question::QUESTION_TYPE_PUBLIC}}">
        </div>
    </div>
    @if($errors->has('question_type_id'))
        <x-question.question-error :message="$errors->first('question_type_id')"/>
    @endif
    @if($errors->any())
        @foreach($errors->getMessages() as $this_error)
            <p style="color: red;">{{$this_error[0]}}</p>
        @endforeach
    @endif
    <div class="d-flex justify-content-start align-items-center gap-3 my-3">
        <input class="danielbtn rectangular-small" type="submit" value="ثبت و ارسال">
        <button class="danielbtn rectangular-small tempted border-color-primary">انصراف</button>
    </div>
</section>
<style>
    .question-properties__heading{
        color: var(--primary);
    }

    .question-properties__property__stress{
        color: #4cb4bf;
    }
</style>

<section class="question-detail d-flex flex-column gap-3 w-100">
    <div class="position-relative w-100 d-flex flex-column">
        <select name="category_id" class="question-detail__category curp">
            @foreach($categories as $category)
                <option @if(old('category_id') == $category->id) selected @endif value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select>
        @if($errors->has('category_id'))
            <x-question.question-error :message="$errors->first('category_id')"/>
        @endif
    </div>
    <textarea name="question" class="question-detail__text" rows="9" placeholder="متن سوال شما">{{old('question')}}</textarea>
    @if($errors->has('question'))
        <x-question.question-error :message="$errors->first('question')"/>
    @endif
</section>
<style>
    .question-detail__category{
        background: #fff;
        border: 1px solid red;
        padding: 1rem 2rem;
    }
    .question-detail__text{
        padding: 1rem 2rem;
        border: none;
        resize: none;
    }
    .question-detail__text::placeholder{
        color: #b1b1b1;
    }
</style>

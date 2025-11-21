<section class="u-align-center u-clearfix u-image u-shading u-section-1" src="" data-image-width="1919" data-image-height="780" id="sec-4063">
    <div class="danielfullwidth u-clearfix u-sheet u-sheet-1 p-1">
        <h1 class="u-text u-text-default u-title u-text-1">{{\App\Models\Setting::get('title')}}</h1>
        <p class="u-large-text u-text u-text-variant u-text-2">{{\App\Models\Setting::get('sub_title')}}</p>
        <div class="danielsearchbox-container u-form u-form-1">
            <div class="u-clearfix danielsearchbox u-form-horizontal u-form-spacing-10 u-inner-form"  name="form" style="padding: 10px;">
                <div class="u-form-group u-form-name search">
                    <input id="search_query" type="text" placeholder="درباره چه چیزی سوال داری؟" onclick="" name="search" class="u-border-1 u-border-grey-30 u-input u-input-rectangle u-white" required="">
                    <button onclick="search(); return false" type="submit"><img style="width: 100%;height: 100%;" src="images/search-icon.png"> </button>
                </div>
            </div>
        </div>
        <p class="u-text u-text-3">{{\App\Models\Setting::get('text_1')}}</p>
        <a href="{{route('question.create')}}" class="u-border-none u-btn u-button-style u-text-custom-color-3 u-white u-btn-2">سوال کنید</a>
    </div>
</section>

<script>
    function search(){
        let url = '{{route('search')}}/?q='+ $('#search_query').val();
        window.location.assign(url)
    }
</script>

<section class="u-clearfix u-section-3" id="sec-c055">
    <div class="u-clearfix u-sheet-1">
        <p class="headerewwq u-align-center u-text u-text-1"> {{\App\Models\Setting::get('text_7')}}</p>

        <div class="u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
            <div class="u-layout">
                <div class="u-layout-col">
                    <div class="u-size-30">
                        <div class="categories-all-grids">
                            @foreach($categories as $category)
                                <div class="category {{$category['class']}} category-id-{{$category['id']}} ">
                                    <a href="{{route('category.show', $category['id'])}}" class="w-100">
                                        <div class="image-container u-valign-top">
                                            <img class="w-100 position-relative" src="{{$category['picture']}}" alt="" data-image-width="612" data-image-height="408" style="left: 55px">
                                            <div class="title-container ">{{$category['name']}}</div>
                                            <div class="count-container ">{{$category['question_count']}} پرسش</div>
                                            <div class="over-on-category-grid">
                                                <div class="over-title-container  d-none d-md-block">{{$category['name']}}</div>
                                                <div class="over-count-container d-none d-md-block ">{{$category['question_count']}} پرسش</div>
                                            </div>
                                            {{--                                        <div class="over-right-on-category-grid"></div>--}}
                                        </div>
                                    </a>

                                </div>
                            @endforeach
                            {{--<div class="category category-color1 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
--}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>
                            <div class="category category-color2 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
--}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>
                            <div class="category category-color3 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
--}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>
                            <div class="category category-color4 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
--}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>

                            <div class="category category-color3 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
                                        --}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>

                            <div class="category category-color1 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
                                        --}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>
                            <div class="category category-color4 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
                                        --}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>
                            <div class="category category-color2 u-container-style u-layout-cell u-size-15 u-layout-cell-1">
                                <a href="#">
                                    <div class="image-container u-valign-top">
                                        <img class="u-image u-image-default u-image-1" src="images/f3b1a889ffd1c957f3f8faba3b6c506a.png" alt="" data-image-width="612" data-image-height="408">
                                        <div class="title-container">پوست خشک</div>
                                        <div class="count-container">123 پرسش</div>
                                        <div class="over-on-category-grid">
                                            <div class="over-title-container">پوست خشک</div>
                                            <div class="over-count-container">123 پرسش</div>
                                        </div>
--}}{{--                                        <div class="over-right-on-category-grid"></div>--}}{{--
                                    </div>
                                </a>

                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

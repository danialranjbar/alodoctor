<div class="question_main px-4">
    <x-dashboard.subcomponents.questions-upper-strip/>
    <section class="bg-white">
        <header class="d-flex justify-content-between p-4">
        <span class="chip chip--approved">
            چین و چروک
        </span>
            <span class="question-main__meta d-flex justify-content-around align-items-center gap-2">
            <span class="border border-top-0 border-right-0 border-bottom-0 pe-2" style="border-right: 0px!important;">
                <img src="{{asset('/images/icons/eye.png')}}" alt="بازدید">
                <span class="text-muted">بازدید</span>
                <span class="text-muted">743</span>
            </span>
            <time class="text-muted">
                22 آذر 1409
            </time>
        </span>
        </header>
        <div class="wrapper p-4">
            <article class="content container d-flex justify-content-between align-items-start">
                <div class="question">
                    <span class="text-primary--darken">سوال</span>
                    <p class="d-inline">
                        برای جلوگیری از چین و چروک پوستم چیکار کنم؟ پیشونیم چروک افتاده و بیست سال لورم ایپسوم متن
                        ساختگی با
                        تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه و
                        مجله در
                        ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز
                    </p>
                </div>
                <a href="#" class="text-primary-daniel max-content">مشاهده جزئیات</a>
            </article>
            <div class="additional-info d-flex justify-content-between align-items-center gap-2 mt-4">
                <div class="flat-card additional-info__disease-history p-2">
                    <h3 class="fs-6 text-muted key">سوابق بیماری</h3>
                    <p class="m-0 text-muted value">ندارم</p>
                </div>
                <div class="flat-card additional-info__medicine p-2">
                    <h3 class="fs-6 text-muted key">دارو های درحال مصرف</h3>
                    <p class="m-0 text-muted value">هیچ دارویی مصرف نمیکنم</p>
                </div>
                <div
                    class="flat-card additional-info__profile p-2 d-flex justify-content-around gap-3 align-items-center">
                    <div
                        class=" p-2 d-flex justify-content-start gap-3 align-items-center">
                        <div class="additional-info__profile__batch">
                            <span class="span text-primary-daniel key">جنسیت</span>
                            <span class="text-muted value">خانم</span>
                        </div>
                        <div class="additional-info__profile__batch">
                            <span class="span text-primary-daniel key">سن</span>
                            <span class="text-muted value">29</span>
                        </div>
                        <div class="additional-info__profile__batch">
                            <span class="span text-primary-daniel key">قد</span>
                            <span class="text-muted value">168</span>
                        </div>
                        <div class="additional-info__profile__batch">
                            <span class="span text-primary-daniel key">وزن</span>
                            <span class="text-muted value">76</span>
                        </div>
                    </div>
                    <div class="additional-info__attachment">
                        <img src="{{asset('images/icons/attach.png')}}" alt="ضمیمه">
                        <span class="text-primary-daniel">مشاهده عکس ضمیمه</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="wrapper w-100">
            <x-dashboard.subcomponents.questions-answer-placeholder/>
        </div>
    </section>

</div>

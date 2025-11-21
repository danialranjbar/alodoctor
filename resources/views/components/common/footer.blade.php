@if($footer)
<footer class="u-align-center u-clearfix u-footer u-footer" style="background: #ECEBEB" id="sec-ec31">
    <div class="container u-align-right u-clearfix u-sheet u-sheet-1">
        <div class="row footer-cols">
            <div class="col-lg-4 col-sm-12 footer-col">
                <div class="footer-head right-wing">
                    <div class="logo-container">
                        <img src="/images/image26.png">
                    </div>
                </div>
                <div class="footer-body">
                    {{\App\Models\Setting::get('text_13')}}                </div>
            </div>
            <div class="col-lg-4 col-sm-12 footer-col">
                <div class="footer-head left-wing">
                    <div>
                        <span class="accesibility__header">دسترسی</span>
                    </div>
                </div>
                <div class="footer-body">
                    <div class="row">
                        <div class="col-6">
                            <a class="footer-link-item" href="{{route('doctor.list')}}">لیست پزشکان</a>
                            <a class="footer-link-item" href="{{route('question.list.all')}}">پرسش و پاسخ</a>
                        </div>
                        <div class="col-6">
                            <a class="footer-link-item" href="{{route('blog.index')}}">بلاگ</a>
                            <a class="footer-link-item" href="#">پشتیبانی</a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-sm-12 footer-col">
                <div class="footer-head">
                    <div>
                        <span>ما را دنبال کنید</span>
                    </div>
                </div>
                <div class="footer-body">
                    <ul class="ps-0 d-flex justify-content-center align-items-center gap-3">
                        <li><a href="#"><img src="/images/icons/Instagram.png" alt="اینستاگرام"></a></li>
                        <li><a href="#"><img src="/images/icons/Aparat.png" alt="آپارات"></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-sm-12 footer-col">
                <div class="footer-body" style="padding-top: 3px;">
                    <ul class="ps-0 d-flex justify-content-center align-items-center gap-3">
                        <li><a href="#"><img src="/images/samandehi.png" alt="اینستاگرام"></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
<section class="u-backlink u-clearfix u-grey-80">
My-Pharma.ir @ 2023
</section>
@endif
</body>
</html>

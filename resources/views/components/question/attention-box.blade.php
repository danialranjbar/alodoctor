<div class="attention-box__wrapper container">
    <section class="attention-box container border-color-primary bg-white overflow-hidden" style="border: 2px solid var(--primary);">
        <header class="d-flex d-lg-none justify-content-between align-items-center curp">
            <div class="attention-box__title">
                <h3 class="fs-6">قبل از درج سوال بخوانید</h3>
            </div>
            <div class="attention-box__icon ">
                <i class="fas fa-chevron-down  bg-primary-daniel--darken rounded-circle p-1 text-white"></i>
            </div>
        </header>
        <section class="attention-box__body max-height-all max-height-zero-md transition-3ms">
            <h3 class="text-dark fs-5 m-0">توجه</h3>
            <p class="text-secondary-daniel">راهنمایی های لازم برای اینکه سوال کاربر راحت منتشر بشه، شامل چه مواردی باشه
                پزشک پاسخ نمیده، شامل چه مواردی باشه تایید نمیشه و غیره...
                سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه و مجله در ستون و
                سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیازلورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از
                صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم
                است و برای شرایط فعلی تکنولوژی مورد نیاز</p>
        </section>
    </section>
    <script>
        $('.attention-box .curp').on('click',function(){
            $(this).parent().find('.attention-box__body').toggleClass('max-height-zero-md');
            $(this).find('.attention-box__icon i').toggleClass('fa-chevron-down fa-chevron-up')
        })
    </script>

</div>

<form id="createQuestion" method="post" action="{{route('question.create.store')}}" class="container">
    <div class="d-flex flex-column flex-xl-row justify-content-center align-items-start gap-3 ">
        <div class="d-flex flex-column w-100 p-3">
            <header>
                <h3 class="fs-5 fw-bold">پرسش شما</h3>
                <p>با توجه به نکات بالا، متن کامل سوال خود را بنویسید.</p>
            </header>
            <x-question.question-detail/>
        </div>
        <div class="d-flex flex-column w-100 p-3">
            <header>
                <h3 class="fs-5 fw-bold">آپلود عکس</h3>
                <p>شما میتوانید عکس پوست خود را جهت مشاوره بهتر ارسال کنید.</p>
            </header>
            <x-question.question-photo-upload/>
        </div>
    </div>
    <x-question.question-patient-bio/>
    <x-question.question-illness-history/>
    <x-question.question-properties/>
    @csrf
</form>
<script>
    // $('#createQuestion').on('submit', function (e){
    //     e.preventDefault();
    //     $('.photo-upload-error').removeClass('d-none');
    // })
</script>

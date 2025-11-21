<section class="px-4">
    <form class="form-group" action="{{route('dashboard.ticket.store')}}" method="POST">
        <h3 class="fs-6">جهت ارسال تیکت به پشتیبانی مای فارما، متن کامل درخواست خود را در باکس زیر بنویسید، کارشناسان ما تا کمتر از
            24 ساعت آینده به شما پاسخ خواهند داد.</h3>
        <textarea style="width: 100%; height: 500px;" name="response" placeholder="متن کامل"></textarea>
        @csrf
        <button type="submit" class="btn bg-primary-daniel text-white d-block my-3" style="margin-right: auto; -webkit-border-radius: 0px;-moz-border-radius: 0px;border-radius: 0px;">ارسال تیکت</button>
    </form>
</section>

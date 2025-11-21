<div class="photo-upload-error d-flex justify-content-between align-items-start gap-2 p-2 my-2">
    <img src="{{asset('images/icons/warning-white-2.png')}}" alt="هشدار">
    <p class="m-0">{{$message}}</p>
    <img class="dismissError curp" src="{{asset('images/icons/error.png')}}" alt="ارور">
</div>
<style>
    .photo-upload-error{
        background: #b90505;
        color: #fff;
        max-width: 320px;
    }
</style>
<script>
    $('.dismissError').on('click',function (){
        $(this).parent().addClass('d-none');
    })
</script>

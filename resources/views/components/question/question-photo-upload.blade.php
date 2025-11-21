<section action class="question-photo-upload p-4 ">
    <div class="image_input_wrapper m-auto">
        <input id="photoUploadInput" type="file" class="d-none" accept=".jpg, .jpeg, .png" multiple>
        <img class="place_holder_image w-100 d-block m-auto" src="{{asset('/images/photoplaceholder.png')}}"
             alt="photo placeholder" onclick="$('#photoUploadInput').click()">
        <x-question.question-uploaded-image/>
        <x-question.question-uploaded-image/>
    </div>
    <div class="question-photo-upload__action d-flex justify-content-start gap-2 align-items-center mt-3">
        <button type="button" class="question-photo-upload__action__button danielbtn "
                onclick="$('#photoUploadInput').click()">آپلود عکس
        </button>
        <div id="sizeError" class="error_messages invisible">
            <div class="question-photo-upload__action__error d-flex justify-content-start align-items-center gap-2">
                <img src="{{asset('images/icons/warning-2.png')}}" alt="warning">
                <p class="m-0">حجم فایل ارسالی بیش از 2 مگابایت است</p>
            </div>
        </div>
        <div id="countError" class="error_messages invisible">
            <div class="question-photo-upload__action__error d-flex justify-content-start align-items-center gap-2">
                <img src="{{asset('images/icons/warning-2.png')}}" alt="warning">
                <p class="m-0">ارسال بیش از 2 عکس مجاز نیست.</p>
            </div>
        </div>
    </div>
</section>
<script>
    console.log('start 1--', $('input[name="files[]').val())
    $('input[name="files[]').val('')
    console.log('start 1--', $('input[name="files[]').val())

    $('.uploaded_image__delete_icon').on('click',function (){
        $('.error_messages').each(function(){
            if(!$(this).hasClass('invisible')){
                $(this).addClass('invisible')
            }
        })
        $(this).parents('.uploaded_image').removeClass('filled');
        $(this).parents('.uploaded_image').addClass('d-none')
        $(this).parents('.uploaded_image').find('.uploaded_image__name').html('حذف شده')
        $(this).parents('.uploaded_image').find('.uploaded_image__image').attr('src', '')
        $(this).parents('.uploaded_image').find('.uploaded_image__progressbar').css('max-width', `0%`)
        $(this).parents('.uploaded_image').find('.uploaded_image__progressbar h6').html(`0%`)
        $(this).parents('.uploaded_image').find('input[name="files[]"]').val('');
        $(this).parents('.uploaded_image').find('input[name="files[]"]').attr('id','');
        $(this).parents('.uploaded_image').find('.uploaded_image__status').html('حذف شده');

        if($(this).parents('.image_input_wrapper').find('.uploaded_image.filled').length == 0){
            $('.place_holder_image').removeClass('d-none');
        }
    })

    $('#photoUploadInput').on('change', function (evt) {

        var tgt = evt.target, files = tgt.files;

        if (files.length > 2) {
            $('#countError').removeClass('invisible');
        } /*بیش از 2 فایل ارور رو از مخفی در بیاره*/
        else if (files[0].size > 2000000) {
            $('#sizeError').removeClass('invisible');
        } /*بیش از 2 مگ ارور رو از مخفی در بیاره*/
        else {
            let filesInputValue_array = []
            $('input[name="files[]"]').each(function (){
                if($(this).val()){
                    filesInputValue_array.push($(this).val())
                }
            })
            if(filesInputValue_array.length >= 2){
                $('#countError').removeClass('invisible');
                throw new Error('آپلود بیش از 2 فایل مجاز نیست')
            }
            for (let i = 0; i < files.length; i++) {

                var formData = new FormData();
                formData.append('file', files[i]);
                formData.append('_token', '{{ csrf_token() }}');

                upload('{{route('question.image.store')}}', formData)
            }
        }
    });

    function upload(url, data) {
        var request = new XMLHttpRequest();
        request.responseType = 'json';


        request.upload.addEventListener('progress', function (e) {
            var loaded = e.loaded;
            var total = e.total;
            var percentage = loaded / total * 100;

            $('.place_holder_image').addClass('d-none');

            $('.uploaded_image').each(function (section) {
               if(!$(this).hasClass('filled')){
                   $(this).removeClass('d-none')
                   $(this).find('.uploaded_image__name').html((data.get('file').name).substring(15,-1))
                   $(this).find('.uploaded_image__image').attr('src', URL.createObjectURL(data.get('file')))
                   $(this).find('.uploaded_image__progressbar').css('max-width', `${Math.floor(percentage)}%`)
                   $(this).find('.uploaded_image__progressbar h6').html(`${Math.floor(percentage)}%`)
                   $(this).addClass('filled')
                   return false;
               }
            })

        })

        request.addEventListener('load', function (e) {
            if (request.status == 200) {
                $('.uploaded_image.filled').each(function (item){
                    // console.log('loaded check input value',$(this).find('input[name="files[]"]').val(),!$(this).find('input[name="files[]"]').val())
                    if(! $(this).find('input[name="files[]"]').val()) {
                        $(this).find('input[name="files[]"]').val(request.response.id);
                        $(this).find('input[name="files[]"]').attr('id', request.response.id);
                        $(this).find('.uploaded_image__status').html('با موفقیت آپلود شد');
                        return false
                    }
                })
            } else {
                alert('error uploading file')
            }
        })

        request.addEventListener('error', function (e) {
            console.log('something happend!')
        })

        request.open('post', url);
        request.send(data);
    }
</script>
<style>
    .question-photo-upload {
        border: 3px dashed var(--primary);
    }

    .question-photo-upload__action__error {
        color: #fd2323;
        height: max-content;
        width: max-content;
    }
</style>

<section class="illness-history p-3">
    <x-question.header-text/>
    <div class="d-flex flex-column flex-md-row gap-3">
        <textarea name="sickness_history" class="w-100" rows="5" placeholder="شرح بیماری های گذشته">{{old('sickness_history')}}</textarea>
        <textarea name="drugs_got" class="w-100" rows="5" placeholder="شرح دارو های در حال مصرف">{{old('drugs_got')}}</textarea>
    </div>
</section>
<style>
    .illness-history textarea{
        resize: none;
        border: 1px solid #e9e9e9;
    }
    .illness-history textarea::placeholder{
       color: #c0c0c0;
    }
</style>

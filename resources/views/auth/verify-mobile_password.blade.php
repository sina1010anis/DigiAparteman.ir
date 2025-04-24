@extends('auth.page')

@section('index')

<a style="position: absolute;top:10px;right: 10px" href="{{route('index.index')}}">
    <img src="/lct.png" alt="Logo Digital Apartman" style="width: 80px">
</a>

<div style="max-height: 100%;max-width: 97%;width: 950px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="page-install-1 bg-sa-1 rounded-2 p-3 row">

    <div class="col-12 col-md-6">
        <div class="d-flex justify-content-end align-items-center z-10">
            <img src="/index/verify.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h5 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-end">تایید شماره موبایل</h5>
            <h6 dir="rtl" class="my-font-IYM co-sa-1 my-3 text-end my-f-10">لطفا کد چهار رقمی ارسال شده به شماره موبایل {{$mobile}} را تایپ کنید.</h6>
        </div>
        <hr>

        <form action="{{route('forget.password.mobile.token', ['mobile' => $mobile])}}" method="POST">
            @csrf
            <div class="mb-3 ms-1">

                <div class="d-flex justify-content-around align-items-center">

                    <input type="text" style="background-color: rgba(0,0,0,0);width: 60px!important;height: 60px!important" name="code[]" class=" mx-2 input-sa my-f-20-i px-1 py-2 text-center" placeholder="*" id="name_register">
                    <input type="text" style="background-color: rgba(0,0,0,0);width: 60px!important;height: 60px!important" name="code[]" class=" mx-2 input-sa my-f-20-i px-1 py-2 text-center" placeholder="*" id="name_register">
                    <input type="text" style="background-color: rgba(0,0,0,0);width: 60px!important;height: 60px!important" name="code[]" class=" mx-2 input-sa my-f-20-i px-1 py-2 text-center" placeholder="*" id="name_register">
                    <input type="text" style="background-color: rgba(0,0,0,0);width: 60px!important;height: 60px!important" name="code[]" class=" mx-2 input-sa my-f-20-i px-1 py-2 text-center" placeholder="*" id="name_register">

                </div>
                @error('code')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div>
                <button type="submit" class="btn-sa-vl mx-2">تایید <i class="bi bi-check2 my-f-15 ms-1 position-relative" style="top: 2px"></i> </button>
            </div>
        </form>

    </div>

    <div class="col-12 col-md-6 d-none d-md-flex justify-content-center align-items-center">
        <div class="w-100 bg-sa-1 rounded-4 shadow overflow-hidden p-3 box-back-verify flex-column d-flex justify-content-center align-items-center" style="height: 120%">
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('input[name="code[]"]');

        // انتخاب خودکار اولین input
        inputs[0].focus();

        inputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // فقط اعداد مجاز هستند
                if (isNaN(e.data)) {
                    input.value = '';
                    return;
                }

                // اگر کاربر بیش از یک عدد وارد کرد، فقط اولین عدد را نگه دار
                if (input.value.length > 1) {
                    input.value = input.value.slice(0, 1);
                }

                // اگر عدد وارد شد و input بعدی وجود دارد، به آن منتقل شو
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function(e) {
                // اگر کاربر backspace زد و input خالی است، به input قبلی برگرد
                if (e.key === 'Backspace' && input.value.length === 0 && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
    </script>
<x-show-msg></x-show-msg>
@endsection

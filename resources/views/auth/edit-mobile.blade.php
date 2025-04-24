@extends('auth.page')

@section('index')

<a style="position: absolute;top:10px;right: 10px" href="{{route('index.index')}}">
    <img src="/lct.png" alt="Logo Digital Apartman" style="width: 80px">
</a>

<div style="max-height: 100%;max-width: 97%;width: 950px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="page-install-1 bg-sa-1 rounded-2 p-3 row">


    <div class="col-12 col-md-6 order-1 order-md-0">
        <div class="d-flex justify-content-end align-items-center z-10">
            <img src="/index/forget.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h5 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-end">ویرایش شماره موبایل</h5>
            <h6 dir="rtl" class="my-font-IYM co-sa-1 my-3 text-end my-f-10">لطفا شماره موبایل جدید خود را وارد کنید، شماره موبایل قدیمی {{auth()->user()->mobile}}</h6>
        </div>
        <hr>


        <form action="{{route('user.edit.mobile.post')}}" method="POST">
            @csrf
            <div class="mb-3 ms-1">
                <label for="mobile_register" class="label-sa"><i class="bi bi-key my-f-17 "></i>شماره موبایل</label>
                <input type="text" style="background-color: rgba(0,0,0,0)" name="mobile" class="input-sa my-f-13-i px-1 py-2" placeholder="*******0915" id="mobile_register">
                @error('mobile')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div>
                <button type="submit" class="btn-sa-vl mx-2">ویرایش <i class="bi bi-pen my-f-15 ms-1 position-relative" style="top: 2px"></i> </button>
            </div>
        </form>

    </div>

    <div class="col-12 col-md-6 d-none order-0 order-md-1 d-md-flex justify-content-center align-items-center">
        <div class="w-100 bg-sa-1 rounded-4 shadow overflow-hidden p-3 box-back-login flex-column d-flex justify-content-center align-items-center" style="height: 120%">

        </div>
    </div>

</div>

    <x-show-msg></x-show-msg>

@endsection

@extends('auth.page')

@section('index')

<a style="position: absolute;top:10px;right: 10px" href="{{route('index.index')}}">
    <img src="/lct.png" alt="Logo Digital Apartman" style="width: 80px">
</a>

<div style="max-height: 100%;max-width: 97%;width: 950px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="page-install-1 bg-sa-1 rounded-2 p-3 row">

    <div class="col-12 col-md-6">
        <div class="d-flex justify-content-end align-items-center z-10">
            <img src="/index/forget.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h5 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-end">فراموشی رمز عبور</h5>
            <h6 dir="rtl" class="my-font-IYM co-sa-1 my-3 text-end my-f-10">لطفا شماره موبایل خود را تایپ کنید</h6>
        </div>
        <hr>

        <form action="{{route('forget.password.mobile')}}" method="GET">
            @csrf
            <div class="mb-3 ms-1">
                <label for="name_register" class="label-sa"><i class="bi bi-phone my-f-17 "></i>شماره موبایل</label>
                <input type="text" style="background-color: rgba(0,0,0,0)" name="mobile" class="input-sa my-f-13-i px-1 py-2" placeholder="********091" id="name_register">
                @error('mobile')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div>
                <button type="submit" class="btn-sa-vl mx-2">تایید <i class="bi bi-check2 my-f-15 ms-1 position-relative" style="top: 2px"></i> </button>
            </div>
        </form>

    </div>

    <div class="col-12 col-md-6 d-none d-md-flex justify-content-center align-items-center">
        <div class="w-100 bg-sa-1 rounded-4 shadow overflow-hidden p-3 box-back-forget flex-column d-flex justify-content-center align-items-center" style="height: 120%">
            <p class="text-center d-none d-md-inline"><i style="background-color: rgba(208, 208, 208, 0.5)" class="bi bi-check-all p-2 bg-sa-3 rounded-full co-sa-1 my-f-20 mt-4"></i></p>
            <span style="background-color: rgba(208, 208, 208, 0.5)" class="co-sa-1 p-3 d-none d-md-inline rounded-1 bo-sa-3 bg-sa-3  my-font-IYM mt-2 my-f-12 text-center "  dir="rtl">{{textGet()->text}}</span>
        </div>
    </div>

</div>

<x-show-msg></x-show-msg>

@endsection

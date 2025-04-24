@extends('auth.page')

@section('index')

<a style="position: absolute;top:10px;right: 10px" href="{{route('index.index')}}">
    <img src="/lct.png" alt="Logo Digital Apartman" style="width: 80px">
</a>

<div style="max-height: 100%;max-width: 97%;width: 950px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="page-install-1 bg-sa-1 rounded-2 p-3 row">
    <div class="col-12 d-grid d-md-none">
        <span class="co-sa-1 p-3 rounded-1 bo-sa-1  my-font-IYM mt-2 my-f-12 text-center "  dir="rtl">در هر زمان و هر وقت قابلیت اضافه کردن کاربر جدید یا کاهش یا افزایش پلن وجود دارد.</span>
    </div>
    <div class="col-12 col-md-6">
        <div class="d-flex justify-content-end align-items-center z-10">
            <img src="/index/register.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h5 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-end">عضویت در دیجیتال آپارتمان</h5>
            <h6 dir="rtl" class="my-font-IYM co-sa-1 my-3 text-end my-f-10">درصورتی که اولین بار وارد می شوید و مدیر هستید ثبت نام کنید</h6>
        </div>
        <hr>

        <form action="{{route('register')}}" method="POST">
            @csrf
            <div dir="rtl" class="row d-flex justify-content-between">

                <div class="col-6 p-2">
                    <label for="name_register" class="label-sa"><i class="bi bi-person my-f-17 "></i>  نام کاربری</label>
                    <input value="{{old('name')}}" type="text" style="background-color: rgba(0,0,0,0)" name="name" class="input-sa my-f-13-i px-1 py-2" placeholder="آقای/خانم..." id="name_register">
                    @error('name')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="col-6 p-2">
                    <label for="mobile_register" class="label-sa"><i class="bi bi-phone my-f-17 "></i> شماره موبایل</label>
                    <input value="{{old('mobile')}}" type="text" style="background-color: rgba(0,0,0,0)"  name="mobile" class="input-sa my-f-13-i px-1 py-2" placeholder="********091" id="mobile_register">
                    @error('mobile')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div dir="rtl" class="row d-flex justify-content-between">
                <div class="p-2 col-6 d-inline-block">
                    <label for="password_register" class="label-sa"><i class="bi bi-key my-f-17 "></i> رمز عبور</label>
                    <input type="password" style="background-color: rgba(0,0,0,0)" name="password" class="input-sa my-f-13-i px-1 py-2" placeholder="********" id="password_register">
                    @error('password')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="p-2 col-6 d-inline-block">
                    <label for="password_confirmation_register" class="label-sa"><i class="bi bi-key my-f-17 "></i> تکرار رمز عبور</label>
                    <input type="password" style="background-color: rgba(0,0,0,0)"  name="password_confirmation" class="input-sa my-f-13-i px-1 py-2" placeholder="********" id="password_confirmation_register">
                    @error('password_confirmation')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn-sa-vl mx-2">ثبت نام <i class="bi bi-arrow-left-circle-fill my-f-15 ms-1 position-relative" style="top: 2px"></i> </button>
                <a href="{{route('login')}}" class=" btn-sa-vvl mx-2">حساب دارم، وارد شدن <i class="bi bi-arrow-clockwise my-f-15 ms-1 position-relative" style="top: 2px"></i> </a>
            </div>
        </form>

    </div>

    <div class="col-12 col-md-6 d-none d-md-flex justify-content-center align-items-center">
        <div class="w-100 bg-sa-1 rounded-4 shadow overflow-hidden p-3 box-back-register flex-column d-flex justify-content-center align-items-center" style="height: 120%">
            <p class="text-center"><i style="background-color: rgba(208, 208, 208, 0.5)" class="bi bi-check-all p-2 bg-sa-3 rounded-full co-sa-1 my-f-20 mt-4"></i></p>
            <span style="background-color: rgba(208, 208, 208, 0.5)" class="co-sa-3 p-3 rounded-1 bo-sa-3 bg-sa-3  my-font-IYM mt-2 my-f-12 text-center "  dir="rtl">{{textGet()->text}}</span>
        </div>
    </div>

</div>

@endsection

@extends('panel.payment.page')

@section('index')

<div class="background">
    <div class="circle orange" style="filter: blur(50px);"></div>
    <div class="circle blue" style="filter: blur(50px);"></div>
</div>



<div style="height: 100vh;width: 100wh;display: flex;justify-content: center;align-items: center">
    <div class="expired-page glass my-font-IYM align-content-around" >
        <div class="text-center d-flex justify-content-center">
            <img src="/pay_ok.png" width="100" alt="OK">
        </div>
        <p class="my-font-IYB co-sa-1 my-f-20 text-center" dir="rtl">
            پرداخت موفق! 🎉
        </p>
        <p class="my-font-IYM co-sa-1 my-f-13 text-center" dir="rtl">
            پرداخت شما با موفقیت انجام شد. از خرید شما سپاسگزاریم! ✅
        </p>
        <p class="my-font-IYL co-sa-1 my-f-12 text-center" dir="rtl">
            جزئیات تراکنش برای شما ارسال شده است. در صورت نیاز به پشتیبانی، با ما در تماس باشید.
        </p>
        <p class="my-font-IYL co-sa-1 my-f-12" dir="rtl">کد راهگیری : {{$code}}</p>
        <div class="d-flex justify-content-center">
            <a class="btn-sa-h text-decoration-none" href="{{route('panel.index')}}">بازگشت پنل <i class="bi bi-arrow-return-left"></i> </a>
        </div>
        <br>
        <p class="my-font-IYL co-sa-1 my-f-11 mt-3 text-center" dir="rtl">
            با آرزوی بهترین‌ها 🌟
        </p>
    </div>
</div>

@endsection

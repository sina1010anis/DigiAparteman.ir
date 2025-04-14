@extends('panel.payment.page')

@section('index')

<div class="background">
    <div class="circle orange" style="filter: blur(20px);"></div>
    <div class="circle blue" style="filter: blur(20px);"></div>
</div>



<div style="height: 100vh;width: 100wh;display: flex;justify-content: center;align-items: center">
    <div class="expired-page glass my-font-IYM align-content-around" >
        <div class="text-center d-flex justify-content-center">
            <img src="/install/error.png" width="100" alt="Error">
        </div>
        <p class="my-font-IYB co-sa-1 my-f-20 text-center" dir="rtl">
            پرداخت ناموفق! ❌
        </p>
        <p class="my-font-IYM co-sa-1 my-f-13 text-center" dir="rtl">
            متأسفانه پرداخت شما انجام نشد. به دلیل {{$error}}. ⚠️
        </p>
        <p class="my-font-IYL co-sa-1 my-f-12 text-center" dir="rtl">
            در صورت نیاز به راهنمایی، با پشتیبانی در تماس باشید.
        </p>
        <p class="my-font-IYL co-sa-1 my-f-12" dir="rtl">کد راهگیری : {{$code}}</p>
        <div class="d-flex justify-content-center">
            <a class="btn-sa-h text-decoration-none" href="{{route('panel.index')}}">بازگشت پنل <i class="bi bi-arrow-return-left"></i> </a>
        </div>
        <br>
        <p class="my-font-IYL co-sa-1 my-f-11 mt-3 text-center" dir="rtl">
            با تشکر از همراهی شما 💙
        </p>
    </div>
</div>

@endsection

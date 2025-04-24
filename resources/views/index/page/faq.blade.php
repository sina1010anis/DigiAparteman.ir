@extends('index.page')

@section('index')

<div class="row m-0 p-0 my-5 overflow-x-hidden overflow-y-hidden" id="plane_software">

    <h2 data-aos="fade-left" class=" co-sa-5 my-font-IC text-center" style="font-size: 30px" dir="rtl">سوالات متداول
        <br>
        <span style="font-size: 20px"  class="co-sa-1">بیشتر سوالات مطرح شده در نرم افزار مدریت ساختمان دیجیتال آپارتمان</span>
    </h2>


    <div  data-aos="fade-right" class="p-2 d-flex justify-content-center align-items-center flex-column">

        @foreach ($faqs as $faq)

            <div class="box-faq shadow p-4 bg-sa-3 rounded-2 my-2">
                <div @click="open_faq('{{$faq->id}}')" class="d-flex justify-content-between align-items-center my-pointer">
                    <i class="bi bi-arrow-down-up mx-1 co-sa-1 my-f-13"></i>
                    <p class="my-f-11 co-sa-1 n-s mx-1 my-font-IYM text-end" dir="rtl">{{$faq->title}}</p>
                </div>
                <div class="item-faq my-0" id="item_faq_{{$faq->id}}" style="display: none">
                    <p class="my-f-12 my-3 n-s co-sa-1 mx-1 my-font-IYL text-end text-js text-ju" dir="rtl">
                        {{$faq->body}}
                    </p>
                </div>
            </div>

            @if ($faq->id == 12)
                <hr class="my-3 bg-sa-1">
            @endif
        @endforeach


    </div>


</div> {{-- FAQ --}}

@endsection

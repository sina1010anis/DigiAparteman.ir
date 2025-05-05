@extends('index.page_index')

@section('index')

@if (checkIndexAlert())
    <div class="pm-index-page" style="display: block">

        <div class="page-text p-2 rounded-2 shadow d-flex flex-column">

            <h1 class="my-f-14 co-sa-1 my-font-IYB text-center text-js text-ju"> {!! dataIndexAlert()->title !!}</h1>

            <i class="bi bi-{{dataIndexAlert()->icon}} text-center co-sa-5 my-3" style="font-size: 60px" ></i>

            <p class="my-f-10 co-sa-1 my-font-IYM text-js text-ju text-center" dir="rtl">
                {{dataIndexAlert()->desc}}
            </p>


            <div class="d-flex justify-content-start align-items-center">

                <a @click="cls_alert_index_page" type="button" class="btn-sa-vl text-decoration-none btn-lg mx-2 mt-2">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </a>
            </div>


        </div>

    </div>
@endif {{-- Index Alert --}}

<div class="row m-0 p-0 overflow-x-hidden">

    <div class="col-12 col-md-6 position-relative d-flex justify-content-center align-items-center">
        <div class="image-wrapper d-flex justify-content-center align-items-center">
            <img loading="lazy" src="{{ indexToper()->image_software }}" class="img-one-page" alt="Bulder One Page">
        </div>
        <i @click="show_vi" class="bi bi-play-circle-fill icon-vi co-sa-1"></i>
    </div>

    <div dir="rtl" class="col-12 col-md-6 p-4 d-flex flex-column justify-content-center box-title-one-page">

        <h1 class="my-font-IYM  co-sa-1 mb-1 opacity-50 my-f-16">{{indexToper()->model_software}} - نرم‌افزار هوشمند مدیریت ساختمان</h1>
        <h2 class="my-font-IC my-4 mt-0 co-sa-1 opacity-100 " style="font-size: 80px">دیجیتال <span class="co-sa-5">آپارتمان</span> <span class="my-f-18 co-sa-1">مدیریت در فضای ابری</span> </h2>
        <h2 class="my-font-IC text-js text-ju my-3 co-sa-1 my-f-20" >اولین و تنهاترین نرم افزار مدیریت ساختمان مبتی بر <span class="co-sa-5">هوش مصنوعی <i class="bi bi-stars"></i></span> در ایران</h2>
        <h2 class="my-font-IYM text-js text-ju my-3 co-sa-1 my-f-14" >{{indexToper()->text_software}}</h2>
        <h3 class="my-font-IYM text-js text-ju my-3 co-sa-1 my-f-12" >ثبت هزینه، پرداخت آنلاین، اطلاع‌رسانی، گزارش‌گیری و ده‌ها ابزار حرفه‌ای در یک سیستم</h3>
        <div class="d-flex my-2 ">

            <a class="btn-hover-shine btn-sa-2 rounded-full mx-1 d-flex justify-content-center bo-sa-1 shadow align-items-center text-decoration-none" style="font-size: 15px!important" href="{{route('panel.index')}}">
                <span class=" my-font-IYM">
                    <i class="bi bi-plus-lg my-f-20 position-relative" style="top: 4px"></i> رایگان امتحان کنید
                </span>
            </a>
        </div>
        <div>
            <p class="my-f-12 co-sa-1 my-font-ISL">{{indexToper()->gift_software}}</p>
        </div>
        <div class="d-flex my-3">
            <span class="  d-flex flex-column align-items-center text-center justify-content-center p-3 py-1 bg-sa-3 rounded-full mx-2 my-f-12 my-font-IYM">
                <i class="bi bi-person-bounding-box my-f-17 position-relative " style="top: 2px;color: rgb(167, 0, 0)"></i> مدیریت دقیق تر
            </span>
            <span class=" d-flex flex-column align-items-center text-center justify-content-center p-3  py-1 bg-sa-3 rounded-full mx-2 my-f-12 my-font-IYM">
                <i class="bi bi-buildings my-f-17 position-relative " style="top: 2px;color: rgb(0, 167, 53)"></i> مثل یک مدیر واقعی
            </span>
            <span class=" d-flex flex-column align-items-center text-center justify-content-center p-3  py-1 bg-sa-3 rounded-full mx-2 my-f-12 my-font-IYM">
                <i class="bi bi-star my-f-17 position-relative " style="top: 2px;color: rgb(167, 156, 0)"></i> مدیریت با طعم مدرن
            </span>
        </div>
    </div>

</div> {{-- Toper --}}

<div class="row m-0 my-5 p-0 overflow-x-hidden">

    <h2 class=" co-sa-5 my-font-IC text-center" style="font-size: 30px">کاربر های نرم افزار مدیریت ساختمان دیجیتال آپارتمان</h2>
    <div class="col-12 d-flex justify-content-center align-items-center">
        <div style="width: 85%" class="p-2 rounded-4 shadow bg-sa-3 p-3 overflow-x-scroll d-flex justify-content-between align-items-center">

            @foreach (indexUse() as $use)
                <div class="mx-3 card-lister d-flex justify-content-center flex-column align-items-center " style="width: 120px">

                    <div class="img-card-lister" >

                        <img loading="lazy"  src="{{$use->image}}" alt="Image {{$use->title}}" style="width: 100%;scale: 1.3">

                    </div>
                    <div>
                        <p class="my-2 text-center  p-0 my-font-IYB co-sa-1 my-f-11">{{$use->title}}</p>
                        <p class="m-0 text-center p-0 my-font-IYM opacity-50 co-sa-1 my-f-10">{{$use->desc}}</p>
                    </div>
                </div>

            @endforeach

        </div>

    </div>

</div> {{-- Lister --}}

<div data-aos="fade-left" class="row m-0 p-3 my-5 mb-2 overflow-x-hidden">
    <h2 class=" co-sa-5 d-block my-font-IC text-center" style="font-size: 30px" dir="rtl">برخی از چالش های ساختمان ها و پیشنهاد دیجیتال آپارتمان برای رفع آنها</h2>

    <div class="owl-carousel" id="owl-carousel">
        @foreach (indexCh() as $ch)
            <div class="box-test-slider bg-sa-3 rounded-3 p-3 shadow m-3  " style="min-height: 400px!important">

                <div class="d-flex justify-content-center align-items-center">
                    <h3 class="my-f-13 text-end mx-1 co-sa-1 my-font-IYB text-js text-ju" dir="rtl">{{$ch->title}}</h3>
                    <img src="/index/{{$ch->image}}" alt="کارمزد اضافه" class="mx-1" style="width: 50px">
                </div>
                <div class="my-2 ">
                    <p class="my-f-10 co-sa-1 my-font-IYM text-js text-ju" dir="rtl">{{$ch->desc}}</p>
                </div>
            </div>

        @endforeach

    </div>
</div> {{-- Vs --}}

<div class="row m-0 my-5 p-0 box-one-page-index-page overflow-x-hidden overflow-y-hidden">
    <h2 data-aos="fade-right" class=" co-sa-5 my-font-IC text-center" style="font-size: 30px">برخی از ویژگی های نرم افزار مدیریت ساختمان دیجیتال آپارتمان</h2>

    @foreach (indexSelect() as $select)

        <div data-aos="fade-right" class="col-12 my-3 rounded-3 row m-0">

            <div class="col-md-4 order-1 order-md-0 col-12 p-3 d-flex flex-column justify-content-center" dir="rtl">

                <h6 class="my-font-IYB co-sa-1" style="line-height: 30px"> <i class="bi bi-{{$loop->index}}-circle"></i> {{$select->title}} </h6>

                <h6 class="text-js co-sa-1 opacity-75 my-font-IYM my-f-11">
                    {{$select->desc}}
                </h6>

            </div>

            <div class="col-md-8 order-0 order-md-1 col-12 bg-sa-3 row m-0 p-0  rounded-4">
                <div class="col-12  col-md-5 d-none h-100 d-md-inline-block p-3">
                    <div dir="rtl">
                        <h6 class="my-font-IYM my-f-13 co-sa-1">مزایا: </h6>
                        <div>
                            @foreach (json_decode($select->ok) as $ok)
                                <div class="co-sa-1 my-2 my-font-IYL my-f-12 opacity-75"> <i class="bi bi-circle-fill my-f-9" style="color: rgb(16, 190, 0)"></i> {{$ok}} </div>
                            @endforeach

                        </div>

                    </div>
                </div>
                <div class="col-12  col-md-7 h-100  d-inline-block p-3">
                    <div class="box-img-in-box d-flex justify-content-center align-items-center p-4 rounded-3">
                        <img loading="lazy" src="{{$select->image}}" style="height: 200px" alt="Image Select {{$select->title}}">
                    </div>
                </div>
            </div>

        </div>
    @endforeach


</div> {{-- Box One Page --}}

<div class="d-flex justify-content-center align-items-center btn-show-all-item">
    <button data-aos="fade-right" id="toggleFeaturesBtn"  @click="open_box_one_page" dir="rtl" class="btn-sa-2 my-f-13 p-3 my-font-IYB rounded-3">نمایش امکانات بیشتر دیجیتال آپارتمان...</button>
</div> {{-- Btn End One Pgae --}}

<div data-aos="fade-left" data-aos-duration="1000" class="row m-0 p-3 my-5 mb-2 overflow-x-hidden">
    <h2 class=" co-sa-5 d-block my-font-IC text-center" style="font-size: 30px" dir="rtl">علت انتخاب نرم افزار مدیریت ساختمان دیجیتال آپارتمان نسبت به بقیه</h2>

    <div class="owl-carousel position-relative" id="owl-carousel-2">
        @foreach (indexVs() as $vs)
            <div class="box-test-slider bg-sa-3 rounded-3 p-3 shadow m-3  " style="min-height: 350px!important">

                <div class="d-flex justify-content-center align-items-center">
                    <img src="/index/{{$vs->image}}" alt="کارمزد اضافه" style="width: 80px">
                </div>

                <div class="my-2 mt-5">
                    <h3 class="my-f-13 text-center co-sa-1 my-font-IYB text-js text-ju" dir="rtl">{{$vs->title}}</h3>
                </div>
                <div class="my-2 ">
                    <p class="my-f-10 co-sa-1 my-font-IYM text-js text-ju" dir="rtl">{{$vs->desc}}</p>
                </div>
            </div>

        @endforeach

    </div>
</div> {{-- Vs --}}

<div data-aos="fade-up" data-aos-duration="1000" class="row m-0 p-3 my-5 mt-1 overflow-x-hidden">
    <h2 class=" co-sa-5 d-block d-md-none my-font-IC text-center" style="font-size: 30px" dir="rtl">ویژگی های نرم افزار مدیریت ساختمان دیجیتال آپارتمان در یک نگاه.</h2>

    <div class="col-12 col-md-3 p-3 shadow bg-sa-4 rounded-3 d-flex flex-column " dir="rtl">

        @foreach (indexFeatrueS1() as $s1)
            <div class="my-2 text-center">

                <h6 class="my-font-IYM co-sa-1 m-0 p-0 mb-1">{{$s1->title}}</h6>
                <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0">{{$s1->desc}}</p>
            </div>

        @endforeach


    </div>

    <div class="col-12 col-md-6 p-4 d-flex justify-content-center flex-column align-items-center">
        <p class=" co-sa-5 d-none d-md-block my-font-IC text-center" style="font-size: 30px" dir="rtl">ویژگی های دیجیتال آپارتمان در یک نگاه

            <br>
            <span style="font-size: 20px"  class="co-sa-1"> با دیجیتال آپارتمان، از امکاناتی مانند ثبت هزینه‌ها، محاسبه شارژ بر اساس متراژ یا تعداد نفرات، ارسال اطلاعیه‌ها از طریق پیامک و پیام‌رسان‌ها، گزارش‌گیری مالی بین دو تاریخ، و مدیریت قبوض و... بهره‌مند شوید. تمامی این امکانات در یک پلتفرم تحت وب و قابل دسترسی از موبایل فراهم شده‌اند.</span>
        </p>

        <img loading="lazy" loading="lazy"src="/index/featrue.png" alt="Show index page Plane Digital Apartman" class="w-100">
    </div>

    <div class="col-12 col-md-3 p-3 shadow bg-sa-4 rounded-3">
        @foreach (indexFeatrueS2() as $s2)
            <div class="my-2 text-center">

                <h6 class="my-font-IYM co-sa-1 m-0 p-0 mb-1">{{$s2->title}}</h6>
                <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0">{{$s2->desc}}</p>
            </div>

        @endforeach

    </div>
</div> {{-- Show All Featrue --}}

<div data-aos="fade-left" data-aos-duration="1000" class="row m-0 p-4 rounded-3 my-5 overflow-x-hidden">
    <h2 class=" co-sa-5 my-font-IC text-center" dir="rtl" style="font-size: 30px">با جزئیات بیشتر نرم افزار مدیریت ساختمان دیجیتال آپارتمان را برسی کنید.</h2>
    <div class="d-flex justify-content-center align-items-center flex-wrap">

        @foreach (indexItem() as $item)

            <a href="{{route('index.show.item', ['id' => $item->slug])}}" class="box-item text-decoration-none m-2 p-1 d-flex justify-content-evenly shadow align-items-center rounded-4 my-pointer bg-sa-4 flex-column">

                <span><i class="bi  bi-{{$item->icon}} co-sa-1" style="font-size: 27px"></i></span>

                <span class="my-font-IYL my-f-12 co-sa-1 text-center">{{$item->name}}</span>

            </a>


        @endforeach

        <span class="box-item text-decoration-none m-3 p-1 d-flex justify-content-evenly shadow align-items-center rounded-4 my-pointer bg-sa-4 flex-column">

            <span><i class="bi  bi-three-dots co-sa-1" style="font-size: 27px"></i></span>

        </span>

    </div>
</div> {{-- All options--}}

<div data-aos="fade-left" class="row m-0 p-0 my-5 overflow-x-hidden">
    <h2  class=" co-sa-5 my-font-IC text-center" style="font-size: 30px"dir="rtl">امکانات رایگان نرم افزار مدیریت ساختمان دیجیتال آپارتمان</h2>

    <div   class="parent">
        <div class="div1 p-2">
            <div class="p-2 w-100 h-100 row m-0 p-0 bg-sa-3 rounded-3">
                <div class="col-12 col-md-8 p-4 d-flex justify-content-center align-items-center">
                    <img loading="lazy" src="{{indexFreeS1()->image}}" alt="Image buy free" class="w-100">
                </div>
                <div class="col-12 col-md-4 p-3" dir="rtl">
                    <div class="shadow h-100 p-3 rounded-3 d-flex flex-column align-items-center justify-content-center" style="background-color: #F6EFE9">
                        <div class="my-2 text-end">
                            <h4 class="my-font-IYM co-sa-1 m-0 p-0 mb-1 text-center">{{indexFreeS1()->title}}</h4>
                            <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0 text-center" style="line-height: 25px">{{indexFreeS1()->desc}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="div2 p-2">
            <div class="p-2 row m-0 w-100 h-100 p-0 bg-sa-3 rounded-3">
                <div class="col-12 p-4 d-flex justify-content-center align-items-center">
                    <img loading="lazy" src="{{indexFreeS2()->image}}" alt="help imgae" class="w-100">
                </div>
                <div class="col-12 p-3" dir="rtl">
                    <div class="shadow h-100 p-3 rounded-3 d-flex flex-column align-items-center justify-content-center" style="background-color: #F6EFE9">
                        <div class="my-2 text-end">
                            <h5 class="my-font-IYM co-sa-1 my-2 p-0 mb-1 text-center">{{indexFreeS2()->title}}</h5>
                            <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0 text-center" style="line-height: 25px">{{indexFreeS2()->desc}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="div3 p-2">
            <div class="p-2 row w-100 h-100 m-0 p-0 bg-sa-3 rounded-3">
                <div class="col-12 col-md-4 p-3" dir="rtl">
                    <div class="shadow h-100 p-3 rounded-3 d-flex flex-column align-items-center justify-content-center" style="background-color: #F6EFE9">
                        <div class="my-2 text-end">
                            <h4 class="my-font-IYM co-sa-1 m-0 p-0 mb-1 text-center">{{indexFreeS3()->title}}</h4>
                            <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0 text-center" style="line-height: 25px">{{indexFreeS3()->desc}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-8 p-4 d-flex justify-content-center align-items-center">
                    <img loading="lazy" src="{{indexFreeS3()->image}}" alt="Free Plane" class="w-100">
                </div>
            </div>
        </div>
        <div class="div4 p-2">
            <div class="div3 p-2">
                <div class="p-2 row w-100 h-100 m-0 p-0 bg-sa-3 rounded-3">
                    <div class="col-12 col-md-8 p-4 d-flex justify-content-center align-items-center">
                        <img loading="lazy" src="{{indexFreeS4()->image}}" alt="Learn Image" class="w-100">
                    </div>
                    <div class="col-12 col-md-4 p-3" dir="rtl">
                        <div class="shadow h-100 p-3 rounded-3 d-flex flex-column align-items-center justify-content-center" style="background-color: #F6EFE9">
                            <div class="my-2 text-end">
                                <h4 class="my-font-IYM co-sa-1 m-0 p-0 mb-1 text-center">{{indexFreeS4()->title}}</h4>
                                <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0 text-center" style="line-height: 25px">{{indexFreeS4()->desc}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="div5">
            <div class="p-2 row m-0 w-100 h-100 p-0 bg-sa-3 rounded-3">
                <div class="col-12 p-3" dir="rtl">
                    <div class="shadow h-100 p-3 rounded-3 d-flex flex-column align-items-center justify-content-center" style="background-color: #F6EFE9">
                        <div class="my-2 text-end">
                            <h5 class="my-font-IYM co-sa-1 my-2 p-0 mb-1 text-center">{{indexFreeS5()->title}}</h5>
                            <p class="my-font-IYL co-sa-1 opacity-75 my-f-10 m-0 p-0 text-center" style="line-height: 25px">{{indexFreeS5()->desc}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 p-4 d-flex justify-content-center align-items-center">
                    <img loading="lazy" src="{{indexFreeS5()->image}}" alt="help imgae" class="w-100">
                </div>
            </div>
        </div>
    </div>
</div> {{-- Free Seaction Panel --}}

<div data-aos="fade-left" class="row m-0 p-0 my-5 overflow-x-hidden" >
    <h2 class=" co-sa-5 my-font-IC text-center" style="font-size: 30px" dir="rtl">مزیت های اصلی نرم افزار مدیریت ساختمان دیجیتال آپارتمان</h2>

    <div  class="d-flex justify-content-center align-items-center">
        <img src="/index/bnner_png.png" class="image_good" alt="Good Digital Apartman" loading="lazy">
    </div>


</div> {{-- Good Digital Apartman --}}

<div class="row m-0 p-0 my-5 overflow-x-hidden overflow-y-hidden" id="plane_software">
    <h2 data-aos="fade-left" class=" co-sa-5 my-font-IC text-center" style="font-size: 30px" dir="rtl">تعرفه های نرم افزار مدیریت ساختمان دیجیتال آپارتمان
        <br>
        <span style="font-size: 20px"  class="co-sa-1">ما پلن‌های متنوعی را برای نیازهای مختلف ساختمان‌ها ارائه می‌دهیم. از پلن پایه برای ساختمان‌های کوچک تا پلن پیشرفته برای مجتمع‌های بزرگ با امکانات کامل. با انتخاب پلن مناسب، از مدیریت حرفه‌ای ساختمان خود لذت ببرید.</span>
    </h2>
    <div data-aos="fade-right" class="p-2">
        <div class=" rounded-2 p-5 row m-0 ">
            <p class="text-center my-f-18 co-sa-1 my-font-IYB" dir="rtl">تخفیف پله‌ای به ازای هر ساکن...</p>

            <span class=" col-6 col-md-3 ">
                <div class=" p-2 d-flex flex-column align-items-center justify-content-center m-2 rounded-2 bg-sa-4 shadow bo-sa-1">

                    <span class="my-1 my-f-11 my-font-IYM co-sa-1">بین 10 تا 20 واحد</span>
                    <span class="my-1 my-f-18 my-font-IYB co-sa-1">07% تخفیف</span>
                </div>
            </span>
            <span class=" col-6 col-md-3">
                <div class=" p-2 d-flex flex-column align-items-center justify-content-center m-2 rounded-2 bg-sa-4 shadow bo-sa-1">

                    <span class="my-1 my-f-11 my-font-IYM co-sa-1">بین 21 تا 30 واحد</span>
                    <span class="my-1 my-f-18 my-font-IYB co-sa-1">14% تخفیف</span>
                </div>
            </span>
            <span class=" col-6 col-md-3">
                <div class=" p-2 d-flex flex-column align-items-center justify-content-center m-2 rounded-2 bg-sa-4 shadow bo-sa-1">

                    <span class="my-1 my-f-11 my-font-IYM co-sa-1">بین 31 تا 50 واحد</span>
                    <span class="my-1 my-f-18 my-font-IYB co-sa-1">19% تخفیف</span>
                </div>
            </span>
            <span class=" col-6 col-md-3">
                <div class=" p-2 d-flex flex-column align-items-center justify-content-center m-2 rounded-2 bg-sa-4 shadow bo-sa-1">

                    <span class="my-1 my-f-11 my-font-IYM co-sa-1">بالای 51 واحد</span>
                    <span class="my-1 my-f-18 my-font-IYB co-sa-1">23% تخفیف</span>
                </div>
            </span>
        </div>

    </div>
    @foreach (allPlane() as $plane)
        @if ($plane->status)
            <div data-aos="fade-left" class="col-12 col-md-3 p-3 " style="transform: scale(1.03)">

                <div class="w-100 h-100 rounded-3 position-relative overflow-hidden shadow p-3 bo-sa-5-3 my-hover-lg" style="background-color: rgba(208, 208, 208, 0.5);z-index: 3;">
                    <div class="cir-plane-price-top"></div>
                    <div class="cir-plane-price-bot"></div>
                    <div class="my-font-IYB my-f-16 co-sa-1 text-center my-3 d-felx justify-content-center p-2 rounded-1 bg-sa-6">پلن {{$plane->name}} (پیشنهادی) </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <img loading="lazy" src="{{$plane->image}}" alt="Plane Test" class="img-flaush" style="width: 100px">
                    </div>
                    <hr>
                    <div class="" dir="rtl">
                        @foreach ($plane->featrues as $item)
                            <div class="text-center d-flex justify-content-between align-items-center bo-sa-1 border-end-0 border-start-0 border-opacity-50 border-top-0 p-1" dir="rtl">
                                <span class="my-f-12 co-sa-1 my-font-IYM">{{$item->title}}</span>
                                <span class="my-font-IYM my-f-11">{!!$item->has!!}</span>
                            </div>

                        @endforeach
                    </div>
                    <div class="text-center d-flex flex-column p-2 rounded-2 bg-sa-6 mt-4">
                        @if ($plane->price != 0)
                            <div class="d-flex justify-content-between align-items-center flex-wrap">

                                <span class="my-font-IYB my-f-14 my-2 co-sa-1">{{number_price($plane->price / 30)}} <x-to></x-to> </span>
                                <span class="my-font-IYL my-f-10 my-2 co-sa-1">هزینه هر کاربر در روز</span>

                            </div>
                            <div class="d-flex justify-content-start align-items-center flex-wrap">

                                <span class="my-font-IYM my-f-12 me-2 my-2 co-sa-1">{{number_price($plane->price)}} <x-to></x-to> </span>
                                <span class="my-font-IYL my-f-10 me-2 my-2 co-sa-1">در ماه</span>

                            </div>
                        @else
                            <span class="my-font-IYL my-f-14 my-2 co-sa-1">رایگان </span>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div data-aos="fade-right" class="col-12 col-md-3 p-3 ">

                <div class="w-100 h-100 rounded-3 position-relative overflow-hidden shadow p-3 bo-sa-1 my-hover-lg" style="background-color: rgba(208, 208, 208, 0.5);z-index: 3;">
                    <div class="cir-plane-price-top"></div>
                    <div class="cir-plane-price-bot"></div>
                    <div class="my-font-IYB my-f-16 co-sa-1 text-center my-3 d-felx justify-content-center p-2 rounded-1 bg-sa-6">پلن {{$plane->name}}</div>
                    <div class="d-flex justify-content-center align-items-center">
                        <img loading="lazy" src="{{$plane->image}}" alt="Plane Test" style="width: 100px">
                    </div>
                    <hr>
                    <div class="" dir="rtl">
                        @foreach ($plane->featrues as $item)
                            <div class="text-center d-flex justify-content-between align-items-center bo-sa-1 border-end-0 border-start-0 border-opacity-50 border-top-0 p-1" dir="rtl">
                                <span class="my-f-12 co-sa-1 my-font-IYM">{{$item->title}}</span>
                                <span class="my-font-IYM my-f-11">{!!$item->has!!}</span>
                            </div>

                        @endforeach
                    </div>
                    <div class="text-center d-flex flex-column p-2 rounded-2 bg-sa-6 mt-4">
                        @if ($plane->price != 0)
                            <div class="d-flex justify-content-between align-items-center flex-wrap">

                                <span class="my-font-IYB my-f-14 my-2 co-sa-1">{{number_price($plane->price / 30)}} <x-to></x-to> </span>
                                <span class="my-font-IYL my-f-10 my-2 co-sa-1">هزینه هر کاربر در روز</span>

                            </div>
                            <div class="d-flex justify-content-start align-items-center flex-wrap">

                                <span class="my-font-IYM my-f-12 me-2 my-2 co-sa-1">{{number_price($plane->price)}} <x-to></x-to> </span>
                                <span class="my-font-IYL my-f-10 me-2 my-2 co-sa-1">در ماه</span>

                            </div>
                            @if ($plane->id == 4)

                                <div>
                                    <p class="my-font-IYL text-js text-ju my-f-10 me-2 my-2 co-sa-1 text-end"  dir="rtl">
                                        <i class="bi bi-exclamation-circle my-f-15 ms-1"></i> اختلاف قیمتی که این پلن نسبت به پلن کاملا دارد به دلیل استفاده از اطلاع‌رسانی از نوع پیامک است و یک بار بابت این پلن هزینه خواهد شد و به طور نامحدود می توان از پیامک استفاده کرد و بر خلاف دیگر نرم افزار های هزینه شارژ پنل پیامک از شما دریافت نخواهد شد.
                                    </p>
                                </div>
                            @endif
                        @else
                            <span class="my-font-IYL my-f-14 my-2 co-sa-1">رایگان </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endforeach


</div> {{-- Featrue Plane --}}

<div data-aos="fade-left" class="row m-0 p-0 my-5 overflow-x-hidden overflow-y-hidden">

    <h2  class=" co-sa-5 my-font-IC text-center" style="font-size: 30px" dir="rtl">سوالات متداول
        <br>
        <span style="font-size: 20px"  class="co-sa-1">بیشتر سوالات مطرح شده در نرم افزار مدریت ساختمان دیجیتال آپارتمان</span>
    </h2>


    <div class="p-2 d-flex justify-content-center align-items-center flex-column">

        @foreach (FAQ6() as $faq)

            <div class="box-faq shadow p-4 bg-sa-3 rounded-2 my-2">
                <div @click="open_faq('{{$faq->id}}')" class="d-flex justify-content-between align-items-center my-pointer">
                    <i class="bi bi-arrow-down-up mx-1 co-sa-1 my-f-13"></i>
                    <p class="my-f-11 co-sa-1 n-s mx-1 my-font-IYM text-end" dir="rtl">{{$faq->title}}</p>
                </div>
                <div class="item-faq" id="item_faq_{{$faq->id}}" style="display: none">
                    <p class="my-f-12 my-3 n-s co-sa-1 mx-1 my-font-IYL text-end text-js text-ju" dir="rtl">
                        {{$faq->body}}
                    </p>
                </div>
            </div>
        @endforeach

        <div class="d-felx justify-content-center align-items-center mt-3">

            <a href="#" class="btn-sa-vl text-decoration-none my-f-17 my-font-IYB-i" dir="rtl">سوالات بیشتر را برسی کنید.</a>

        </div>

    </div>


</div> {{-- FAQ --}}

<div data-aos="fade-right" class="row m-0 p-3 my-5 overflow-x-hidden overflow-y-hidden">

    <h2 class=" co-sa-5 my-font-IC text-center" style="font-size: 30px" dir="rtl">آخرین مقالات</h2>


    <div  class="p-4 d-flex overflow-y-hidden justify-content-center align-items-center my-pointer" >

        @foreach (ART4() as $articel)

            <a href="{{route('index.show.article', ['slug' => $articel->slug])}}" class="card-art m-3 rounded-2 p-2 shadow bg-sa-3 my-hover-lg text-decoration-none">
                <div class="d-flex justify-content-center align-items-center my-2">
                    <img src="/storage/{{$articel->image}}" loading="lazy" alt="{{$articel->title}}" style="width: 200px;height: 200px">
                </div>
                <div class="align-self-stretch">
                    <h4 class="my-font-IYB my-f-13 co-sa-1 text-js text-ju" dir="rtl">{{$articel->title}}</h4>
                </div>
                <div class="align-self-stretch">
                    <p class="my-font-IYL my-f-11 co-sa-2 text-js text-ju" dir="rtl">{!! Illuminate\Support\Str::words(strip_tags($articel->body), 30, '...') !!}</p>
                </div>
            </a>

        @endforeach


    </div>

    <div class=" p-2 d-flex justify-content-center align-items-center">
        <a href="/article?index=true" class="btn-sa-vl text-decoration-none my-f-17 my-font-IYB-i" dir="rtl">مقالات بیشتر...</a>
    </div>


</div> {{-- Arts --}}

<div class="row m-0 p-0 my-5 mt-2 p-3 rounded-3 overflow-x-hidden" data-aos="fade-down">

    <div style="background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="rounded-4 shadow row m-0 p-3 position-relative overflow-hidden">

        <div class="background">
            <div class="circle orange z-1" style="filter: blur(80px);"></div>
            <div class="circle blue z-1" style="filter: blur(80px);"></div>
        </div>

        <div data-aos-duration="3000"  data-aos="fade-right" class="col-12 col-md-6 d-flex justify-content-center align-items-center z-3">
            <img loading="lazy" loading="lazy"src="/index/featrue.png"  alt="Laptop Digitalapartman">
        </div>
        <div data-aos-duration="3000" data-aos="fade-left" class="col-12 col-md-6 d-flex justify-content-center align-items-center z-3">
            <img loading="lazy" loading="lazy"src="/index/featrue_mobile.png" style="scale: 0.5" alt="Mobile Digitalapartman">
        </div>
        <h1  data-aos-duration="2000"  data-aos="fade-down" class=" co-sa-1 my-font-IC text-js text-ju text-center z-3" style="line-height: 55px;font-size: 30px" dir="rtl">
            <b>   نرم افزار مدیریت ساختمان دیجیتال آپارتمان، نرم‌افزار جامع مدیریت ساختمان است که به مدیران مجتمع‌های مسکونی و تجاری کمک می‌کند تا امور مالی، شارژ، اطلاع‌رسانی و حسابداری ساختمان را به‌صورت آنلاین و با شفافیت کامل مدیریت کنند. با امکاناتی مانند محاسبه خودکار شارژ، پرداخت آنلاین، ارسال پیامک و گزارش‌گیری دقیق، مدیریت ساختمان هرگز به این سادگی نبوده است. </b>
        </h1>
    </div>

</div> {{-- End Page --}}

<div>
    <div class="page-alert-for-register" style="display: none"></div>
    <div class="new-cost-public-page-register-new page-open bg-white rounded-2 p-2" style="display: none;">

        <div class=" p-1" style="max-height: 100%;">

            <div>
                <video ref="mainVideo" controls class="w-100 rounded-2">
                    <source :src="scr_vi" type="video/mp4">
                  </video>
            </div>

            <button type="button" class="btn-sa-vvl my-3 btn-lg m-2" @click="cls_pages_vi"> بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button v-if="scr_vi == '/index/2.mp4'" type="button" class="btn-sa-vl my-3 btn-lg mx-2" @click="edit_status_vi('1')">
                <span class="mx-2">پنل در یک نگاه</span>
                <i class="bi bi-collection-play my-f-13-i" style="position: relative;top:2px"></i>
            </button>
            <button type="button" v-else class="btn-sa-vl my-3 btn-lg m-2" @click="edit_status_vi('2')">
                <span class="mx-2">معرفی دیجیتال آپارتمان</span>
                <i class="bi bi-collection-play my-f-13-i" style="position: relative;top:2px"></i>
            </button>
            <button type="button" class="btn-sa-l my-3 btn-lg m-2" @click="edit_status_vi('3')">
                <span class="mx-2">ثبت اولین ساختمان</span>
                <i class="bi bi-plus my-f-13-i" style="position: relative;top:2px"></i>
            </button>
        </div>

    </div>
</div> {{-- Vidue --}}

<script>

    (function() {
    let scrollInterval;

    // افزودن لیسنر برای رویداد فشردن کلیدها
    document.addEventListener('keydown', function(event) {
    // بررسی اینکه آیا ترکیب Ctrl + L فشرده شده است
    if (event.ctrlKey && event.key === 'c') {
        // جلوگیری از عملکرد پیش‌فرض مرورگر
        event.preventDefault();

        // شروع اسکرول تدریجی
        if (!scrollInterval) {
            scrollInterval = setInterval(() => {
                window.scrollBy(0, 15);  // هر 100 پیکسل به پایین اسکرول می‌کند
                if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                    clearInterval(scrollInterval);  // وقتی به انتهای صفحه رسیدیم، اسکرول متوقف می‌شود
                    console.log('End of the page reached!');
                }
            }, 10);  // هر 200 میلی‌ثانیه یک بار اسکرول می‌کند
        }
    }
    });
    })();

</script>

<script>

    $(document).ready(function(){
        $('#owl-carousel-2').owlCarousel({
        loop:true,
        center: true,

        responsive:{
            0:{
                items:1,
                nav:true
            },
            600:{
                items:1,
                nav:false
            },
            1000:{
                items:3,
                nav:true,
                loop:false
            },
            1500:{
                items:4,
                nav:true,
                loop:false
            }
        }
    })
    $('#owl-carousel').owlCarousel({
        loop:true,
        margin:10,
        nav:true,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
            1000:{
                items:5
            }
        }
    })
    });

</script>

@endsection

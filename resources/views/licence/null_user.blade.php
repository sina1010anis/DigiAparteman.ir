@extends('licence.page')

@section('index')

<div class="background">
    <div class="circle orange" style="filter: blur(80px);"></div>
    <div class="circle blue" style="filter: blur(80px);"></div>
</div>
<div style="height: 100vh;width: 100wh;display: flex;justify-content: center;align-items: center">
    <div class="expired-page glass my-font-IYM align-content-around" >
        <div class="text-center d-flex justify-content-center">
            <img src="/index/null.png" width="100" alt="Error">
        </div>

        <h4 class="co-sa-1 my-font-IYM my-3 my-f-15" style="line-height: 20px">شما در ساختمانی عضو نیستید در صورتی که ساختمان جدید شما دارای نرم افزار دیجیتال آپارتمان است به مدیریت ساختمان جهت  ثبت نام اطلاع دهید</h4>

        <div class="co-sa-1 my-font-IYM bo-sa-1 rounded-2 p-1 my-3">
            <span class="my-f-12">درصورتی که به یادداشت ها یا قبوض شخصی خود نیاز دارید می توانید از این بخش استفاده کنید</span>

            <div class="d-flex justify-content-center align-items-center">

                <button @click="open_note_user_null_null" class="btn-sa-vl m-2">یادداشت ها <i class="bi bi-journal-text my-f-13"></i> </button>
                <button @click="open_bill_user_null_null" class="btn-sa-vl m-2">قبض ها  <i class="bi bi-receipt my-f-13"></i> </button>
            </div>
        </div>

        <a href="{{route('user.new.world')}}" class="btn-sa-h text-decoration-none py-3 my-2 my-font-IYB my-f-12"> ساخت ساختمان جدید <i class="bi bi-building-fill-add my-f-20" style="position: relative;top: 4px;"></i> </a>
        <div dir="rtl" class="my-font-IYM my-f-12 co-sa-1 text-end">
            فقط درصورتی که از ساختمانی خارج شده اید و در ساختمان جدید مدیر اصلی هستید دکمه ساخت ساختمان جدید را بزنید و شروع به ساختن کنید در غیر این صورت، در صورت وجود نرم افزار در ساختمان جدید مدیر ساختمان شما را اضافه خواهد کرد.
        </div>
    </div>
</div>




<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2 z-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">یادداشت های شما</p>
        <hr>

            <div  v-if="data_notes.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 550px;min-height: auto">

                <div v-for="(data, index) in data_notes" class="w-100 p-2 my-2 bo-sa-1 rounded-1">
                    <div @click="open_bill_desc(data.id)" class="d-flex justify-content-between align-items-center my-pointer">
                        <div>

                            <i class="bi bi-arrow-down-up p-1 bg-sa-4 my-f-9 n-s rounded-1 co-sa-1 mr-auto"></i>
                        </div>
                        <div>

                            <span class="p-1 bg-sa-6 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 n-s">@{{data.title}}</span>

                            <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                        </div>
                    </div>
                    <div dir="rtl" style="display: none" class='menu-list-notes' :id="'bill_desc_menu_'+data.id">
                        <div class="mt-3">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                توضیحات:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1 text-js text-ju">
                                @{{data.desc}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else>
                <x-none-data></x-none-data>


            </div>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2 z-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">قبض های شما</p>
        <hr>

            <div  v-if="data_bills.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 550px;min-height: auto">

                <div v-for="(data, index) in data_bills" class="w-100 p-2 my-2 bo-sa-1 rounded-1">
                    <div @click="open_bill_2_desc(data.id)" class="d-flex justify-content-between align-items-center my-pointer">
                        <div>

                            <i class="bi bi-arrow-down-up p-1 my-f-9 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                        </div>
                        <div>

                            <span class="p-1 bg-sa-6 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 ">@{{data.title}}</span>

                            <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                        </div>
                    </div>
                    <div dir="rtl" style="display: none" class="menu-list-bills" :id="'bill_desc_2_menu_'+data.id">
                        <div class="mt-3">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                توضیحات:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                @{{data.title}}
                            </p>
                        </div>
                        <div class="mt-3">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                شناسه اشتراک:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                @{{data.code_sharing}}
                            </p>
                        </div>
                        <div class="mt-3">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                شناسه پرداخت:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                @{{data.code_pay}}
                            </p>
                        </div>
                        <div class="mt-3">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                 نوع قبض:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                @{{data.bill_type.name}}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
            <div v-else>
                <x-none-data></x-none-data>

            </div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>



        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>
</x-page-alert>
@endsection

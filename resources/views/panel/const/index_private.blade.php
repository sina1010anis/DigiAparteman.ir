@extends('panel.page')

@section('index')

<script>
    function separateNum(value, input) {
        /* seprate number input 3 number */
        var nStr = value + '';
        nStr = nStr.replace(/\,/g, "");
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        if (input !== undefined) {

            input.value = x1 + x2;
        } else {
            return x1 + x2;
        }
    }
</script>

<x-base>

    <x-base-bare>

        <a href="{{route('panel.cost.index')}}" class="my-f-15 co-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های عمومی
        </a>

        <a href="{{route('panel.cost.index_private')}}" class="my-f-15 co-sa-3 bg-sa-1  text-decoration-none my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های خصوصی
        </a>

    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7%DB%8C-%D8%B9%D9%85%D9%88%D9%85%DB%8C-%D9%88-%D8%AE%D8%B5%D9%88%D8%B5%DB%8C-%D9%88-%D9%BE%D8%B1%D8%AF%D8%A7%D8%AE%D8%AA%DB%8C-%D9%87%D8%A7" title="هزینه های خصوصی شما" desc="تمام هزینه های خصوصی ثبت شد شما" icon="bi-cash-stack"></x-title-page>


    <x-base-search>
        <x-form-search name="search_global_2" placeholder=" نام هزینه..." route="{{route('panel.cost.index_private')}}"></x-form-search>
    </x-base-search>

    <x-base-page>
        <x-slot:page>
            {{$costs_private->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($costs_private as $cost)

            @if ($cost->costBreacks->first()->user_id == auth()->user()->id)
                <div class="bo-sa-2 bg-sa-3 p-2 my-3 rounded-1">

                    <div @click="open_cost_public('{{$cost->id}}')" class=" my-pointer  d-flex align-items-center">
                    <div>
                        <i class="bi bi-arrow-down-up bg-sa-4 rounded-1 p-1 co-sa-1 my-f-15"></i>
                    </div>
                    <div class="ml-auto d-flex align-items-center">

                            <span class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-10-i mx-1 my-2">
                                @if ($cost->costBreacks->first()->status == 2)

                                    هزینه بسته

                                @else

                                    هزینه باز

                                @endif
                            </span>

                        <span class="my-font-IYM my-f-12 bg-sa-4 rounded-1 p-1 co-sa-1 mx-1">{{$cost->title}}</span>
                        <i class="bi bi-caret-left-fill co-sa-1 mx-1"></i>

                    </div>
                </div>

                <div class="w-100 box-cost menu-list-pay" style="display: none" id="box_cost_{{$cost->id}}">


                        @if ($cost->img_cost != null || $cost->img_pay != null)
                            <div class="text-start p-2">
                                <i  class="bi bi-images co-sa-1 my-pointer" @click="show_img_cost('{{$cost->id}}')"></i>
                            </div>
                        @endif
                        <div class="p-2 rounded-2 bg-sa-4 bo-sa-1-2 mt-2">

                            <div dir="rtl" class="d-flex justify-content-between align-items-center ">

                                <div class="d-flex align-items-center">
                                    <i class="bi bi-play-circle mx-1 co-sa-1"></i>
                                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">{{$cost->costBreacks->first()->user->name}}</span>
                                </div>

                                <div class="d-flex justify-content-start my-1 align-items-center">
                                    <div>
                                        @if (myWorld()->link_pay != null and $cost->costBreacks->first()->status != StatusCodeOkCost())
                                            {{-- <a target="_blank" href="{{myWorld()->link_pay}}?amount={{$cost->costBreacks->first()->price}}" class="btn-sa-vl text-decoration-none my-f-11-i my-font-IYM-i mx-1"> <i class="bi bi-bank"></i> پرداخت </a> --}}
                                            @if ($cost->status != 2)
                                                <div>
                                                    @if (isLink(myWorld()->link_pay))
                                                        <a target="_blank" href="{{myWorld()->link_pay}}?amount={{$cost->costBreacks->first()->price}}" class="btn-sa-vl text-decoration-none my-f-11-i my-font-IYM-i mx-1"> <i class="bi bi-bank"></i> پرداخت </a>
                                                    @else
                                                        <button type="button" class="btn-sa-h btn-lg mx-2" @click="open_page_pay_bill('{{$cost->costBreacks->first()->price}}', '{{$cost->title}}', '{{myWorld()->link_pay}}')"> <i class="bi bi-receipt my-f-13-i" style="position: relative;top:2px"></i> قبض پرداخت  </button>
                                                    @endif
                                                    <button type="button" class="btn-sa-l btn-lg mx-2" @click="open_page_pk_pay_cost(cost.title, cost_breack.id)"> <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i>پرداخت کردم</button>
                                                </div>
                                            @endif

                                        @else

                                            <div >
                                                <span class="my-font-IYL my-f-10 bg-sa-5 p-1 rounded-1 shadow co-sa-3"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> عدم وجود لینک</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <span class="mx-1 my-font-IYM my-f-12 co-sa-1">میزان پرداخت : {{number_price($cost->costBreacks->first()->price)}}</span>
                                <span class="mx-1 my-font-IYM my-f-12 co-sa-1">وضعیت پرداخت : {{StatusCostBreack($cost->costBreacks->first()->status)}}</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1">  جمع کل هزینه :<span class="my-f-11 my-font-IYL" >{{number_price($cost->total_price)}}</span> <x-to></x-to> </span>
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1"> مهلت پرداختی : <span class="my-f-11 my-font-IYL" >{{jdate($cost->exp_date)->format('%d، %B  %Y')}} </span></span>
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYB my-f-12 co-sa-1">  نوع هزینه : {{$cost->category->name}}</span>
                    </div>

                </div>
            @endif



        @empty
            <x-none-data></x-none-data>
        @endforelse
    </x-base-page>

</x-base>

<x-page-alert>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">تصاویر مربوط به هزینه مورد نظر</p>
        <hr>
        <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill">
            <span class="d-flex justify-content-between align-items-center" dir="rtl">
                    <span class="my-font-IYM my-f-11 co-sa-4">تصویر قبض اصلی</span>
                    <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
            </span>
        </div>
        <div class="view-img-bill">
            <div class="d-flex justify-content-center align-items-center" v-if="img_bill != null">
                <img :src="'/storage/'+img_bill" style="max-height: 250px" alt="@{{img_bill}}">
            </div>
            <div v-else>
                <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">تصویر اپلود نشده است</div>
            </div>
        </div>



        <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill_pay">
            <span class="d-flex justify-content-between align-items-center" dir="rtl">
                <span class="my-font-IYM my-f-11 co-sa-4">تصویر رسید پرداخت</span>
                <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
            </span>
        </div>
        <div class="view-img-bill-pay">
            <div class="d-flex justify-content-center align-items-center" v-if="img_pay != null">
                <img :src="'/storage/'+img_pay" style="max-height: 350px" alt="@{{img_pay}}">
            </div>
            <div v-else>
                <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">تصویر اپلود نشده است</div>
            </div>
        </div>


    </div>

    <div class="new-cost-public-page-7 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلعات</div>
            <div class="loader my-4"></div>
        </div>

    </div>

    <div class="new-cost-public-page-8 page-open bg-white rounded-2 p-2">

        <p dir="rtl" class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">                خطا...!  </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> دریافت داده با خطا مواجه شده است</p>
            <button type="button" class="btn-sa-h btn-lg mx-2" @click="cls_pages">بستن</button>
        </div>

    </div>

    <div class="new-cost-public-page-12 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYM my-f-12" style="color: rgb(255, 0, 0)" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>لطفا موارد زیر را با دقت بخوانید سپس اقدادم به پرداخت کنید</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>بعد از وارد وارد کردن نام و شماره خود حتما در بخش توضیحات بنوسید "بابت هزینه @{{title_pay}} بوده است"</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>نام خود را حتما همان نام وارد شده در دیجیتال آپارتمان وارد کنید</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>شماره خود را حتما همان شماره وارد شده در دیجیتال آپارتمان وارد کنید</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>درصورت پرداخت موفق و ارسال پیام کسر از حساب ارسال شده لطفا روی دکمه پرداخت کردم هزینه مربوطه کلیک کنید تا مدیریت حسابداری یا مدیریت اصلی پرداخت شما را برسی و سپس تایید کند</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <a target="_blank" :href="'{{myWorld()->link_pay}}?amount='+price_pay" class="btn-sa-vl text-decoration-none my-f-11-i my-font-IYM-i mx-1"> بله حتما مینویسم  <i class="bi bi-check-lg"></i> </a>
        </div>

    </div>

    <div class="new-cost-public-page-13 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>درصورت موفق بودن پرداخت فقط این پیفام را تایید کنید در غیر این صورت مدیریت پرداختی شما را رد خواهد کرد پس از پرداخت موفق اطمینان حاصل نمایید</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vl btn-lg mx-2" @click="op_pay_request_cost()">مطعنم پرداخت  شده<i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>

    </div>

    <div class="chart">

        <chart-report :datas="data_report_data" :labels="data_report_label"></chart-report>

        <x-page-report>

            <x-slot:btn_chart>
                <button type="button" class="btn-sa-vl btn-lg mx-1" @click="view_report_chart">نمودار <i class="bi bi-graph-up my-f-13-i" style="position: relative;top:2px"></i> </button>
            </x-slot:btn_chart>

            <x-slot:click>
                @click='report_data("App\\Models\\Cost")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">میزان هزینه</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{formatNumber(data.total_price)}} <x-to></x-to> </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش هزینه ها بر اساس افراد">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-f-13 my-font-IYB print-tabel">نام هزینه</th>
                                    <th class="my-f-13 my-font-IYB print-tabel">تاریخ ثبت</th>
                                    <th class="my-f-13 my-font-IYB print-tabel">جمع کل</th>
                                    <th class="my-f-13 my-font-IYB print-tabel">کاربران</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <td class="my-f-12 my-font-IYL print-tabel">@{{data.title}}</td>
                                    <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(data.created_at)}}</td>
                                    <td class="my-f-12 my-font-IYL print-tabel">@{{number_price(data.total_price)}} <x-to></x-to></td>
                                    <td class="print-tabel">
                                        <table class="table table-sm table-borderless mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="my-f-11 my-font-IYB print-tabel">نام کاربر</th>
                                                    <th class="my-f-11 my-font-IYB print-tabel">میزان پرداختی <x-to></x-to> </th>
                                                    <th class="my-f-11 my-font-IYB print-tabel">وضعیت پرداخت</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(data2, index2) in data.cost_breacks">
                                                    <td class="my-f-10 my-font-IYL print-tabel">@{{data2.user.name}}</td>
                                                    <td class="my-f-10 my-font-IYL print-tabel">@{{number_price(data2.price)}} <x-to></x-to></td>
                                                    <td class="my-f-10 my-font-IYL print-tabel">
                                                        <span v-if="data2.status == 1">در حال برسی</span>
                                                        <span v-if="data2.status == 2">پرداخت شده</span>
                                                        <span v-if="data2.status == 3">رد شده</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </template>
                    <template #date>
                        {{dateFaNormal(Carbon\Carbon::now())}}
                    </template>
                    <template #time>
                        {{timeFa(time())}}
                    </template>
                </print-vue>
            </x-slot:btn_pdf>

            <x-slot:route_excel>
                {{route('panel.report.excel')}}
            </x-slot:route_excel>

        </x-page-report>

    </div>

    <div class="new-cost-public-page-22 shadow bo-sa-1 page-open page-open-sm bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">قبض پرداخت شما</p>
        <hr>
        <div class=" p-1">
            <div class="d-flex justify-content-center align-items-center ">
                <div class="bg-sa-4 rounded-2 shadow my-2 p-3 ">

                    <i class="bi bi-receipt co-sa-1" style="font-size: 35px"></i>
                </div>
            </div>
            <div>

                @if (checkNumberCart(myWorld()->link_pay))
                    <div class="d-flex justify-content-between align-items-center p-2 my-3 bg-sa-6 rounded-1">

                        <span class="my-f-11 co-sa-1 my-font-IYL">@{{price_cart}}</span>
                        <span class="my-f-12 co-sa-1 my-font-IYM">اطلاعات کارت</span>

                    </div>

                @else
                    <div class="d-flex justify-content-end align-items-center p-2 my-3 bg-sa-6 rounded-1" dir="rtl">

                        <span class="my-f-11 co-sa-1 my-font-IYM">لینک و شماره کارت وارد نشده درصورت نداشتن اطلاعات پرداخت با حسابدار یا مدیر اصلی در ارتباط باشید.</span>

                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center p-2 my-3 bg-sa-6 rounded-1">

                    <span class="my-f-11 co-sa-1 my-font-IYL">@{{title_pay}}</span>
                    <span class="my-f-12 co-sa-1 my-font-IYM">عنوان هزینه</span>

                </div>

                <div class="d-flex justify-content-between align-items-center p-2 my-3 bg-sa-6 rounded-1">

                    <span class="my-f-11 co-sa-1 my-font-IYL"> <x-to></x-to> @{{number_price(price_pay)}}</span>
                    <span class="my-f-12 co-sa-1 my-font-IYM">میزان هزینه</span>

                </div>

            </div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_one_to_private">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

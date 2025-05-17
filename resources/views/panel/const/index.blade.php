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


        <a href="{{route('panel.cost.index')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های عمومی
        </a>

        <a href="{{route('panel.cost.index_private')}}" class="my-f-15 co-sa-1  text-decoration-none my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های خصوصی
        </a>

    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7%DB%8C-%D8%B9%D9%85%D9%88%D9%85%DB%8C-%D9%88-%D8%AE%D8%B5%D9%88%D8%B5%DB%8C-%D9%88-%D9%BE%D8%B1%D8%AF%D8%A7%D8%AE%D8%AA%DB%8C-%D9%87%D8%A7" title="هزینه های عمومی" desc="تمام هزینه های عمومی ساختمان فعلی" icon="bi-cash-stack"></x-title-page>

    <x-btn-page>

        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
        <span @click="open_debt_user_page" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-search mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1">تاریخچه هزینه ساکنین</span>
        </span>
    </x-btn-page>

    <x-base-search>
        <x-form-search name="search_global_1" placeholder=" نام هزینه..." route="{{route('panel.cost.index')}}"></x-form-search>
        <x-form-search name="search_global_3" placeholder=" نام کاربر..." route="{{route('panel.cost.index')}}"></x-form-search>
    </x-base-search>

    <x-base-page >

        @forelse ($costs_public as $cost)
            <div class="bo-sa-2 bg-sa-3 p-2 my-3 rounded-1 my-hover">
                <div @click="open_cost_public_org('{{$cost->id}}')" class=" my-pointer  d-flex align-items-center">
                    <div>
                        <i class="bi bi-box-arrow-in-up-right bg-sa-4 rounded-1 p-1 co-sa-1 my-f-15"></i>
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                        @if ($cost->costBreacks->count() != 0)

                        <span class="my-font-IYL-i co-sa-1 bg-sa-6 n-s rounded-1 p-1 my-f-10-i mx-1 my-2">
                            @if ($cost->costBreacks->where('status', '!=', 2)->count() == 0)

                                هزینه بسته

                            @else

                                هزینه باز

                            @endif
                        </span>

                    @else

                        <span class="my-font-IYL-i co-sa-1 bg-sa-6 n-s rounded-1 p-1 my-f-10-i mx-1 my-2">
                            بدون کاربر
                        </span>

                    @endif
                        <span class="my-font-IYM bg-sa-4 rounded-1 p-1 n-s my-f-12 co-sa-1 mx-1">{{$cost->title}}</span>
                        <i class="bi bi-caret-left-fill co-sa-1 mx-1"></i>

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
        @empty
            <x-none-data></x-none-data>
        @endforelse
        <x-slot:page>
            {{$costs_public->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
    </x-base-page>

</x-base>

<x-page-alert>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">تصاویر مربوط به هزینه مورد نظر</p>
        <hr>
        <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill">
            <span class="d-flex justify-content-between align-items-center" dir="rtl">
                    <span class="my-font-IYM my-f-11 co-sa-4">تصویر اصلی</span>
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

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_page_oen">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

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

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYM my-f-12" style="color: rgb(255, 0, 0)" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>لطفا موارد زیر را با دقت بخوانید سپس اقدادم به پرداخت کنید</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>بعد از وارد وارد کردن نام و شماره خود حتما در بخش توضیحات بنوسید "بابت هزینه @{{title_pay}} بوده است"</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>نام خود را حتما همان نام وارد شده در دیجیتال آپارتمان وارد کنید</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>شماره خود را حتما همان شماره وارد شده در دیجیتال آپارتمان وارد کنید</p>
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>درصورت پرداخت موفق و ارسال پیام کسر از حساب ارسال شده لطفا روی دکمه پرداخت کردم هزینه مربوطه کلیک کنید تا مدیریت حسابداری یا مدیریت اصلی پرداخت شما را برسی و سپس تایید کند</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <a target="_blank" :href="'{{myWorld()->link_pay}}?amount='+price_pay+'0'" class="btn-sa-vl text-decoration-none my-f-11-i my-font-IYM-i mx-1"> بله حتما مینویسم  <i class="bi bi-check-lg"></i> </a>
        </div>

    </div>

    <div class="new-cost-public-page-13 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>درصورت موفق بودن پرداخت فقط این پیغام را تایید کنید در غیر این صورت مدیریت پرداختی شما را رد خواهد کرد پس از پرداخت موفق اطمینان حاصل نمایید</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vl btn-lg mx-2" @click="op_pay_request_cost()">مطعنم پرداخت  شده<i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>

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
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_one_to">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="chart">

        <chart-report :datas="data_report_data" :labels="data_report_label"></chart-report>

        <x-page-report>
            @if (is_acco())
                <x-slot:valAI>
                    <input type="hidden" value="cost" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            @endif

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

    <div class="new-cost-public-page-19 shadow bo-sa-1 page-open bg-white rounded-2 p-2 z-3">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">انتخاب کاربر
                                <x-play url="https://digiaparteman.ir/help/%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7%DB%8C-%D8%B9%D9%85%D9%88%D9%85%DB%8C-%D9%88-%D8%AE%D8%B5%D9%88%D8%B5%DB%8C-%D9%88-%D9%BE%D8%B1%D8%AF%D8%A7%D8%AE%D8%AA%DB%8C-%D9%87%D8%A7"></x-play>

        </p>
        <hr>
        <div class=" p-1 my-2">

            <select @change="get_debt_user" v-model="user_id_for_debt" name="user_id" class="input-sa text-center" style="background-color: rgba(0,0,0,0)" id="">
                <option value="0">انتخاب کاربر</option>
                @forelse (myUserWorld() as $user)
                    <option value="{{$user->id}}">{{$user->name}}</option>
                @empty
                    <option value="0">خطای رخ داده</option>
                @endforelse
            </select>

        </div>

        <div class="p-1 overflow-y-scroll" style="max-height: 250px" v-if="data_debt_user.length">

            <div class="my-2 d-flex justify-content-between align-items-center bo-sa-1 rounded-1 p-2" dir="rtl" v-for="(item, index) in data_debt_user" :key="index">
                <span class="p-1 rounded-1 bg-sa-6 co-sa-1 my-font-IYM my-f-10 ">@{{item.cost.title}}</span>
                <span v-if="item.status == 1" class="p-1 rounded-1 bg-sa-7 co-sa-1 my-font-IYM my-f-10 ">منتظر پرداخت</span>
                <span v-else-if="item.status == 2" class="p-1 rounded-1 bg-sa-6 co-sa-1 my-font-IYM my-f-10 ">پرداخت شده</span>
                <span v-else-if="item.status == 3" class="p-1 rounded-1 bg-sa-4 co-sa-1 my-font-IYM my-f-10 ">رد شده</span>
            </div>



        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2 mt-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    <div class="new-cost-public-page-21 shadow bo-sa-1 page-open bg-white rounded-2 p-2 z-3">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s">کاربران هزینه مورد نظر

                                            <x-play url="https://digiaparteman.ir/help/%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7%DB%8C-%D8%B9%D9%85%D9%88%D9%85%DB%8C-%D9%88-%D8%AE%D8%B5%D9%88%D8%B5%DB%8C-%D9%88-%D9%BE%D8%B1%D8%AF%D8%A7%D8%AE%D8%AA%DB%8C-%D9%87%D8%A7"></x-play>


        </p>
        <hr>

        <div class=" p-2 my-2 overflow-y-scroll" style="max-height: 350px;height: 350px;">


            <div v-for="(cost, index) in data_cost_user" :key="index">
                <div class="text-start p-1">
                    <div v-if="cost.img_cost != null || cost.img_pay != null">
                        <i  class="bi bi-images co-sa-1  my-pointer mx-1" @click="show_img_cost(cost.id)"></i>
                    </div>

                    <span v-if="status_print">

                        <print-vue :title="'پرینت هزینه'+ cost.title + 'اعلام شده ساختمان' + '{{myWorld()->name}}'">
                            <template #body>
                                <p class="my-f-12 my-font-IYM text-center p-2 bo-sa-2 rounded-2" dir="rtl">مشخصات هزینه</p>
                                <table class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                    <thead>
                                        <tr>
                                            <th class="my-f-13 my-font-IYB print-tabel">نام هزینه</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">مقدار هزینه کلی</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">تاریخ ثبت</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">مهلت پرداخت</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">نوع</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr >
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{cost.title}}</td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{number_price(cost.total_price)}} <x-to></x-to></td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(cost.created_at)}}</td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(cost.exp_date)}}</td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{cost.category.name}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                                <p class="my-f-12 my-font-IYM text-center p-2 bo-sa-2 rounded-2" dir="rtl">افراد انتخاب شده برای هزینه</p>
                                <table class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                    <thead>
                                        <tr>
                                            <th class="my-f-13 my-font-IYB print-tabel">نام</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">شماره همراه</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">میزان پرداختی <x-to></x-to></th>
                                            <th class="my-f-13 my-font-IYB print-tabel">وضعیت</th>
                                            <th class="my-f-13 my-font-IYB print-tabel">تاریخ ثبت</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="cost.hasOwnProperty('cost_breacks')">
                                        <tr v-for="(breack, index) in cost.cost_breacks" :key="index">
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{breack.user.name}}</td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{breack.user.mobile}}</td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{number_price(breack.price)}} <x-to></x-to></td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{statusCodeCost(breack.status)}}</td>
                                            <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(breack.created_at)}}</td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr >
                                            <td class="my-f-12 my-font-IYL print-tabel"></td>
                                            <td class="my-f-12 my-font-IYL print-tabel"></td>
                                            <td class="my-f-12 my-font-IYL print-tabel"><x-none-data></x-none-data></td>
                                            <td class="my-f-12 my-font-IYL print-tabel"></td>
                                            <td class="my-f-12 my-font-IYL print-tabel"></td>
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
                    </span>
                </div>

                <div v-for="(cost_breack, index) in cost.cost_breacks" :key="index">
                    <div v-if="'{{auth()->user()->id}}' == cost_breack.user.id">
                        <div class="p-2 rounded-2 bg-sa-4 bo-sa-1-2 mt-2">

                            <div dir="rtl" class="d-flex justify-content-between align-items-center ">

                                <div class="d-flex align-items-center">
                                    <i class="bi bi-play-circle mx-1 co-sa-1"></i>
                                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{cost_breack.user.name}}</span>
                                </div>

                                <div>
                                    @if (myWorld()->link_pay == null)

                                        <div >
                                            <span class="my-font-IYL my-f-10 bg-sa-5 p-1 rounded-1 shadow co-sa-3"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> عدم وجود لینک</span>
                                        </div>

                                    @else

                                        <div >
                                            <div v-if="cost_breack.status != 2">
                                                @if (isLink(myWorld()->link_pay))
                                                    <button type="button" class="btn-sa-vl btn-lg mx-2" @click="open_page_pay(cost_breack.price, cost.title)"> <i class="bi bi-bank my-f-13-i" style="position: relative;top:2px"></i> پرداخت  </button>
                                                @else
                                                    <button type="button" class="btn-sa-h btn-lg mx-2" @click="open_page_pay_bill(cost_breack.price, cost.title, '{{myWorld()->link_pay}}')"> <i class="bi bi-receipt my-f-13-i" style="position: relative;top:2px"></i> قبض پرداخت  </button>
                                                @endif
                                                <button type="button" class="btn-sa-l btn-lg mx-2" @click="open_page_pk_pay_cost(cost.title, cost_breack.id)"> <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i>پرداخت کردم</button>
                                            </div>
                                            <div v-else>
                                                <span class="bg-sa-5 rounded-1 mx-1 co-sa-3 p-2 my-font-IYM my-f-9 text-decoration-none">تایید شد</span>
                                                <span v-if="status_print">

                                                    <print-vue btn="چاپ رسید" :title="'رسید پرداختی کاربر' + cost_breack.user.mobile">
                                                        <template #body>
                                                            <p class="my-f-12 my-font-IYM text-center p-2 bo-sa-1-2 rounded-2" dir="rtl">مشخصات هزینه</p>
                                                            <table class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">نام هزینه</th>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">مقدار هزینه کلی</th>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">تاریخ ثبت</th>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">مهلت پرداخت</th>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">نوع</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr >
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{cost.title}}</td>
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{formatNumber(cost.total_price)}} <x-to></x-to></td>
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(cost.created_at)}}</td>
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(cost.exp_date)}}</td>
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{cost.category.name}}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <br>
                                                            <p class="my-f-12 my-font-IYM text-center p-2 bo-sa-1-2 rounded-2" dir="rtl">مشخصات پرداختی</p>
                                                            <table class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">میزان پرداختی <x-to></x-to></th>
                                                                        <th class="my-f-13 my-font-IYB print-tabel">تاریخ تایید</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr >
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{formatNumber(cost_breack.price)}} <x-to></x-to></td>
                                                                        <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(cost_breack.updated_at)}}</td>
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
                                                </span>
                                            </div>
                                        </div>
                                    @endif


                                </div>

                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <span class="mx-1 my-font-IYM my-f-12 co-sa-1">میزان پرداخت : @{{formatNumber(cost_breack.price)}} <x-to></x-to> </span>
                                <span class="mx-1 my-font-IYM my-f-12 co-sa-1">وضعیت پرداخت : @{{statusCodeCost(cost_breack.status)}}</span>
                            </div>
                            @if (myWorld()->link_pay != null)
                                @if (!isLink(myWorld()->link_pay))
                                    <div class="my-f-10 my-font-IYL text-js text-ju mt-3" style="color: red" dir="rtl">
                                        <i class="bi bi-exclamation-circle my-f-15 mx-3" style="position: relative;top:1px"></i>لینک پرداخت برای ساختمان شما ثبت نشده لطفا با موبایل خود با توجه به اطلاعاتی که با زدن دکمه "قبض پرداخت" پرداخت را انجام دهید سپس بعد از اطمینان از کسر شدن مقدار از حساب از دکمه "پرداخت کردم" استفاده کنید تا مدیر یا حسابدار پرداختی را برسی کنند و وضعیت پرداختی شما تغییر کند.
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div v-else>
                        <div class="p-2 rounded-2 bo-sa-5 mt-2">

                            <div dir="rtl" class="d-flex justify-content-between align-items-center ">

                                <div class="d-flex align-items-center">
                                    <i class="bi bi-stop-circle mx-1 co-sa-1"></i>
                                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{cost_breack.user.name}}</span>
                                </div>


                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <span class="mx-1 my-font-IYM my-f-12 co-sa-1">میزان پرداخت : @{{formatNumber(cost_breack.price)}} <x-to></x-to> </span>
                                <span class="mx-1 my-font-IYM my-f-12 co-sa-1">وضعیت پرداخت : @{{statusCodeCost(cost_breack.status)}}</span>
                            </div>
                        </div>
                    </div>
                </div>




            </div>

        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2 mt-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

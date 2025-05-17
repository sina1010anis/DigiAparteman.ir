@extends('panel.page')

@section('index')

<x-base>
    <x-title-page  url="https://digiaparteman.ir/help/%D9%82%D8%A8%D8%B6-%D9%87%D8%A7%DB%8C-%D8%B3%D8%A7%D8%AE%D8%AA%D9%85%D8%A7%D9%86" title="قبض های عمومی" desc="تمامی قبض های عمومی ساختمان" icon="bi-ticket-perforated"></x-title-page>
    <x-btn-page>
        <span class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-wallet2 mx-2 co-sa-1  my-f-15"></i>
            <a href="https://top.ir/bills" class="text-decoration-none my-font-IYL my-f-13  co-sa-1" target="_block" > پرداخت/استعلام</a>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
    </x-btn-page>

    <x-base-page-one>
        <div class="d-flex flex-wrap justify-content-center">

            @forelse (BillTypeAll() as $type_bill)
                <div class="p-2">

                    <div @click="open_page_show_bills('{{$type_bill->id}}')" class="box-bill-type bg-sa-4 mx-2 my-pointer  d-flex align-items-center flex-column justify-content-center rounded-1 p-2">
                        <i class="bi {{$type_bill->icon}} co-sa-1" style="font-size: 55px"></i>
                        <span class="my-font-IYL my-f-15 co-sa-1"> {{$type_bill->name}}</span>
                    </div>

                </div>
            @empty
                <x-none-data></x-none-data>
            @endforelse

        </div>
    </x-base-page-one>
</x-base>

<x-page-alert>
    <div class="new-cost-public-page-3 shadow bo-sa-1 page-open bg-white rounded-2 p-2 z-10">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">تصاویر مربوط به قبض مورد نظر</p>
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


        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_img_bill">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>



    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2 z-50">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلعات</div>
            <div class="loader my-4"></div>
        </div>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2 z-50">

        <p dir="rtl" class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                خطا...!  </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> دریافت داده با خطا مواجه شده است</p>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2 z-3">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 my-2 text-center co-sa-1">نمایش قبوض ساختمان</p>
        <hr>
        <div v-if="data_bill.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 350px;min-height: auto">
            <div v-for="(bill, index) in data_bill" :key="index" class="w-100 p-2 my-2 bo-sa-1 rounded-1">

                <div @click="open_bill_desc(bill.id)" class="d-flex justify-content-between align-items-center my-pointer">
                    <i class="bi bi-arrow-down-up p-1 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                    <span class="p-1 bg-sa-4 rounded-1 my-font-IYM my-f-11 co-sa-1 mx-1 ">@{{bill.title}}</span>
                    <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                </div>
                <div dir="rtl" style="display: none" :id="'bill_desc_menu_'+bill.id" class="bill-desc-show">
                    <div class="mt-3 d-flex">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            شناسه پرداخت:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{bill.code_pay}}
                        </p>
                    </div>
                    <div class="mt-3 d-flex">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            شناسه اشتراک:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{bill.code_sharing}}
                        </p>
                    </div>
                    <div class="mt-3 d-flex">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            هزینه قبض :
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{number_price(bill.price)}} <x-to></x-to>
                        </p>
                    </div>
                    <div class="mt-3 d-flex">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                             وضعیت پرداخت :
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{bill.status}}
                        </p>
                    </div>
                    <i class="bi bi-images my-pointer co-sa-1" @click="show_img_bill(bill.id)"></i>
                </div>

            </div>
        </div>
        <div v-else>
            <x-none-data ></x-none-data>
        </div>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="chart">

        <chart-report :datas="data_report_data" :labels="data_report_label"></chart-report>

        <x-page-report >
            @if (is_bill())
                <x-slot:valAI>
                    <input type="hidden" value="bill" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            @endif
            <x-slot:btn_chart>
            <button type="button" class="btn-sa-vl btn-lg mx-1" @click="view_report_chart_all">نمودار <i class="bi bi-graph-up my-f-13-i" style="position: relative;top:2px"></i> </button>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all("App\\Models\\Bill")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> شناسه اشتراک  </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> شناسه پرداخت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> هزینه قبض </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.code_sharing}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.code_pay}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{number_price(data.price)}} <x-to></x-to></th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش قبوض بر اساس تاریخ ساخت">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> شناسه اشتراک  </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> شناسه پرداخت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> هزینه قبض </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.code_sharing}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.code_pay}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{number_price(data.price)}} <x-to></x-to></th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterBill'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

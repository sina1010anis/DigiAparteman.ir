@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>


        <a href="{{route('panel.cost.payments')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            پرداختی ها
        </a>



    </x-base-bare>

    <x-title-page url="https://www.aparat.com/v/eyux2sr?startTime=567" title="درخواست های پرداختی من" desc="نمایش تمام درخواست های برسی پرداختی های انجام شده توسط مدیریت حسابداری یا مدیریت اصلی" icon="bi-list-check"></x-title-page>
    <x-base-search>
        <x-form-search name="search_global" placeholder=" جستوجو بر اساس توضیحات ..." route="{{route('panel.cost.payments')}}"></x-form-search>
    </x-base-search>
    <x-btn-page>

        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1"> گزارش </span>
        </span>
    </x-btn-page>
    <x-base-page>
        <x-slot:page>
            {{$payments->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <table dir="rtl" class="table table-hover mt-2 ">
        <thead style="background-color: rgb(165, 165, 165)">
            <tr >
            <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
            <th class="my-font-IYL my-f-12 co-sa-1">توضیحات</th>
            <th class="my-font-IYL my-f-12 co-sa-1">وضعیت</th>
            <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $pay)
                <tr>
                    <th class="my-f-9 my-font-IYM co-sa-2" scope="row">{{$loop->index+1}}</th>
                    <td class="my-f-9 my-font-IYM co-sa-2 table-def">{{$pay->desc}}</td>
                    <td class="my-f-9 my-font-IYM co-sa-2">
                        @if ($pay->status == 'برسی شد')
                            <span class="bg-sa-6 co-sa-1 p-1 rounded-1">

                                {{$pay->status}}
                            </span>

                        @endauth

                        @if ($pay->status == 'برسی نشده')
                            <span class="bg-sa-7 co-sa-1 p-1 rounded-1">

                                {{$pay->status}}
                            </span>
                        @endif

                    </td>
                    <td dir="rtl" class="my-f-10 my-font-IYL co-sa-2">{{dateFa($pay->created_at)}}</td>
                </tr>
            @empty
                <tr>
                    <th>

                    </th>
                    <td></td>
                    <td>
                        <x-none-data></x-none-data>

                    </td>
                    <td></td>

                </tr>
            @endforelse
        </tbody>


        </table>
    </x-base-page>

</x-base>

<x-page-alert>

    <div class="chart">

        <x-page-report >

            <x-slot:btn_chart>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all_payment("App\\Models\\PaymentConst")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> کاربر </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> برای هزینه </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> میزان تعین شده پرداختی </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.user.name}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(!data.cost_breack.cost.title) ? data.cost_breack.cost.title : 'داده وارد نشده'}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(!data.cost_breack.price) ? number_price(data.cost_breack.price) : 'داده وارد نشده'}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش درخواست های پرداختی بر اساس تاریخ ساخت">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> کاربر </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> برای هزینه </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> میزان تعین شده پرداختی </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.user.name}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(!data.cost_breack.cost.title) ? data.cost_breack.cost.title : 'داده وارد نشده'}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(!data.cost_breack.price) ? number_price(data.cost_breack.price) : 'داده وارد نشده'}}</th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterPayment'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">جزئیات درخواست هزینه</p>
        <hr>
        <div v-if="data_det_cost_request_error == null">
            <div v-if="data_det_cost_request != null">

                <div dir="rtl" class="d-flex justify-content-between bg-sa-4 bo-sa-1 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1">موضوع هزینه</span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{data_det_cost_request.title}}</span>
                </div>
                <div dir="rtl" class="d-flex justify-content-between bg-sa-4 bo-sa-1 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1">علت هزینه </span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{data_det_cost_request.elt}}</span>
                </div>
                <div dir="rtl" class="bg-sa-4 p-2 rounded-2 my-2 bo-sa-1" >
                    <span class="my-f-11 my-font-IYM co-sa-1"> توضیحات </span>
                    <div class="my-f-10 my-font-IYL co-sa-2 p-2 overflow-y-scroll "  style="max-width: 100%;max-height: 150px;word-wrap: break-word;line-height: 17px">
                        @{{data_det_cost_request.desc}}
                    </div>
                </div>
                <div dir="rtl" class="d-flex justify-content-between bo-sa-1 bg-sa-4 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1"> حدود هزینه اعلام شده </span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{formatNumber(data_det_cost_request.price)}}</span>

                </div>
                <div dir="rtl" class="d-flex justify-content-between bo-sa-1 bg-sa-4 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1"> حدود زمان اعلام شده </span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{data_det_cost_request.time}}</span>
                </div>
                <div class="d-flex justify-content-center align-items-center">

                    <button type="button" class="btn-sa-h btn-lg mx-2" @click="cls_pages">بستن</button>
                </div>


            </div>
        </div>
        <p v-else>
            @{{data_det_cost_request_error}}

        </p>

    </div>
</x-page-alert>
@endsection

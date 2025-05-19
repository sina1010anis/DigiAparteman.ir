@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>


        <a href="{{route('panel.factors.index')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            فاکتور های پرداختی
        </a>



    </x-base-bare>

    <x-title-page url="https://www.aparat.com/v/mwut63l?startTime=844" title="فاکتور های ما" desc="نمایش تمام فاکتور های ساختمان شما" icon="bi-credit-card-2-back"></x-title-page>
    <x-base-search>
        <x-form-search name="search_global" placeholder=" جستوجو بر اساس کد ارسال درگاه ..." route="{{route('panel.factors.index')}}"></x-form-search>
    </x-base-search>
    <x-btn-page>

        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1"> گزارش </span>
        </span>
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
    </x-btn-page>
    <x-base-page>
        <x-slot:page>
            {{$factors->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <table dir="rtl" class="table table-hover mt-2 table-def">
            <thead style="background-color: rgb(165, 165, 165)">
                <tr >
                <th class="my-font-IYM my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYM my-f-12 co-sa-1">مبلغ فاکتور</th>
                <th class="my-font-IYM my-f-12 co-sa-1">کد ارسال درگاه</th>
                <th class="my-font-IYM my-f-12 co-sa-1">کد تایید درگاه</th>
                <th class="my-font-IYM my-f-12 co-sa-1"> تاریخ ثبت</th>
                <th v-if="status_print" class="my-font-IYM my-f-12 co-sa-1">چاپ فاکتور</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($factors as $factor)
                    <tr>
                        <th class="my-f-12 my-font-IYM " scope="row">{{$loop->index+1}}</th>
                        <td class="my-f-10 my-font-IYM ">{{number_price($factor->price)}} <x-to></x-to></td>
                        <td class="my-f-11 my-font-IYM ">{{$factor->code_befor_pay}}</td>
                        <td class="my-f-10 my-font-IYM ">{!!($factor->code_after_pay) ? '<span class="p-1 bg-sa-4 rounded-1 co-sa-1">'.$factor->code_after_pay.'</span>' : '<span class="p-1 bg-sa-6 rounded-1 co-sa-1"> ناموفق</span>'!!}</td>
                        <td dir="rtl" class="my-f-10 my-font-IYL ">{{dateFa($factor->created_at)}}</td>
                        <td v-if="status_print" dir="rtl" class="my-f-10 my-font-IYL co-sa-2">
                            <print-vue title="چاپ فاکتور تاریخ {{dateFaNormal($factor->created_at)}}">
                                <template #body>
                                    <table dir="rtl" class="table table-hover mt-2">
                                        <thead style="background-color: rgb(165, 165, 165)">
                                            <tr >
                                            <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                                            <th class="my-font-IYL my-f-12 co-sa-1">مبلغ فاکتور</th>
                                            <th class="my-font-IYL my-f-12 co-sa-1">کد ارسال درگاه</th>
                                            <th class="my-font-IYL my-f-12 co-sa-1">کد تایید درگاه</th>
                                            <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>
                                            </tr>
                                        </thead>
                                        <tr>
                                            <th class="my-f-9 my-font-IYM co-sa-2" scope="row">{{$loop->index+1}}</th>
                                            <td class="my-f-9 my-font-IYM co-sa-2">{{number_price($factor->price)}} <x-to></x-to></td>
                                            <td class="my-f-9 my-font-IYM co-sa-2">{{$factor->code_befor_pay}}</td>
                                            <td class="my-f-9 my-font-IYM co-sa-2">{!!($factor->code_after_pay) ? '<span class="p-1 bg-sa-4 rounded-1 co-sa-1">'.$factor->code_after_pay.'</span>' : '<span class="p-1 bg-sa-6 rounded-1 co-sa-1">پرداخت ناموفق</span>'!!}</td>
                                            <td dir="rtl" class="my-f-10 my-font-IYL co-sa-2">{{dateFa($factor->created_at)}}</td>

                                        </tr>

                                    </table>
                                </template>
                                <template #date>
                                    {{dateFaNormal(Carbon\Carbon::now())}}
                                </template>
                                <template #time>
                                    {{timeFa(time())}}
                                </template>
                            </print-vue>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td>

                        </td>
                        <td></td>
                        <td>
                            <x-none-data></x-none-data>

                        </td>
                        <td></td>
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
                @if (is_admin_org())
                    <x-slot:valAI>
                        <input type="hidden" value="factor" id="model_ai_input">
                        <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                    </x-slot:valAI>
                @endif
            <x-slot:btn_chart>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all_factor("App\\Models\\Factor")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">مبلغ فاکتور</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">کد ارسال درگاه</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">کد تایید درگاه</th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{number_price(data.price)}} <x-to></x-to></th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.code_befor_pay}}</th>

                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">
                                <span class="p-1 bg-sa-4 rounded-1 co-sa-1" v-if="data.code_after_pay">@{{data.code_after_pay}}</span>
                                <span class="p-1 bg-sa-6 rounded-1 co-sa-1" v-else>ناموفق</span>
                            </th>

                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش فاکتور های پرداخت شده نرم افزار دیجیتال آپارتمان">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">مبلغ فاکتور</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">کد ارسال درگاه</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">کد تایید درگاه</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{number_price(data.price)}} <x-to></x-to></th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.code_befor_pay}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">
                                        <span class="p-1 bg-sa-4 rounded-1 co-sa-1" v-if="data.code_after_pay">@{{data.code_after_pay}}</span>
                                        <span class="p-1 bg-sa-6 rounded-1 co-sa-1" v-else>پرداخت ناموفق</span>
                                    </th>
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
                {{route('panel.report.factors', ['filter' => 'App\\Repo\\FilterData\\Factor'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
    {{-- <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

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

    </div> --}}
</x-page-alert>

@endsection

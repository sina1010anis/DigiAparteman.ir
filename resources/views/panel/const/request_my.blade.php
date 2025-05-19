@extends('panel.page')

@section('index')


<x-base>

    <x-title-page url="https://www.aparat.com/v/ock4n4f?startTime=192" title="درخواست های شما" desc="نمایش تمام درخواست های شما" icon="bi-card-checklist"></x-title-page>

    <x-btn-page>
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
    </x-btn-page>

    <x-base-page-one>
        <x-slot:page>
            {{$requests->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <table dir="rtl" class="table table-hover mt-2">
        <thead style="background-color: rgb(165, 165, 165)">
            <tr >
            <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
            <th class="my-font-IYL my-f-12 co-sa-1">شناسه</th>
            <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>
            <th class="my-font-IYL my-f-12 co-sa-1">وضعیت کلی</th>
            <th class="my-font-IYL my-f-12 co-sa-1">جزئیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $request)
                <tr>
                    <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                    <td class="my-f-10 my-font-IYL co-sa-2">{{$request->code}}</td>
                    <td class="my-f-10 my-font-IYL co-sa-2">{{jdate($request->created_at)->format('%d، %B  %Y')}}</td>
                    <td class="my-f-10 my-font-IYL co-sa-2">{!!StatusCostRequestForTabel($request->status)!!}<span class="badge text-bg-primary mx-2">{{$request->follow}}</span></td>
                    <td @click="open_det_cost_request('{{$request->id}}')" class="my-f-10 my-font-IYL co-sa-2">

                        <button class="btn-sa-vl mx-1"><i class="bi bi-search my-f-11"></i></button>
                        <span v-if="status_print">
                            <print-vue title=" درخواست هزینه توسط کاربر :‌ {{auth()->user()->name}}، برای ساختمان {{myWorld()->name}}">
                                <template #body>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">کد درخواست </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->code}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">موضوع </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->title}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">علت </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->elt}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">توضیحات </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->desc}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">مقدار هزینه پیشبینی شده </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{number_price($request->price)}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end"> زمان پیشبینی شده </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->time}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end"> نوع هزینه درخواست شده </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->category->name}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end"> وضعیت </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->status}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end"> سمت </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$request->follow}}
                                        </div>

                                    </div>


                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end"> ناریخ ثبت </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{dateFaNormal($request->created_at)}}
                                        </div>

                                    </div>
                                </template>
                                <template #date>
                                    {{dateFaNormal(Carbon\Carbon::now())}}
                                </template>
                                <template #time>
                                    {{timeFa(time())}}
                                </template>
                            </print-vue>
                        </span>

                    </td>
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
                    <td></td>

                </tr>
            @endforelse
        </tbody>


        </table>
    </x-base-page-one>
</x-base>

<div class="w-100 h-100 box-hiden" @click="cls_pages"></div>
<div class="new-cost-public">
    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">جزئیات درخواست هزینه</p>
        <hr>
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
        <p v-else>
            @{{data_det_cost_request_error}}

        </p>

    </div>
</div>

<x-page-alert>
    <div class="chart">

        <chart-report :datas="data_report_data" :labels="data_report_label"></chart-report>

        <x-page-report >
            <x-slot:valAI>
                <input type="hidden" value="costRequest" id="model_ai_input">
                <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
            </x-slot:valAI>
            <x-slot:btn_chart>
            <button type="button" class="btn-sa-vl btn-lg mx-1" @click="view_report_chart_all_user">نمودار <i class="bi bi-graph-up my-f-13-i" style="position: relative;top:2px"></i> </button>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all_user("App\\Models\\CostRequest")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> هزینه پیشبینی شده </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> سمت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> تعداد موافق </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> تعداد مخالف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{number_price(data.price)}} <x-to></x-to></th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.follow}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.yes_vote}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.no_vote}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش قبوض بر اساس تاریخ ساخت">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> هزینه پیشبینی شده </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> سمت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> تعداد موافق </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> تعداد مخالف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{number_price(data.price)}} <x-to></x-to></th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.follow}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.yes_vote}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.no_vote}}</th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterCostRequest'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
</x-page-alert>

@endsection

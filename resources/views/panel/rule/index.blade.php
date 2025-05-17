@extends('panel.page')

@section('index')

<x-base>

    <x-base-bare>


        <a href="{{route('panel.cost.payments')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            قوانین ساختمان
        </a>



    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%D9%85%D8%B9%D8%B1%D9%81%DB%8C-%D8%A8%D8%AE%D8%B4-%D9%82%D9%88%D8%A7%D9%86%DB%8C%D9%86-%D8%B4%D8%AE%D8%B5%DB%8C-%D9%88-%D8%B9%D9%85%D9%88%D9%85%DB%8C" title="قوانین مدیریت" desc="قوانین ثبت شده توسط مدیریت ساختمان" icon="bi-file-ruled"></x-title-page>

    <x-base-search>
        <x-form-search name="search_global" placeholder="  جستوجو بر اساس نام قانون..." route="{{route('panel.rule.index')}}"></x-form-search>
    </x-base-search>

    <x-btn-page>
        @if (is_admin_org())
            <span @click="open_new_rule" class="w-100 my-1 bo-sa-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-file-earmark-ruled mx-2 co-sa-1  my-f-15"></i>
                <span   class="my-font-IYL my-f-13  co-sa-1 ">ایجاد قانون</span>
            </span>
        @endif
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
    </x-btn-page>

    <x-base-page>
        <x-slot:page>
            {{$rules->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($rules as $rule)
            <div class="p-2 my-2 ">
                <div dir="rtl" @click="open_menu_bill('{{$rule->id}}')" class="w-100 p-2 my-pointer d-flex justify-content-between rounded-2 shadow bo-sa-1 align-items-center bg-sa-3 my-hover">
                    <i class="bi bi-caret-left-fill co-sa-1"></i>

                    <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1 n-s bg-sa-4 p-1 rounded-1">  {{$rule->title}}</span>
                    <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1 n-s bg-sa-6 p-1 rounded-1">  {{$rule->code}}</span>
                    <span v-if="status_print">
                        <print-vue title="چاپ قانون {{$rule->name}}، ساختمان {{myWorld()->name}}">
                            <template #body>
                                <div class="d-flex justify-content-center">

                                    @if ($rule->img)

                                        <img loading="lazy" src="/storage/{{$rule->img}}" style="width: 100%;max-width: 550px;" alt="{{$rule->code}}">

                                    @endif
                                </div>
                                <p dir="rtl" class="my-font-IYM my-f-13">قانون : {{$rule->title}} با کد {{$rule->code}}</p>
                                <div dir="rtl" >
                                    @forelse ($rule->subRules as $s_rule)
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-11 p-2 bo-sa-1 rounded-1">
                                            {{$s_rule->body}}
                                        </div>
                                    @empty

                                    @endforelse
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
                    <i class="bi bi-arrow-down-up mr-auto bg-sa-4 co-sa-1 rounded-1 p-1 my-f-14"></i>
                </div>

                <div id="menu_bill_{{$rule->id}}" class="box-menu-bill">
                    <div class="w-100 p-2 bo-sa-1 rounded-2 mt-2">
                        <div class="d-flex justify-content-center align-items-center">
                            @if ($rule->img != null)
                                <img loading="lazy" src="/storage/{{$rule->img}}" style="width: 100%;max-width: 550px;" alt="{{$rule->code}}">
                            @else
                                <x-none-data class="my-2"></x-none-data>
                            @endif
                        </div>
                        <div dir="rtl" >
                            <ul class="m-0 p-0">
                                @forelse ($rule->subRules as $s_rule)
                                    <li class="my-font-IYL my-f-13 co-sa-1 my-3 text-center bg-sa-2 bo-sa-5 co-sa-3 p-2 rounded-2 " style="line-height: 25px" dir="rtl">
                                        {!!$s_rule->body!!}
                                        @if (is_admin_org())
                                            <br>
                                            <a class="btn-sa-vvl mx-2 text-decoration-none my-f-11 my-pointer" @click="get_body_and_page({{$s_rule->id}})"> <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> ویرایش </a>

                                            <a class="btn-sa-vl mx-2 text-decoration-none my-f-12 my-pointer" href="{{route('panel.admin.delete.sub.rule', ['id' => $s_rule->id])}}"> <i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> حذف </a>

                                        @endif
                                    </li>
                                @empty
                                    <x-none-data></x-none-data>
                                @endforelse
                            </ul>
                        </div>
                        @if (is_admin_org())
                            <div dir="rtl" class="my-2 bg-sa-6 shadow rounded-2 co-sa-3 p-2 d-flex  align-items-center">
                                <span class="my-font-IYM my-f-11 co-sa-1 ml-auto">دسترسی های مدیریت</span>
                                <a class="btn-sa-h mx-2 text-decoration-none my-f-12 my-pointer text-center" @click="open_delete_page('{{$rule->id}}')">  حذف <i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> </a>
                                <a class="btn-sa-vvl mx-2 text-decoration-none my-f-12 my-pointer text-center" @click="open_edit_page_rule('{{$rule->id}}')">  ایجاد زیر قانون <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </a>

                            </div>
                        @endif
                    </div>


                </div>


            </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse
    </x-base-page>

</x-base>

<x-page-alert>
    @if (is_admin_org())

        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">                حذف داده های قوانین</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف این مورد همه قوانین وارد شده برای این دسته حذف خواهد شد</p>
                <form action="{{route('panel.admin.delete.rule')}}" method="POST">
                    @csrf
                    <input type="hidden" name="rule_id" :value="rule_id">
                    <button type="submit" class="btn-sa-vl btn-lg mx-2" >  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ایجاد قانون جدید
                        <x-play url="https://www.aparat.com/v/ozdt115?playlist=16238580&startTime=124"></x-play>

            </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <form id="uploadForm1" class="upload-form"  action="{{route('panel.admin.new.rule.one')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 mx-1">
                        <label for="title" class="label-sa">موضوع</label>
                        <input type="text" name="title" class="input-sa my-f-13-i" id="title">
                        @error('title')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    {{-- <x-file-input name="img" class="mx-2"  title="برای اپلود بنر در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید" prosId="progressContainer1" lineId="progressCircle1" textId="progressText1"  id="fileInput1"></x-file-input>
                    @error('img')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror --}}

                    <div>

                        <x-file-input name="img" class="mx-2" title="برای اپلود تصویر هزینه این را کلیک یا درگ کنید"></x-file-input>
                        @error('img')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>


                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ایجاد زیر قانون جدید
                <x-play  url="https://www.aparat.com/v/ozdt115?playlist=16238580&startTime=124"></x-play>

            </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                    <div class="mb-3 mx-1">
                        <label for="body" class="label-sa">متن قانون</label>
                        <textarea type="text" v-model="sub_rule_text" dir="rtl" name="body" class="textarea-sa bo-sa-5-2 rounded-2 my-font-IYL my-f-12" id="body"></textarea>
                        <p  dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">@{{txt_error}}</p>
                        <p  dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: green">@{{txt_pass}}</p>
                        <div v-if="load_status" dir="rtl" class="d-flex align-items-center">
                            <div class="spinner-border text-secondary  spinner-border-sm" role="status">
                                <span class="sr-only">لطفا صبر کنید...</span>
                            </div>
                            <span style="top: 2px;position: relative;" class="mx-2 my-font-IYL my-f-11">لطفا صبر کنید...</span>
                        </div>

                    </div>

                    <button type="button" class="btn-sa-vl btn-lg mx-2" @click="new_sub_rule">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ویرایش زیر قانون </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                    <div class="mb-3 mx-1">
                        <label for="body" class="label-sa">متن قانون</label>
                        <textarea type="text" v-model="sub_rule_text" dir="rtl" name="body" class="textarea-sa bo-sa-5-2 rounded-2 my-font-IYL my-f-12" id="body"></textarea>
                        <p  dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">@{{txt_error}}</p>
                        <p  dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: green">@{{txt_pass}}</p>
                        <div v-if="load_status" dir="rtl" class="d-flex align-items-center">
                            <div class="spinner-border text-secondary  spinner-border-sm" role="status">
                                <span class="sr-only">لطفا صبر کنید...</span>
                            </div>
                            <span style="top: 2px;position: relative;" class="mx-2 my-font-IYL my-f-11">لطفا صبر کنید...</span>
                        </div>
                    </div>

                    <button type="button" class="btn-sa-vl btn-lg mx-2" @click="edit_sub_rule">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

    @endif

    <div class="chart">

        <chart-report :datas="data_report_data" :labels="data_report_label"></chart-report>

        <x-page-report >

            @if (is_admin_org())
                <x-slot:valAI>
                    <input type="hidden" value="rule" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            @endif
            <x-slot:btn_chart></x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all("App\\Models\\Rule")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}} <x-to></x-to> </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش قوانین بر اساس موضوع">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-f-13 my-font-IYB print-tabel">ردیف</th>
                                    <th class="my-f-13 my-font-IYB print-tabel">موضوع قانون </th>
                                    <th class="my-f-13 my-font-IYB print-tabel">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <td class="my-f-12 my-font-IYL print-tabel">@{{index+1}}</td>
                                    <td class="my-f-12 my-font-IYL print-tabel">@{{data.title}}</td>
                                    <td class="my-f-12 my-font-IYL print-tabel">@{{dateFa(data.created_at)}}</td>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterRule'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

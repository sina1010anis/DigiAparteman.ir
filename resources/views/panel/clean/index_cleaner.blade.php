@extends('panel.page')

@section('index')

<x-base>

    <x-base-bare>


        <a href="{{route('panel.clean.index')}}" class="my-f-15 co-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            درخواست های متصدی

        </a>

        <a href="{{route('panel.clean.index_clear')}}" class="my-f-15 co-sa-3 bg-sa-1   text-decoration-none my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            درخواست نظافت

        </a>

    </x-base-bare>

    <x-title-page  url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D9%86%D8%B8%D8%A7%D9%81%D8%AA" title="درخواست های نظافت" desc="درخواست های نظافت ساختمان شما قبل از اجرای هزینه" icon="bi-journal" ></x-title-page>

    <x-btn-page>
        <span @click="open_page_new_clean_request" class="w-100 my-1 w-100 h-100 bg-sa-4 p-1 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-plus-lg mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" target="_block" >درخواست نظافت</button>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1"> گزارش درخواست نظافتی </span>
        </span>
    </x-btn-page>

    <x-base-search>
        <x-form-search name="search_global" placeholder=" جستوجو درخواست بر  اساس موضوع..." route="{{route('panel.clean.index_clear')}}"></x-form-search>
    </x-base-search>

    <x-base-page>
        <x-slot:page>
            {{$cleans->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($cleans as $clean)

        <div class="p-2 bo-sa-1 rounded-1 my-3">

            <div class="d-flex justify-content-between align-items-center my-pointer" @click="open_list_cleans('{{$clean->id}}')">
                <span>
                    <i class="bi bi-arrow-down-up my-f-12 co-sa-1 bg-sa-4 rounded-1 p-1"></i>
                </span>

                <span class="d-flex justify-content-center align-items-center">
                    <span dir="rtl" class="my-f-10 mx-1 co-sa-1 my-font-IYL bg-sa-6 p-1 rounded-1">{{$clean->status}}</span>
                    <span dir="rtl" class="my-f-11 mx-1 co-sa-1 my-font-IYM bg-sa-4 p-1 rounded-1">{{$clean->title}}</span>
                    <i class="bi bi-caret-left-fill my-f-14 co-sa-1"></i>
                </span>


            </div>

            <div id="menu_list_cleans_{{$clean->id}}" class="menu-cleans" style="display: none">

                <div dir="rtl">
                    <p class="mt-3 mb-1 my-font-IYL co-sa-1 my-f-12">
                        <i class="bi bi-arrow-down bg-sa-6 p-1 rounded-1" style="  transform: rotateX(150deg);"></i>
                        توضیحات
                    </p>
                    <p dir="rtl" class="mt-2 mb-3 my-font-IYL co-sa-1 me-2 my-f-12 text-js">
                        {{$clean->desc}}
                    </p>
                </div>


                <div class="d-flex justify-content-between align-items-center my-2">
                    <span class="p-2 rounded-1 shadow  bg-sa-6 co-sa-1 my-font-IYM my-f-10 align-items-center d-flex flex-column">
                        <span>تاریخ ثبت</span>
                         ‌<span dir="rtl" class="my-font-IYL">{{dateFa($clean->created_at)}}</span>
                    </span>
                    <span class="p-2 rounded-1  shadow bg-sa-6 co-sa-1 my-font-IYM my-f-10 align-items-center d-flex flex-column">
                        <span>هزینه پیشبینی شده</span>
                        ‌<span class="my-font-IYL">{{number_price($clean->price)}} <x-to></x-to> </span>
                    </span>

                </div>
                @if (CheckYouAdminClean())
                    <div class="d-flex flex-wrap">
                        <span class="d-flex  flex-wrap">
                            @if ($clean->status == 'تایید')
                                <button @click="send_for_acco('{{$clean->id}}')" class="btn-sa-l mx-1 my-1">ارسال به حسابدار <i class="bi bi-send my-f-12"></i> </button>
                                <button @click="send_for_admin('{{$clean->id}}')" class="btn-sa-l mx-1 my-1">ارسال به مدیریت <i class="bi bi-send my-f-12"></i> </button>
                            @endif
                            <button class="btn-sa-vl mx-1 my-1" @click="open_edit_cleaner('{{$clean->id}}')">  ویرایش <i class="bi bi-pen my-f-12"></i> </button>
                            <button class="btn-sa-vvl mx-1 my-1" @click="open_delete_cleaner('{{$clean->id}}')">حذف <i class="bi bi-trash3 my-f-12"></i> </button>
                        </span>
                    </div>
                @endif
            </div>




        </div>
        @empty
            <x-none-data></x-none-data>

        @endforelse
    </x-base-page>

</x-base>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلاعات</div>
            <div class="loader my-4"></div>
        </div>
    </div>


    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال انجام عملیات</div>
            <div class="loader my-4"></div>
        </div>
    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> عملیات حذف داده با خطا مواجه شده است</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">عملیات موفقیت امیز </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: green"><i class="bi bi-check2-circle mx-1 my-f-15-i"></i> عملیات حذف داده با موفقیت انجام شد</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">حذف داده درخواست نطافتی</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از حذف این مورد اطمینان دارید؟</p>
            <button @click="delete_cleaner" type="button" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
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
    @if (CheckYouAdminClean())
        <div class="new-cost-public-page-8 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش درخواست کاربران برای نظافت</p>
            <hr>

            <form :action="'/panel/clean/admin/edit/'+id_user_search" method="POST">
                @csrf
                <div class="me-1">
                    <label for="title_cost_public" class="label-sa">موضوع درخواست</label>
                    <input type="text" name="title" v-model="title_clean" class="input-sa my-f-13-i" placeholder="تمیز بودن کفش..." id="title_cost_public">
                </div>

                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
                <div class="me-1">
                    <label for="desc_cost_public" class="label-sa">توضیحات درخواست</label>
                    <textarea dir="rtl" type="text" name="desc" v-model="desc_clean" class=" text-end textarea-sa my-f-13-i" placeholder="لطفا قبل از ورود به ساختمان ..." id="desc_cost_public"></textarea>
                </div>
                @error('desc')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
                <div class="me-1">
                    <label for="price_cost_public" class="label-sa">هزینه میزان <x-to></x-to></label>
                    <input type="text" name="price" v-model="price_clean" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="500,000" id="price_cost_public">
                </div>
                @error('price')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
                <div class="me-1">
                    <label for="status_cost_public" class="label-sa my-1">وضعیت فعلی درخواست : <span class="p-1 rounded-1 bg-sa-6 ">@{{status_clean}}</span></label>
                    <select class="select-sa" name="status" id="status_cost_public">
                            <option value="عدم تایید" v-if="status_clean == 'عدم تایید'" selected>عدم تایید</option>
                            <option value="عدم تایید" v-else>عدم تایید</option>
                            <option value="تایید" v-if="status_clean == 'تایید'" selected> تایید</option>
                            <option value="تایید" v-else> تایید</option>
                            <option value="در حال برسی" v-if="status_clean == 'در حال برسی'" selected>در حال برسی</option>
                            <option value="در حال برسی" v-else>در حال برسی</option>

                    </select>
                </div>
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>

        </div>
    @endif


    <div class="new-cost-public-page-10 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ایجاد درخواست کاربران نظافت

                        <x-play url="https://www.aparat.com/v/nzybk3r?playlist=16238580&?startTime=145"></x-play>


        </p>
        <hr>
        <form action="/panel/clean/new/" method="POST">
            @csrf
            <div class="me-1">
                <label for="title_cost_public" class="label-sa">موضوع درخواست</label>
                <input type="text" name="title"  class="input-sa my-f-13-i" placeholder="نظافت ماهانه" id="title_cost_public">
            </div>


            @error('title')
                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
            @enderror


            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">توضیحات درخواست</label>
                <textarea dir="rtl" type="text" name="desc" class=" text-end textarea-sa my-f-13-i" placeholder="انجام امور نظافت در کل بخش ساختمان" id="desc_cost_public"></textarea>
            </div>


            @error('desc')
                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
            @enderror


            <div class="me-1">
                <label for="price_cost_public" class="label-sa">هزینه میزان <x-to></x-to></label>
                <input type="text" name="price" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="500,000" id="price_cost_public">
            </div>


            @error('price')
                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
            @enderror


            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="chart">
        <chart-report :datas="data_report_data" :labels="data_report_label"></chart-report>

        <x-page-report >
            @if (CheckYouAdminClean())
                <x-slot:valAI>
                    <input type="hidden" value="clean" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            @endif
            <x-slot:btn_chart>
                <button type="button" class="btn-sa-vl btn-lg mx-1" @click="view_report_chart_all">نمودار <i class="bi bi-graph-up my-f-13-i" style="position: relative;top:2px"></i> </button>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all("App\\Models\\Clean")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> هزینه پیشبینی شده </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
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
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش درخواست هزینه های ثبت شده ساختمان بر اساس تاریخ ایجاد">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> علت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterClean'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>



</x-page-alert>

<x-show-msg></x-show-msg>

@endsection







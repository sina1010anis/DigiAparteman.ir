@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>


        <a href="{{route('panel.cost.payments')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            اطلاعیه های ما
        </a>



    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D8%A7%D8%B7%D9%84%D8%A7%D8%B9%DB%8C%D9%87-%D9%81%D8%B1%D8%A7%DB%8C%D8%AF-%D9%87%D8%A7-%D9%88-%D8%A7%D8%B7%D9%84%D8%A7%D8%B9%DB%8C%D9%87-%D8%B9%D9%85%D9%88%D9%85%DB%8C" title="اطلاعیه های ساختمان" desc="اطلاعیه های ساختنمان ثبت شده توسط مدیریت" icon="bi-buildings"></x-title-page>

    <x-base-search>
        <x-form-search name="search_global" placeholder="موضوع اطلاعیه..." route="{{route('panel.notife.private')}}"></x-form-search>
    </x-base-search>



    <x-btn-page>
        @if (is_admin_org())
            <span @click="open_new_page_alert" class="w-100 my-1 bo-sa-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-plus-lg mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد اطلاعیه</button>
            </span>
        @endif
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1"> گزارش </span>
        </span>
    </x-btn-page>


    <x-base-page>
        <x-slot:page>
            {{$alerts->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($alerts as $alert)
            <div class="p-2 bo-sa-1 rounded-2 my-3">

                <div class="d-flex justify-content-between align-items-center my-pointer" @click="open_list_alert('{{$alert->id}}')">

                    <span class="p-1 bg-sa-4 rounded-1 co-sa-1 my-f-12">
                        <i class="bi bi-arrow-down-up"></i>
                    </span>
                    <span>
                        <span class="my-font-IYM my-f-12 mx-1 bg-sa-4 co-sa-1 p-1 rounded-1 n-s" >{{$alert->title}} </span>
                        <i class="bi bi-caret-left-fill co-sa-1 my-f-12-i"></i>
                    </span>

                </div>

                <div id="menu_list_alert_{{$alert->id}}" class="menu-list-all " style="display: none">


                    <div>
                        <p dir="rtl" class="my-font-IYM my-f-12 co-sa-1 mb-1 pb-1 mt-3 text-end">توضیحات :‌</p>
                        <p dir="rtl" class="my-font-IYL my-f-12 co-sa-1 mt-1 pt-1 text-end text-ju" style="line-height: 23px">
                            {{$alert->desc}}
                        </p>
                    </div>

                    <span class="d-flex">
                        @if (is_admin_org())
                            <button @click="delete_alert('{{$alert->id}}')" class="btn-sa-vl mx-1"><i class="bi bi-trash3"></i>  حذف </button>
                            <button @click="edit_alert('{{$alert->id}}')" class="btn-sa-l mx-1"><i class="bi bi-pen"></i>  ویرایش </button>
                        @endif
                        <button @click="open_view_image('{{$alert->image}}')" class="btn-sa-h mx-1"><i class="bi bi-images"></i>  تصاویر </button>
                        <span v-if="status_print">
                            <print-vue title=" اطلاع رسانی سنتی برای اطلاعیه {{$alert->title}}، ساختمان {{myWorld()->name}}">
                                <template #body>
                                    <div class="d-flex justify-content-center">
                                        @if(isset($alert->img))
                                            <img src="/storage/{{$alert->img}}" style="width: 100%;max-width: 550px;" alt="{{$alert->id}}">
                                        @endif
                                    </div>
                                    <p dir="rtl" class="my-font-IYM my-f-13">اطلاعیه : {{$alert->title}} </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-11 p-2 bo-sa-1 rounded-1">
                                            {{$alert->desc}}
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

                    </span>


                </div>

            </div>
        @empty

            <x-none-data></x-none-data>

        @endforelse
    </x-base-page>

</x-base>

<x-page-alert>

    <div class="chart">

        <x-page-report >
            @if (is_admin_org())
                <x-slot:valAI>
                    <input type="hidden" value="notife" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            @endif
            <x-slot:btn_chart>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all("App\\Models\\Alert")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 tabel-def">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش اطلاعیه ها ثبت شده ساختمان بر اساس تاریخ ساخت">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterAlert'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">تصاویر مربوط به اطلاعیه مورد نظر</p>
        <hr>
        <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill">
            <span class="d-flex justify-content-between align-items-center" dir="rtl">
                    <span class="my-font-IYM my-f-11 co-sa-4">تصویر اطلاعیه </span>
                    <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
            </span>
        </div>
        <div class="view-img-bill">
            <div class="d-flex justify-content-center align-items-center" v-if="img_alert">
                <img :src="'/storage/'+img_alert" style="max-height: 250px" alt="@{{img_alert}}">
            </div>
            <div v-else>
                <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">تصویر اپلود نشده است</div>
            </div>
        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    @if (is_admin_org())

        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">حذف اطلاعیه عمومی ساختمان </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف این مورد توضیحات و تصاویر مربوط به این اطلاعیه حذف خواهد شد.</p>
                <button @click="delete_alert_page" type="button" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">ایجاد اطلاعیه عمومی جدید برای ساختمان

                <x-play url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D8%A7%D8%B7%D9%84%D8%A7%D8%B9%DB%8C%D9%87-%D9%81%D8%B1%D8%A7%DB%8C%D8%AF-%D9%87%D8%A7-%D9%88-%D8%A7%D8%B7%D9%84%D8%A7%D8%B9%DB%8C%D9%87-%D8%B9%D9%85%D9%88%D9%85%DB%8C"></x-play>


            </p>
            <hr>


            <form   class="upload-form"  action="{{route('panel.admin.new.alert')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="col-12">


                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="title_request">
                            موضوع اطلاعیه
                        </label>
                        <input type="text" name="title" class="input-sa my-f-13-i w-100 mb-0" placeholder=" موضوع اطلاعیه" id="title_request">
                        <p dir="rtl" class="my-f-10 my-font-IYL text-end co-sa-1">موضوع اطلاعیه مثل "تعویض سیستم روشنایی ساختمان"</p>
                        @error('title')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="desc">
                            توضیحات راجب اطلاعیه
                        </label>
                        <textarea type="text" name="desc" class=" textarea-sa my-f-13-i w-100 mb-0 pb-0" placeholder="توضیحات راجب درخواست" id="desc_request"></textarea>
                        @error('desc')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <div class="p-3 rounded-2" >

                    <div>
                        <div dir="rtl" class="my-f-10 text-end my-font-IYM co-sa-1">اپلود تصویر (اختیاری) </div>
                        <x-file-input name="img" class="mx-2" title="برای اپلود تصویر هزینه این را کلیک یا درگ کنید"></x-file-input>
                        @error('img')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                        <div dir="rtl" class="my-f-9 text-end my-font-IYL co-sa-1">پس از بارگذاری عکس امکان ویرایش عکس وجود ندارد لطفا دقت فرمایید</div>

                </div>
                <div class="mt-2">
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>


            </form>

        </div>


        <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ویرایش اطلاعیه عمومی جدید برای ساختمان</p>
            <p class="my-font-IYL my-f-12 mt-2 pt-0 text-center co-sa-1">ورودی های اطلاعیه</p>
            <hr>


            <form :action="'/panel/admin/admin/edit/alert/'+id_alert" method="POST">
                @csrf
                <div class="col-12">


                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="title_request">
                            موضوع اطلاعیه
                        </label>
                        <input type="text" name="title" class="input-sa my-f-13-i w-100 mb-0" v-model="data_alert_title" placeholder=" موضوع اطلاعیه" id="title_request">
                        <p dir="rtl" class="my-f-10 my-font-IYL text-end co-sa-1">موضوع اطلاعیه مثل "تعویض سیستم روشنایی ساختمان"</p>
                    </div>

                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="desc">
                            توضیحات راجب اطلاعیه
                        </label>
                        <textarea type="text" name="desc" class=" textarea-sa my-f-13-i w-100 mb-0 pb-0" v-model="data_alert_desc" placeholder="توضیحات راجب درخواست" id="desc_request"></textarea>
                        <p dir="rtl" class="my-f-10 my-font-IYL text-end co-sa-1 mt-0 pt-0">توضیحاتی که کاربران بتید این را بخوانند</p>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>


            </form>

        </div>
    @endif



</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>


        <a href="{{route('panel.notes.index')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            یادداشت های من
        </a>



    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%DB%8C%D8%A7%D8%AF%D8%AF%D8%A7%D8%B4%D8%AA-%D8%B4%D8%AE%D8%B5%DB%8C-%D9%82%D8%A8%D9%88%D8%B6-%D8%B4%D8%AE%D8%B5%DB%8C" title="یادداشت های شخصی" desc="یادداشت های شخصی شما" icon="bi-journal-text"></x-title-page>

    <x-base-search>
        <x-form-search name="search_global" placeholder="موضوع یادداشت..." route="{{route('panel.notes.index')}}"></x-form-search>
    </x-base-search>

    <x-btn-page class="z-100">
        <span @click="open_page_new_note"  class="w-100 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center p-1">
            <i class="bi bi-file-earmark-ruled mx-2 co-sa-1  my-f-15"></i>
            <span  class="my-font-IYL my-f-13  co-sa-1 ">ایجاد یادداشت</span>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
    </x-btn-page>

    <x-base-page>
        <x-slot:page>
            {{$notes->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($notes as $note)

            <div class="bo-sa-1 rounded-2 p-2 my-3">
                <div class="d-flex justify-content-between align-items-center my-pointer" @click="open_note('{{$note->id}}')">

                    <span class="bg-sa-4 my-f-11 co-sa-1 p-1 rounded-1"><i class="bi bi-arrow-down-up"></i></span>
                    <span class="bg-sa-4 p-1 rounded-1 my-font-IYM my-f-12 co-sa-1">{{$note->title}}</span>

                </div>

                <div class="menu-list-note" dir="rtl" style="display: none" id="menu_list_notes_{{$note->id}}">
                    <div class="my-2">
                        <p class="mt-3 mb-1 my-font-IYM co-sa-1 my-f-12">
                            <i class="bi bi-arrow-down bg-sa-6 p-1 rounded-1" style="  transform: rotateX(150deg);"></i>
                            توضیحات
                        </p>
                        <p class="mt-2 mb-0 my-font-IYL co-sa-1 me-2 my-f-12 text-js text-ju">
                            {{$note->desc}}
                        </p>
                    </div>
                    <div class="d-flex justify-content-end align-items-center ">
                        <button class="btn-sa-h mx-1" @click="open_page_delete_note('{{$note->id}}')"> <i class="bi bi-trash3"></i> حذف</button>
                        <button class="btn-sa-vl mx-1" @click="open_page_edit_note('{{$note->id}}', `{{$note->title}}`, `{{$note->desc}}`)"> <i class="bi bi-pen"></i> <span>ویرایش</span></button>
                        <span v-if="status_print">
                            <print-vue title="یادداشت {{auth()->user()->name}}، با شماره {{auth()->user()->mobile}}">
                                <template #body>


                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">موضوع </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{$note->title}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end">توضیحات </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1 text-js text-ju" >
                                            {{$note->desc}}
                                        </div>

                                    </div>

                                    <p dir="rtl" class="my-font-IYM my-f-13 text-end"> ناریخ ثبت </p>
                                    <div dir="rtl" >
                                        <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                            {{dateFaNormal($note->created_at)}}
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
                    </div>
                </div>
            </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

        {{-- <date-vue></date-vue> --}}

    </x-base-page>

</x-base>

<x-page-alert>

    <div class="chart">


        <x-page-report >
                <x-slot:valAI>
                    <input type="hidden" value="note" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            <x-slot:btn_chart>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all_user("App\\Models\\Note")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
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
                <print-vue title="گزارش درخواست های رای گیری کاربر {auth()->user()->name} بر ساس تاریخ">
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterNote'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ایجاد یادداشت جدید

            <x-play url="https://digiaparteman.ir/help/%DB%8C%D8%A7%D8%AF%D8%AF%D8%A7%D8%B4%D8%AA-%D8%B4%D8%AE%D8%B5%DB%8C-%D9%82%D8%A8%D9%88%D8%B6-%D8%B4%D8%AE%D8%B5%DB%8C"></x-play>

        </p>
        <hr>

        <form action="{{route('panel.notes.new')}}" method="POST" >
            @csrf
            <div class="mb-3">
                <label for="title" class="label-sa">موضوع یادداشت</label>
                <input type="text" name="title" v-model="title_comment_template_org" class="input-sa my-f-13-i" placeholder="لیست خرید دی ماه" id="title">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن یادداشت</label>
                <textarea dir="rtl" type="text" v-model="desc_comment_template_org" name="desc" v-model="desc_clean" class=" text-end textarea-sa my-f-13-i" placeholder="1-... 2-..." id="desc_cost_public"></textarea>
                @error('desc')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف یادداشت  </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> ایا از حذف کردن این یادداشت اطمینان دارید</p>
            <form :action="'/panel/notes/delete/'+id_comment" method="POST">
                @csrf
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>
        </div>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش یادداشت </p>
        <hr>
        <form :action="'/panel/notes/edit/'+id_comment" method="POST" >
            @csrf
            <div class="mb-3">
                <label for="title" class="label-sa">موضوع یادداشت</label>
                <input type="text" name="title" class="input-sa my-f-13-i" v-model="title_comment" placeholder="تبریک سال نو..." id="title">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن یادداشت</label>
                <textarea dir="rtl" type="text" name="desc" v-model="desc_comment" class=" text-end textarea-sa my-f-13-i" placeholder="تبریک سال نو..." id="desc_cost_public"></textarea>
                @error('desc')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>


            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

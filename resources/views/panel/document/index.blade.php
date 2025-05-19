@extends('panel.page')

@section('index')


    <x-base>


        <x-title-page url="https://www.aparat.com/v/mwut63l?startTime=539" title="اسناد ساختمان" desc="تمامی اسناد ساختمان شما" icon="bi-files"></x-title-page>

        <x-btn-page>
            @if (is_admin_org())
                <span @click="open_new_zun" class="w-100 my-1 w-100 h-100 bo-sa-1 p-1 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                    <i class="bi bi-file-earmark-plus mx-2 co-sa-1  my-f-15"></i>
                    <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد زونکن جدید</button>
                </span>
                <span @click="open_page_report" class="w-100 my-1 w-100 bo-sa-1 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                    <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
                    <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
                </span>
            @endif
            <span @click="open_search_zun" class="w-100 my-1 w-100 h-100 p-1 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-search mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >جستوجو زونکن</button>
            </span>
        </x-btn-page>

        <x-base-page-one>
            <x-slot:page>
            </x-slot:page>
            <div class="d-flex flex-wrap justify-content-center">

                @forelse ($zuns as $zun)
                    <div class="p-2">

                        <div @click="open_page_show_zun('{{$zun->id}}')" class="box-bill-type mx-2 my-pointer  d-flex align-items-center flex-column justify-content-center rounded-1 p-2" style="background-color: {{$zun->color}}">
                            <i class="bi bi-file-text co-sa-1" style="font-size: 55px"></i>
                            <div class="my-font-IYL my-f-15 co-sa-1 text-center"> {{$zun->title}}</div>

                            @if (is_admin_org())
                                @if ($zun->hidden == 'true')
                                    <i class="bi bi-eye p-1 rounded-1 co-sa-1"></i>
                                @else
                                    <i class="bi bi-eye-slash p-1 rounded-1 co-sa-1"></i>
                                @endif
                            @endif
                        </div>

                    </div>
                @empty
                    <x-none-data></x-none-data>
                @endforelse
            </div>
        </x-base-page-one>



    </x-base>

    <x-page-alert>


        <div class="chart">

            <x-page-report >
                @if (is_admin_org())
                    <x-slot:valAI>
                        <input type="hidden" value="doc" id="model_ai_input">
                        <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                    </x-slot:valAI>
                @endif
                <x-slot:btn_chart>
                </x-slot:btn_chart>
                <x-slot:click>
                    @click='report_data_all("App\\Models\\Zun")'
                </x-slot:click>

                <x-slot:body>
                    <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
                        <thead style="background-color: rgb(165, 165, 165)">
                            <tr >
                                <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> مخفی </th>
                                <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.hidden) ? 'نمایش ازاد' : 'مخفی'}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                            </tr>

                        </tbody>

                    </table>
                </x-slot:body>

                <x-slot:btn_pdf>
                    <print-vue title="گزارش گیری از زونکن های ساختمان بر اساس تاریخ">
                        <template #body>
                            <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                <thead>
                                    <tr>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> مخفی </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- نمونه داده‌ها -->
                                    <tr v-for="(data, index) in data_reports" :key="index">
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.hidden) ? 'نمایش ازاد' : 'مخفی'}}</th>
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
                    {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterZun'])}}
                </x-slot:route_excel>

            </x-page-report>

        </div>

        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ایجاد قبض شخصی جدید برای شما</p>
            <p class="my-font-IYL my-f-12 mt-2 pt-0 text-center co-sa-1">مشخصات قبض</p>
            <hr>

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


            <form  class="upload-form" action="{{route('panel.bill.new.private')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="price"  class="label-sa">قیمت قبض</label>
                    <input type="text" placeholder="500,000" onkeyup="separateNum(this.value,this);" name="price" class="input-sa my-f-13-i" id="title_bipricell">
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد دلخواهی است</p>
                    @error('price')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-content-center">
                    <div class="mb-3 mx-1">
                        <label for="code_pay" class="label-sa"> شناسه پرداخت</label>
                        <input type="text" name="code_pay" class="input-sa my-f-13-i" id="code_pay">
                                            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد دلخواهی است</p>

                        @error('code_pay')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="mb-3 mx-1">
                        <label for="code_sharing" class="label-sa"> شناسه قبض</label>
                        <input type="text" name="code_sharing" class="input-sa my-f-13-i" id="code_sharing">
                                            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد دلخواهی است</p>

                        @error('code_sharing')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>


                </div>


                <div class="mb-3">
                    <label for="title" class="label-sa">موضوع قبض</label>
                    <input type="text" name="title" class="input-sa my-f-13-i" placeholder="قبض آذر 1403" id="title">
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد دلخواهی است</p>

                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


                <div >
                    <label class="label-sa" for="bill_type_id">
                          نوع قبض
                    </label>
                    <select class="select-sa" name="bill_type_id" id="bill_type_id" aria-label="Default select example">
                        @forelse (BillTypeAll() as $bill_type)
                            <option value="{{$bill_type->id}}">{{$bill_type->name}}</option>
                        @empty
                            <option>خطا در خواندن اطلعات</option>
                        @endforelse
                    </select>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد اجباری است</p>

                    @error('bill_type_id')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="p-3 bo-sa-1 rounded-2 mt-2" >

                    <div>

                        <x-file-input name="image" class="" title="برای اپلود قبض در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('image')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا عکس قبض را اپلود کنید</p>



                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


            </form>

        </div>

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف سند  </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف این سند در صورتی که تصوری آپلود کرده باشد حذف خواهد شد</p>
                <form :action="'/panel/document/delete/'+id_comment" method="POST">
                    @csrf
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-3 shadow page-open bg-white rounded-2 p-2 bo-sa-1">

            <p class="my-font-IYM my-f-13 mb-3  pb-0 text-center co-sa-1">تصویر آپلود شده سند</p>
            <hr>
            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">تصویر سند اصلی</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="view-img-bill">
                <div class="d-flex justify-content-center align-items-center" v-if="path_image_doc">
                    <img :src="'/storage/'+path_image_doc" style="max-height: 250px" alt="@{{path_image_doc}}">
                </div>
                <div v-else>
                    <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">تصویر اپلود نشده است</div>
                </div>
            </div>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_img_bill">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


        </div>

        <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2 z-3">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">نمایش زونکن مورد نظر

                                <x-play url="https://www.aparat.com/v/mwut63l?startTime=539"></x-play>

            </p>
            <hr>
            <div v-if="data_bill.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 350px;min-height: auto">
                <div v-for="(bill, index) in data_bill" :key="index" class="w-100 p-2 my-2 bo-sa-1 rounded-1">

                    <div @click="open_bill_desc(bill.id)" class="d-flex justify-content-between align-items-center my-pointer">
                        <i class="bi bi-arrow-down-up p-1 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                        <i class="bi bi-eye bg-sa-6 p-1 rounded-1 co-sa-1" v-if="bill.hidden == 'true'"></i>
                        <i class="bi bi-eye-slash bg-sa-6 p-1 rounded-1 co-sa-1" v-else></i>
                        <span class="p-1 bg-sa-4 rounded-1 my-font-IYM my-f-11 co-sa-1 mx-1 ">@{{bill.title}}</span>
                        <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                    </div>
                    <div dir="rtl" style="display: none" :id="'bill_desc_menu_'+bill.id" class="menu-item-doc">
                        <div class="mt-3 d-flex">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                 توضیحات:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                @{{bill.desc}}
                            </p>
                        </div>
                        <div class="mt-3 d-flex">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                 تاریخ ثبت:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                @{{dateFa(bill.created_at)}}
                            </p>
                        </div>
                        <div class="d-flex ">

                            <button @click="show_img_doc(bill.image)" type="button" class="btn-sa-h btn-lg mx-1"> <i class="bi bi-images my-f-13-i" style="position: relative;top:2px"></i>  تصویر </button>
                            @if (is_admin_org())
                                <button type="button" class="btn-sa-vl btn-lg mx-1" @click="edit_doc(bill.title, bill.desc, bill.hidden, bill.id)"> <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i>  ویرایش </button>
                                <button type="button" class="btn-sa-vvl btn-lg mx-1" @click="delete_doc(bill.id)"><i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> حذف </button>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
            <div v-else>
                <x-none-data ></x-none-data>
            </div>
            <div class="d-flex flex-wrap mt-3">
                <button type="button" class="btn-sa-vvl btn-lg mx-1 my-1" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-h btn-lg mx-1 my-1" v-if="data_bill.length > 0" @click="open_page_search_doc">جستوجو اسناد  <i class="bi bi-search my-f-13-i" style="position: relative;top:2px"></i> </button>
                @if (is_admin_org())
                    <button type="button" class="btn-sa-vl btn-lg mx-1 my-1" @click="open_page_new_doc">ایجاد سند <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-h btn-lg mx-1 my-1" @click="open_page_delete_zun">حذف زونکن <i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-l btn-lg mx-1 my-1" @click="open_page_edit_zun">ویرایش زونکن <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
                @endif
            </div>

        </div>

        <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">ایجاد سند جدید برای ساختمان</p>
            <hr>

            <form class="upload-form" :action="'/panel/document/new/sub/'" method="POST" enctype="multipart/form-data">
                @csrf

                <x-chech-box name="hidden" title="نمایش برای عموم" vmodel="hidden_doc"></x-chech-box>
                <div class="mb-3 mx-1">
                    <label for="code_pay" class="label-sa">  موضوع سند</label>
                    <input type="text" name="title" class="input-sa my-f-13-i" id="code_pay">
                    <p dir="rtl" value="{{old('title')}}" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد دلخواهی است</p>
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <input type="hidden" name="id" :value="id_comment">
                <div class="form-check m-0 p-0">
                    <label class="label-sa" for="desc">
                        توضیحات راجب سند
                    </label>
                    <textarea style="height: 50px!important" type="text" name="desc" class="input-sa textarea-sa my-f-13-i w-100 mb-0" placeholder="توضیحات راجب سند" id="desc_request"></textarea>
                    <p dir="rtl" value="{{old('desc')}}" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">فیلد دلخواهی است</p>
                    @error('desc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


                <div class=" rounded-2 mt-2" >

                    <div>
                        <x-file-input name="photo" title="برای اپلود قبض در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('photo')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا تصویر سند را اپلود کنید</p>



                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


            </form>

        </div>

        <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">ویرایش سند ساختمان</p>
            <hr>

            <form :action="'/panel/document/edit/sub/'" method="POST" enctype="multipart/form-data">
                @csrf

                <x-chech-box name="hidden_doc" title="نمایش برای عموم" vmodel="hidden_doc"></x-chech-box>
                <div class="mb-3 mx-1">
                    <label for="code_pay" class="label-sa">  موضوع سند</label>
                    <input type="text" v-model="title_doc" name="title_doc" class="input-sa my-f-13-i" id="code_pay">
                    @error('title_doc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <input type="hidden" name="id" :value="id_sub_zun">
                <div class="form-check m-0 p-0">
                    <label class="label-sa" for="desc">
                        توضیحات راجب سند
                    </label>
                    <textarea type="text" name="desc_doc" v-model="desc_doc" class="input-sa textarea-sa my-f-13-i w-100 mb-0" placeholder="توضیحات راجب سند" id="desc_request"></textarea>
                    @error('desc_doc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div v-if="data_zun" class="mt-1">
                    <label class="label-sa" for="select_user_priavte_cost">
                        انتقال از رونکن (@{{data_zun.title}}) به ...
                    </label>
                    <select v-model="def_select_doc_zun" class="select-sa" name="zun_id_doc" id="select_user_priavte_cost" aria-label="Default select example">
                        <option v-for="(zun, index) in data_zuns"  :value="zun.id">@{{zun.title}}</option>
                    </select>
                </div>

                <div class="rounded-2 mt-2" >

                    <div>
                        <x-file-input name="photo_doc" title="برای اپلود قبض در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('photo_doc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا تصویر سند را اپلود کنید</p>



                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


            </form>

        </div>

        <div class="new-cost-public-page-7 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف زونکن  </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف زونکن تمام سند و تصاویر این زونکن حذف خواهد شد.</p>
                <form :action="'/panel/zun/delete/'+id_comment" method="POST">
                    @csrf
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-8 page-open bg-white rounded-2 p-2" v-if="data_zun != null">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">ویرایش زونکن ساختمان</p>
            <hr>

            <form action="{{route('panel.zun.edit')}}" method="POST">
                @csrf

                <x-chech-box name="hidden_zun" title="نمایش برای عموم" vmodel="data_zun.hidden" id="edit_zun"></x-chech-box>
                <div class="mb-3 mx-1">
                    <label for="code_pay" class="label-sa">نام زونکن</label>
                    <input  type="text" name="title_zun" :value="data_zun.title" class="input-sa my-f-13-i" id="code_pay">
                    @error('title_zun')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <input type="hidden" name="id_zun" :value="data_zun.id">
                <div class="mb-3 mx-1">
                    <label for="color" class="label-sa">رنگ زونکن</label>
                    <input type="color" name=" color_zun" :value="data_zun.color" class="input-sa my-f-13-i" id="color">
                    @error('color_zun')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


            </form>

        </div>

        <div class="new-cost-public-page-9 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">ایجاد زونکن جدید برای ساختمان

                <x-play url="https://www.aparat.com/v/mwut63l?startTime=539"></x-play>

            </p>
            <hr>

            <form action="{{route('panel.zun.new')}}" method="POST">
                @csrf

                <x-chech-box name="hidden_zun_new" title="نمایش برای عموم" vmodel="status_select_all_cost" id="edit_zun"></x-chech-box>
                <div class="mb-3 mx-1">
                    <label for="code_pay" class="label-sa">نام زونکن</label>
                    <input value="{{old('title_zun_new')}}" type="text" name="title_zun_new"  class="input-sa my-f-13-i" id="code_pay">
                    @error('title_zun_new')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 mx-1">
                    <label for="color" class="label-sa">رنگ زونکن</label>
                    <input type="color" value="#b1d3e7" name=" color_zun_new"  class="input-sa my-f-13-i" id="color">
                    @error('color_zun_new')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


            </form>

        </div>

        <div class="new-cost-public-page-10 page-open bg-white rounded-2 p-2 z-3" style="max-height: 100%;!important">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">جستوجو زونکن

                                <x-play url="https://www.aparat.com/v/mwut63l?startTime=539"></x-play>

            </p>

            <hr>

            <section-search :zuns="{{$zuns}}"></section-search>

        </div>

        <div class="new-cost-public-page-11 page-open bg-white rounded-2 p-2 z-3">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">جستوجو اسناد

                                <x-play url="https://www.aparat.com/v/mwut63l?startTime=539"></x-play>

            </p>
            <hr>

            <div  v-if="data_bill.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 550px;min-height: auto">

                <section-search-doument :zuns="data_bill" :admin="{{is_admin_org()}}"></section-search-doument>

            </div>

        </div>


    </x-page-alert>
    <x-show-msg></x-show-msg>


@endsection

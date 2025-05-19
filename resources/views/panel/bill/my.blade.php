@extends('panel.page')

@section('index')


<x-base>


    <x-title-page url="https://digiaparteman.ir/help/%DB%8C%D8%A7%D8%AF%D8%AF%D8%A7%D8%B4%D8%AA-%D8%B4%D8%AE%D8%B5%DB%8C-%D9%82%D8%A8%D9%88%D8%B6-%D8%B4%D8%AE%D8%B5%DB%8C" title="قبوض شخصی" desc="تمامی قبض های ثبت شده توسط شما" icon="bi-ticket-perforated"></x-title-page>

    <x-btn-page>
        <span class="w-100 my-1 w-100 h-100 bg-sa-4 ite-menu-list p-1 rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-wallet2 mx-2 co-sa-1  my-f-15"></i>
            <a href="https://top.ir/bills" class="text-decoration-none my-font-IYL my-f-13  co-sa-1" target="_block" > پرداخت/استعلام</a>
        </span>
        <span @click="open_new_bill" class="w-100 my-1 w-100 h-100 p-1 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-node-plus mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد قبض</button>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
    </x-btn-page>

    <x-base-page-one>
        <x-slot:page>
        </x-slot:page>
        @forelse (BillTypeAll() as $type)
            <div class="p-2">
                <div dir="rtl" @click="open_menu_bill('{{$type->id}}')" class="w-100 p-2 my-pointer bo-sa-1 rounded-2 d-flex justify-content-between rounded-2 align-items-center">
                    <span dir="rtl" class=" mx-1 text-center my-font-IYL my-f-11 bg-sa-4 p-1 rounded-1 co-sa-1 n-s">  نوع قبض : {{$type->name}}</span>
                    <i class="bi bi-arrow-down-up my-f-11 co-sa-1 bg-sa-4 rounded-1 p-1"></i>
                </div>

                <div id="menu_bill_{{$type->id}}" class="box-menu-bill ">

                    @forelse ($type->billPrivates as $bill)
                        @if ($bill->user_id == auth()->user()->id)

                            <div class="w-100 p-2 bg-sa-7 border-bottom-0 border-end-0 border-start-0 border rounded-top-2 mt-2">
                                <div dir="rtl" class="d-flex justify-content-between align-items-center">
                                    <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-12 co-sa-1"> موضوع قبض : {{$bill->title}}</span>
                                    @if ($bill->image != null)
                                        <i  class="bi bi-images co-sa-1 my-pointer" @click="show_img_bill_private('{{$bill->id}}')"></i>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between mt-3 align-items-center ">
                                    <span dir="rtl" class=" mx-1 text-center my-font-IYL my-f-12 co-sa-1">شناسه اشتراک : {{$bill->code_sharing}}</span>
                                    <span dir="rtl" class=" mx-1 text-center my-font-IYL my-f-12 co-sa-1">شناسه پرداخت : {{$bill->code_pay}}</span>
                                </div>
                                </div>
                                <div class="w-100 p-2 bg-sa-7 d-flex justify-content-between border-bottom-0 border-end-0 border-start-0 border align-items-center">
                                    <span class="my-font-IYM-i co-sa-1 my-f-13-i"> قیمت قبض : {{number_price($bill->price)}}</span>
                                    <span class="my-font-IYM-i co-sa-1 my-f-13-i"> وضعیت : {{$bill->status}}</span>

                                </div>
                                <div class="w-100 p-2 bg-sa-6 d-flex justify-content-center border-bottom-0 border-end-0 border-start-0 border align-items-center rounded-bottom-1">
                                    <button @click="open_delete_bill('{{$bill->id}}')" class="btn-sa-h text-decoration-none mx-1">  حذف قبض <i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> </button>
                                <a href="{{route('panel.bill.edit.page', ['id' => $bill->id])}}" class="btn-sa-vl text-decoration-none mx-1">  ویرایش قبض <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </a>

                            </div>
                        @endif

                    @empty
                    @endforelse
                </div>

            </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse
    </x-base-page-one>


</x-base>

<x-page-alert>
        <div class="chart">

            <x-page-report >
                <x-slot:valAI>
                    <input type="hidden" value="myBill" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
                <x-slot:btn_chart>
                </x-slot:btn_chart>
                <x-slot:click>
                    @click='report_data_all_user("App\\Models\\BillPrivate")'
                </x-slot:click>

                <x-slot:body>
                    <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
                        <thead style="background-color: rgb(165, 165, 165)">
                            <tr >
                                <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> شناسه اشتراک </th>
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
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.price) ? number_price(data.price) : 'وارد نشده'}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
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
                                        <th class="my-font-IYL my-f-12 co-sa-1"> شناسه اشتراک </th>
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
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.price) ? number_price(data.price) : 'وارد نشده'}}</th>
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
                    {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterBillPrivate'])}}
                </x-slot:route_excel>

            </x-page-report>

        </div>

        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ایجاد قبض شخصی جدید برای شما

                <x-play url="https://digiaparteman.ir/help/%DB%8C%D8%A7%D8%AF%D8%AF%D8%A7%D8%B4%D8%AA-%D8%B4%D8%AE%D8%B5%DB%8C-%D9%82%D8%A8%D9%88%D8%B6-%D8%B4%D8%AE%D8%B5%DB%8C"></x-play>

            </p>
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


            <form class="upload-form" action="{{route('panel.bill.new.private')}}" method="POST" enctype="multipart/form-data">
                @csrf


                <div dir="rtl" class="d-flex justify-content-between align-items-center">
                    <div class="ms-1">
                        <label class="label-sa" for="select_user_category">
                            دسته قبض
                        </label>
                        <select v-model="cost_request_category" value="{{old('category_id')}}" class="select-sa" name="bill_type_id" id="select_user_category" aria-label="Default select example">
                            @forelse (BillTypeAll() as $category)
                                <option value="{{$category->id}}">{{$category->name}}</option>
                            @empty
                                <option>خطا در خواندن اطلعات</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="me-1">
                        <label for="price"  class="label-sa">قیمت قبض</label>
                        <input type="text" value="{{old('price')}}" placeholder="500,000" onkeyup="separateNum(this.value,this);" name="price" class="input-sa my-f-13-i" id="title_bipricell">
                        @error('price')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>


                </div>

                <div dir="rtl" class="d-flex justify-content-between align-content-center">
                    <div class="mb-1 mx-1">
                        <label for="code_pay" class="label-sa"> شناسه پرداخت</label>
                        <input type="text" value="{{old('code_pay')}}" name="code_pay" class="input-sa my-f-13-i" id="code_pay">

                        @error('code_pay')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="mb-1 mx-1">
                        <label for="code_sharing" class="label-sa"> شناسه قبض</label>
                        <input type="text" value="{{old('code_sharing')}}" name="code_sharing" class="input-sa my-f-13-i" id="code_sharing">

                        @error('code_sharing')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>


                </div>


                <div class="mb-1">
                    <label for="title" class="label-sa">موضوع قبض</label>
                    <input type="text" name="title" value="{{old('title')}}" class="input-sa my-f-13-i" placeholder="قبض آذر 1403" id="title">

                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


                {{-- <div dir="rtl" class="d-flex my-3 bg-sa-4 bo-sa-1-2 p-2 rounded-2 justify-content-between align-items-center">

                    <label for="image_upload" class="label-sa-b">اپلود تصویر</label>
                    <label class="switch">
                        <input id="image_upload" v-model="status_file_upload" type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div> --}}

                <div class="rounded-2 mt-2" >

                    <div>
                        <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYM co-sa-1">تصویر قبض (اختیاری)</p>
                        <x-file-input name="image_1" class="" title="برای اپلود قبض در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('image')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>



                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


            </form>

        </div>

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف قبض  </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> ایا از حذف کردن این قبض اطمینان دارید</p>
                <form action="{{route('panel.bill.delete')}}" method="POST">
                    @csrf
                    <input type="hidden" name="delete_bill" :value="delete_bill">
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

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

                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


        </div>

        <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

            <div class="d-flex flex-column align-items-center justify-content-center">
                <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلعات</div>
                <div class="loader my-4"></div>
            </div>

        </div>

        <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

            <p dir="rtl" class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                خطا...!  </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> دریافت داده با خطا مواجه شده است</p>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

</x-page-alert>
<x-show-msg></x-show-msg>


@endsection

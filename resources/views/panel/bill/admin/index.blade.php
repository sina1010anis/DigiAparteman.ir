@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>


        <a href="{{route('panel.bill.admin.index')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            قبض ها ساختمان من
        </a>

    </x-base-bare>
        <x-title-page title="قبض های عمومی" desc="تمامی قبض های عمومی ساختمان" icon="bi-ticket-perforated"></x-title-page>
        <x-btn-page>
            <span class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-wallet2 mx-2 co-sa-1  my-f-15"></i>
                <a href="https://top.ir/bills" class="text-decoration-none my-font-IYL my-f-13  co-sa-1" target="_block" > پرداخت/استعلام</a>
            </span>
            <span @click="open_new_bill" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-node-plus mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد قبض</button>
            </span>
        </x-btn-page>


        <x-base-search>
            <x-form-search name="search_global" placeholder=" موضوع قبض..." route="{{route('panel.bill.admin.index')}}"></x-form-search>
        </x-base-search>

        <x-base-page>
            <x-slot:page>
                {{$bill_public->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>
            @forelse ($bill_public as $type_bill)
                <div class="p-2">
                    <div dir="rtl" @click="open_menu_bill('{{$type_bill->id}}')" class="w-100 p-2 my-pointer bo-sa-1 rounded-2 d-flex justify-content-between rounded-2 align-items-center">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYL my-f-11 bg-sa-4 p-1 rounded-1 co-sa-1">  نوع قبض : {{$type_bill->name}}</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-1 bg-sa-4 rounded-1 p-1"></i>
                    </div>

                    <div id="menu_bill_{{$type_bill->id}}" class="box-menu-bill ">
                        @forelse ($type_bill->bills as $bill)
                        <div class="w-100 p-2 bg-sa-7 border-bottom-0 border-end-0 border-start-0 border rounded-top-2 mt-2">
                                <div dir="rtl" class="d-flex justify-content-between align-items-center">
                                    <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-12 co-sa-1"> موضوع قبض : {{$bill->title}}</span>
                                    @if ($bill->img_bill != null || $bill->img_pay != null)
                                        <i  class="bi bi-images co-sa-1 my-pointer" @click="show_img_bill('{{$bill->id}}')"></i>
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
                                <a href="{{route('panel.bill.admin.edit.show', ['bill' => $bill->id])}}" class="btn-sa-vl text-decoration-none mx-1">  ویرایش قبض <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </a>

                            </div>
                        @empty
                            <x-none-data></x-none-data>
                        @endforelse
                    </div>

                </div>
            @empty
                <x-none-data></x-none-data>
            @endforelse
        </x-base-page>
</x-base>

<div class="w-100 h-100 box-hiden" @click="cls_pages"></div>
<div class="new-cost-public">

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2 pt-0">

        <p class="my-font-IYM my-f-13 my-2 pb-0 text-center  co-sa-1">ایجاد قبض عمومی جدید برای ساختمان</p>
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


        <form class="upload-form"  action="{{route('panel.bill.admin.new')}}" method="POST" enctype="multipart/form-data">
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

            <div class="d-flex justify-content-between align-content-center" dir="rtl">
                <div class="mb-3 mx-1">
                    <label for="code_pay" class="label-sa"> شناسه پرداخت</label>
                    <input type="text" value="{{old('code_pay')}}" name="code_pay" class="input-sa my-f-13-i" id="code_pay">
                    @error('code_pay')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 mx-1">
                    <label for="code_sharing" class="label-sa"> شناسه قبض</label>
                    <input type="text" value="{{old('code_sharing')}}" name="code_sharing" class="input-sa my-f-13-i" id="code_sharing">
                    @error('code_sharing')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


            </div>


            <div class="mb-3">
                <label for="title" class="label-sa">موضوع قبض</label>
                <input type="text" value="{{old('title')}}" name="title" class="input-sa my-f-13-i" placeholder="قبض آذر 1403" id="title">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <x-chech-box name="file_upload" title="اپلود تصاویر" vmodel="status_file_upload"></x-chech-box>
            <div class="rounded-2" v-show="status_file_upload">

                <div class="d-flex justify-content-center align-items-center">

                    <div class="w-50">

                        <x-file-input name="img_bill" class="mx-2" title="برای اپلود قبض در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('img_bill')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="w-50">

                        <x-file-input name="img_pay" class="mx-2" title="برای اپلود رسید پرداخت قبض در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('img_bill')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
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
            <form action="{{route('panel.bill.admin.delete')}}" method="POST">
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

</div>
<x-show-msg></x-show-msg>

@endsection

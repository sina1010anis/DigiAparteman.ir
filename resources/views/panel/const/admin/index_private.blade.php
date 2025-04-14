@extends('panel.page')

@section('index')

<x-base>

    <x-base-bare>


        <a href="{{route('panel.cost.admin.index')}}" class="my-f-15 co-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های عمومی
        </a>

        <a href="{{route('panel.cost.admin.index_private')}}" class="my-f-15 co-sa-3 bg-sa-1  text-decoration-none my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های خصوصی
        </a>

    </x-base-bare>


    <x-title-page title="هزینه های خصوصی" desc="تمامی هزینه های خصوصی ساختمان" icon="bi-cash"></x-title-page>


    <x-base-search>
        <x-form-search name="search_global_2" placeholder="  جستوجو بر اساس نام هزینه..." route="{{route('panel.cost.admin.index_private')}}"></x-form-search>
    </x-base-search>

    <x-base-page>
        <x-slot:page>
            {{$costs_private->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <div class=" col-12 text-center p-2 rounded-2" style="height: 85vh">

            @forelse ($costs_private as $cost)

                <div class="p-2">
                    <div @click="open_cost_public('{{$cost->id}}')" dir="rtl" class="w-100 p-2 bo-sa-1 bg-sa-3 border-bottom-0 my-pointer d-flex justify-content-between rounded-0 rounded-top-2 align-items-center">

                        <div>
                            <i class="bi bi-caret-left-fill co-sa-1 my-f-12 mx-1"></i>
                            <span class="my-font-IYM-i co-sa-1 bg-sa-4 rounded-1 p-1 my-f-11-i my-2">{{$cost->title}}</span>
                            <span class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-10-i mx-1 my-2">
                                @if ($cost->costBreacks->first()->status == 2)

                                    هزینه بسته

                                @else

                                    هزینه باز

                                @endif
                            </span>

                        </div>
                        <div class="d-flex">
                            <button class="btn-sa-h  mx-1" @click="open_delete_cost('{{$cost->id}}')"> <i class="bi bi-trash3"></i> حذف</button>
                            <i class="bi bi-arrow-down-up my-f-12 co-sa-1 bg-sa-4 p-1 rounded-1"></i>

                        </div>
                    </div>

                    <div class="w-100 bg-sa-3 bo-sa-1 border-bottom-0 border-top-0 box-cost" style="display: none" id="box_cost_{{$cost->id}}">
                        @if ($cost->img_cost != null || $cost->img_pay != null)
                            <div class="text-start p-2">

                                <i  class="bi bi-images co-sa-1 my-pointer" @click="show_img_cost('{{$cost->id}}')"></i>
                            </div>
                        @endif
                        @forelse ($cost->costBreacks as $cost_breack)
                        <div class="p-1 cost-user bg-sa-4 bo-sa-1-2 rounded-2 bo-sa-1  text-center" style="width: 98%;margin-left: 1%">

                                <div class="d-flex justify-content-between my-1 align-items-center">
                                    <span class=" mx-1 my-font-IYM my-f-11 co-sa-2"> مقدار پرداختی :{{number_price($cost_breack->price)}}</span>
                                    <span class=" mx-1 my-font-IYM my-f-11 co-sa-2">({{StatusCostBreack($cost_breack->status)}}) {{$cost_breack->user->name}} <i class="bi bi-play-circle my-f-13"></i> </span>
                                </div>
                                <div class="d-flex justify-content-start my-1 align-items-center">
                                    <button @click="open_edit_cost('{{$cost_breack->id}}', '{{$cost_breack->price}}')" class="btn-sa-vl text-decoration-none my-f-11-i my-font-IYM-i mx-1">ویرایش <i class="bi bi-pen my-f-12"></i> </button>
                                    {{-- <form action="{{route('panel.cost.admin.edit.status.yes')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="cost_id" value="{{$cost_breack->id}}"/>
                                        <button type="submit" class="btn-sa-l text-decoration-none my-f-11-i my-font-IYM-i mx-1">   تایید <i class="bi bi-check-circle my-f-12"></i> </button>
                                    </form> --}}
                                    <a class="btn-sa-l text-decoration-none my-f-11-i my-font-IYM-i mx-1" href="{{route('panel.cost.admin.edit.status.yes', $cost_breack->id)}}"> تایید <i class="bi bi-check-circle my-f-12"></i> </a>

                                    {{-- <form action="{{route('panel.cost.admin.edit.status.no')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="cost_id" value="{{$cost_breack->id}}"/>
                                        <button type="submit" class="btn-sa-l text-decoration-none my-f-11-i my-font-IYM-i mx-1">عدم تایید <i class="bi bi-x-circle my-f-12"></i> </button>
                                    </form> --}}
                                    <a class="btn-sa-l text-decoration-none my-f-11-i my-font-IYM-i mx-1" href="{{route('panel.cost.admin.edit.status.no', $cost_breack->id)}}">عدم تایید <i class="bi bi-x-circle my-f-12"></i> </a>

                                </div>

                            </div>

                        @empty
                        <div class="d-flex justify-content-center align-items-center w-100 h-100">

                            <x-none-data></x-none-data>
                        </div>

                        @endforelse



                    </div>

                    <div class="w-100 p-2 bg-sa-3 bo-sa-1 d-flex justify-content-between align-items-center border-bottom-0 border-top-0 ">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1">  جمع کل هزینه :<span class="my-f-11 my-font-IYL" >{{number_price($cost->total_price)}} <x-to></x-to></span></span>
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1"> <span class="my-f-11 my-font-IYL" > مهلت پرداختی : {{jdate($cost->exp_date)->format('%d، %B  %Y')}}</span>  </span>
                    </div>
                    <div class="w-100 p-1 bg-sa-3 bo-sa-1 border-top-0 d-flex justify-content-center  align-items-center rounded-bottom-2">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYB my-f-12 co-sa-1">  نوع هزینه : {{$cost->category->name}}</span>
                    </div>

                </div>

            @empty
            <x-none-data></x-none-data>

            @endforelse



        </div>
    </x-base-page>


</x-base>
<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ایجاد هزینه جدید برای ساختمان</p>
        <p class="my-font-IYL my-f-12 mt-2 pt-0 text-center co-sa-1">مشخصات هزینه</p>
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
        <script type="text/javascript">
            $(document).ready(function() {
                $('#date_cost_public').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
            });
        </script>

        <form class="upload-form" :action="(type_cost == 'public')? '/panel/costs/admin/new' : '/panel/costs/admin/new/private'" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="title_cost_public" class="label-sa">موضوع هزینه</label>
                    <input type="text" name="title" value="{{old('title')}}" v-model="cost_request_title" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="title_cost_public">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="ms-1">
                    <label class="label-sa" for="select_user_category">
                        دسته هزینه
                    </label>
                    <select v-model="cost_request_category"  class="select-sa" name="category_id" id="select_user_category" aria-label="Default select example">
                        @forelse (categoryAll() as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @empty
                            <option>خطا در خواندن اطلعات</option>
                        @endforelse
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="body_cost_public" class="label-sa">توضیحات هزینه</label>
                <input v-model="cost_request_desc" type="body" name="body" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="body_cost_public">
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="d-flex justify-content-between align-items-center">

                <div class="mb-3 me-1">
                    <label for="date_cost_public" class="label-sa">مهلت پرداخت </label>
                    <input type="text" name="exp_date" value="{{old('exp_date')}}" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public">
                    @error('exp_date')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 ms-1">
                    <label for="totla_cost_public" class="label-sa">هزینه کل انجام شده</label>
                    <input v-model="cost_request_price" type="text" name="total_price" value="{{old('total_price')}}" class="input-sa my-f-13-i" placeholder="500,000" onkeyup="separateNum(this.value,this);" id="totla_cost_public">

                    @error('total_price')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

            </div>
            <p class="co-sa-1 my-f-10 my-font-IYM text-end mb-1 p-0">در صورتی که به جای عدد حروف وارد شود یا عدد فارسی وارد شود برای کاربر مورد نظر مقدار صفر ثبت می شود</p>

            <div>
                <div class="d-flex mb-1">
                    <div dir="rtl" class="d-flex w-100 ms-1 my-3 bg-sa-3 bo-sa-1-2 p-2 rounded-2 justify-content-between align-items-center">
                        <label class="label-sa-b" for="cut_cost_1">
                            هزینه عمومی
                        </label>
                        <input class="form-check-input bg-sa-1" type="radio" v-model='type_cost' name="type" id="cut_cost_1" value="public" checked>
                    </div>

                    <div dir="rtl" class="d-flex w-100 me-1 my-3 bg-sa-3 bo-sa-1-2 p-2 rounded-2 justify-content-between align-items-center">

                        <label class="label-sa-b" for="cut_cost_2">
                            هزینه خصوصی
                        </label>
                        <input class="form-check-input bg-sa-1" type="radio" v-model='type_cost' name="type" id="cut_cost_2" value="private">
                    </div>
                </div>

                <div v-if="type_cost == 'private'" class="mt-1">
                    <label class="label-sa" for="select_user_priavte_cost">
                         انتخاب فرد
                    </label>
                    <select class="select-sa" name="user_id" id="select_user_priavte_cost" aria-label="Default select example">
                        @forelse (myUserWorld() as $user)
                            <option value="{{$user->id}}">{{$user->name}}</option>
                        @empty
                            <option>خطا در خواندن اطلعات</option>
                        @endforelse
                    </select>
                </div>


                @error('type')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <x-chech-box name="file_upload" title="اپلود تصاویر" vmodel="status_file_upload"></x-chech-box>
            <div class="p-3 bo-sa-1-2 rounded-2 " v-show="status_file_upload">

                <div>

                    <x-file-input name="img_cost" class="mx-2" title="برای اپلود تصویر هزینه این را کلیک یا درگ کنید"></x-file-input>
                    @error('img_cost')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div>

                    <x-file-input name="img_pay" class="mx-2" title="برای اپلود رسید پرداخت هزینه در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                    @error('img_pay')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">انتخاب افراد برای  ثبت هزینه</p>
        <hr>
        <div class="form-check">
            <input class="form-check-input bg-sa-1" type="radio" v-model="price_cost" name="type" id="cut_cost_3" value="auto" checked>
            <label class="label-sa-b" for="cut_cost_3">
                تقیسم بندی هزینه دستی
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input bg-sa-1" type="radio" v-model="price_cost" name="type" id="cut_cost_4" value="input">
            <label class="label-sa-b" for="cut_cost_4">
                تقیسم بندی هزینه مساوی
            </label>
        </div>
        <div v-if="price_cost == 'auto'" class="overflow-y-scroll p-1" style="max-height: 350px;">
            <form action="{{route('panel.cost.admin.new.user.public')}}" method="POST">
                @csrf
                @foreach (myUserWorld() as $user)

                    <div class="p-1 rounded-2 my-3 bo-sa-1">

                        <p class="my-font-IYM my-f-12 co-sa-1 text-end m-0 p-0">{{$user->name}}</p>
                        <input type="hidden" name="cost_id" :value="cost_id">
                        <input type="hidden" name="mobile[]" value="{{$user->mobile}}">
                        <div class="form-check">
                            <label class="label-sa" for="cost_user_{{$user->id}}">
                                میزان پرداختی (اجباری)
                            </label>
                            <input type="text" name="price[]" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="میزان هزینه" id="cost_user_{{$user->id}}">
                        </div>
                        <div class="form-check">
                            <label class="label-sa" for="body_user_{{$user->id}}">
                                توضیحات هزینه (اختیاری)
                            </label>
                            <input type="text" name="body[]" class="input-sa my-f-13-i" placeholder="میزان هزینه" id="body_user_{{$user->id}}">
                        </div>

                    </div>

                @endforeach
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                        </form>
        </div>
        <div v-else>
            <form action="{{route('panel.cost.admin.new.user.public.auto')}}" method="POST">
                @csrf
                <input type="hidden" name="cost_id" :value="cost_id">
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف داده های هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف این مورد ریز هزینه های کاربران این هزینه هم پاک می شود</p>
            <form action="{{route('panel.cost.admin.delete')}}" method="POST">
                @csrf
                <input type="hidden" name="cost_id" :value="cost_id">

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>



    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">                ویرایش قیمت هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <form action="{{route('panel.cost.admin.edit')}}" method="POST">
                @csrf
                <input type="hidden" name="cost_id" :value="id_edit_cost">
                <label for="totla_cost_public" class="label-sa">میزان هزینه</label>
                <input type="text" name="total_price" class="input-sa my-f-13-i" placeholder="500,000" onkeyup="separateNum(this.value,this);" v-model="price_edit_cost" id="totla_cost_public">
                @error('total_price')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                ویرایش لینک پرداخت</p>
        <hr>
        <div class="p-1 rounded-2 bg-sa-4 shadow text-center my-font-IYL my-f-10 my-2 co-sa-1" dir="rtl">

            @if (myWorld()->link_pay)
                لینک فعال: <b class="my-font-IYB co-sa-1">{{myWorld()->link_pay}}</b>
            @else
                در حال حاضر لینکی فعال نیست
            @endif

        </div>
        <div class=" p-1" style="max-height: 350px;">
            <form action="{{route('panel.cost.admin.edit.link')}}" method="POST">
                @csrf
                <label for="totla_cost_public" class="label-sa">لینک پرداخت زیرن پال </label>
                <input type="text" name="cost_id" class="input-sa my-f-13-i"  >
                @error('cost_id')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>
        </div>

    </div>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">تصاویر مربوط به قبض مورد نظر</p>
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

    <div class="new-cost-public-page-7 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلاعات</div>
            <div class="loader my-4"></div>
        </div>

    </div>

    <div class="new-cost-public-page-8 page-open bg-white rounded-2 p-2">

        <p dir="rtl" class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">                خطا...!  </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> دریافت داده با خطا مواجه شده است</p>

                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>

    </div>

    <div class="new-cost-public-page-9 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">درخواست های تایید شده مدیریت برای ایجاد هزینه</p>
        <hr>
        <div class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 550px;min-height: auto">
            @forelse ($cost_request as $cost)
                <div class="p-2 bo-sa-5-2 rounded-2 my-2">
                    <p class="my-f-12 my-font-IYM co-sa-1 text-center ">{{$cost->title}}</p>
                    <p class="text-end my-f-11 my-font-IYM co-sa-1">توضیحات هزینه :‌{{$cost->desc}}</p>
                    <p class="text-end my-f-11 my-font-IYM co-sa-1">حدود هزینه :‌{{$cost->price}}</p>
                    <p class="text-end my-f-11 my-font-IYM co-sa-1">حدود زمان :‌{{$cost->time}}</p>
                    <p class="text-end my-f-11 my-font-IYM co-sa-1">دسته هزینه  :‌{{$cost->category->name}}</p>
                    <button type="button" class="btn-sa-vl btn-lg mx-2" @click="new_cost_admin('{{$cost->title}}', '{{$cost->desc}}', '{{$cost->price}}', '{{$cost->time}}', '{{$cost->category->id}}', '{{$cost->id}}')">ساختن <i class="bi bi-pencil-square my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>
            @empty
                <x-none-data></x-none-data>
            @endforelse
            </div>

                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-10 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">افزودن یک ساکن جدید</p>
        <p class="my-font-IYL my-f-12 mt-2 pt-0 text-center co-sa-1">مشخصات هزینه</p>
        <hr>
        <div @click="open_user_list_cost_price_box" class="p-1 bg-sa-1 n-s rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">ایجاد دسته ای ساکنین</span>
        </div>
        <div id="menu_list_cost_price_box" class="menu-profile  p-2" >
            <form action="{{route('panel.cost.admin.user.box')}}" method="post">
                @csrf
                <input type="hidden" name="cost_id" :value="user_voter_ids">
                <div style="height: 300px;max-height: 300px" class="overflow-y-scroll p-2">
                    <div v-for="(item, index) in  user_id_search_all_temp" class="bo-sa-1 p-2 rounded-2 my-3">
                        <label for="search_name_user" class="label-sa"> کاربر : @{{item.name}} </label>
                        <input onkeyup="separateNum(this.value,this);" type="text" id="search_name_user" name="price[]"  class="input-sa my-f-13-i" placeholder="  میزان هزینه این ساکن...">
                        <input type="hidden" name="user_id[]" :value="item.id">
                    </div>
                </div>

                <p class="co-sa-1 my-f-10 my-font-IYM text-end m-0 p-0">در صورتی که به جای عدد حروف وارد شود یا عدد فارسی وارد شود برای کاربر مورد نظر مقدار صفر ثبت می شود</p>

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>
        </div>
        <div @click="open_user_list_cost_price_box_auto" class="p-1 bg-sa-1 n-s rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center" >
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">ایجاد اتومات ساکنین</span>
        </div>
        <div id="menu_list_cost_price_box_auto" class="menu-profile  p-2"    style="display: none;height: auto!important" >
            <div class=" p-2 rounded-2 my-3">
                <label for="search_name_user_auto" class="label-sa"> جمع کل قیمت </label>
                <input dir="rtl" v-model="price_auto_new_user" type="text" id="search_name_user_auto"  class="input-sa my-f-13-i" placeholder="لطفا مبلغ کل که قرار است بین ساکنین جدید تقیسم شود را وارد کنید">
                <p class="co-sa-1 my-f-10 my-font-IYM text-end m-0 p-0">درصورتی که ۵ کاربر جدید دارید و هر فرد 100,000 هزار تومان باید بپردازد جمع کل باید 500,000 هزار تومان وارد شود</p>
            </div>
            <div>
                <p dir="rtl" class="text-end co-sa-1 my-font-IYM my-f-10">جمع کل هزینه : <span class="p-1 rounded-1 bg-sa-6">@{{formatNumber(price_auto_new_user)}}</span></p>
                <p dir="rtl" class="text-end co-sa-1 my-font-IYM my-f-10">تعداد کاربران جدید : <span class="p-1 rounded-1 bg-sa-6">@{{user_id_search_all_temp.length}}</span></p>
                <p dir="rtl" class="text-end co-sa-1 my-font-IYM my-f-10">سهم هر کاربر : <span class="p-1 rounded-1 bg-sa-7">@{{formatNumber(price_auto_new_user/user_id_search_all_temp.length) }}</span></p>
            </div>
            <button type="button" @click="auth_price_new_user" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            {{-- <form action="{{route('panel.cost.admin.user.box')}}" method="post">
                @csrf
                <input type="hidden" name="cost_id" :value="user_voter_ids">
                <div style="height: 300px;max-height: 300px" class="overflow-y-scroll p-2">

                </div>


                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form> --}}
        </div>
        <div @click="open_user_list_cost_price" class="p-1 bg-sa-1 n-s rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">ایجاد تکی ساکن</span>
        </div>
        <div id="menu_list_cost_price" class="menu-profile" style="display: none">


            <div class="input-group mb-3 d-flex justify-content-between align-items-center">
                <label for="search_name_user" class="label-sa">جستوجو نام ساکن</label>
                <input type="text" id="search_name_user" v-model="input_search" @keyup="search_name_user_for_cost" class="input-sa my-f-13-i" placeholder="نام ساکن را تایپ کنید...">
            </div>
            <div v-if="user_id_search_all.length" class="d-flex flex-wrap" dir="rtl">
                <div v-for="(user, index) in user_id_search_all" class="m-1 item-search-user" :key="index">
                    <p class="my-font-IYL my-f-9 co-sa-1 p-2 my-pointer bg-sa-6 bo-sa-1 rounded-1" @click="set_user_id(user.id, user.name)">@{{user.name}}</p>
                </div>
            </div>
            {{-- <div v-else class="d-flex flex-wrap" dir="rtl">
                <div v-for="(user, index) in temp_zuns" class="m-1 item-search-user" :key="index">
                    <p class="my-font-IYL my-f-9 co-sa-1 p-2 my-pointer bg-sa-6 bo-sa-1 rounded-1" @click="set_user_id(user.id)">@{{user.name}}</p>
                </div>
            </div> --}}

            <form v-if="status_user_search" action="/panel/costs/admin/new/cost/one" method="POST">
                <div v-if ="id_user_search != 0">
                    @csrf
                    <input type="hidden" name="id" v-model="id_user_search">
                    <input type="hidden" name="cost_id" v-model="user_voter_ids">
                    <div class="mb-3 ms-1">
                        <label for="totla_cost_public" class="label-sa">هرینه برای @{{id_user_search_name}}</label>
                        <input type="text" name="txt" value="{{old('total_price')}}" class="input-sa my-f-11-i" placeholder="500,000" onkeyup="separateNum(this.value,this);" id="totla_cost_public">
                        @error('txt')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>
            </form>

        </div>



    </div>

    <div class="new-cost-public-page-11 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">                حذف درخواست هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با ساختن درخواست تایید شده توسط مدیریت یا رای گیری بعد از تایید این درخواست حذف خواهد شد. آیا از این عمل اطمینان دارید؟</p>
                <button @click="ok_delete_cost_request" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

</x-page-alert>
<x-show-msg></x-show-msg>

@endsection

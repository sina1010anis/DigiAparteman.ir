@extends('panel.page')

@section('index')

<x-base>

    <x-base-bare>


        <a href="{{route('panel.cost.admin.index')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none text-center  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های عمومی
        </a>

        <a href="{{route('panel.cost.admin.index_private')}}" class="my-f-15 co-sa-1  text-decoration-none text-center my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            هزینه های خصوصی
        </a>

    </x-base-bare>

    <x-title-page title="هزینه های عمومی" desc="تمامی هزینه های عمومی ساختمان" icon="bi-building"></x-title-page>

    <x-btn-page>

        <span @click="open_payment_page_cost" class="w-100 bo-sa-1 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-credit-card mx-2 co-sa-1  my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 ">پرداختی هزینه ها</span>
            <span class="count-data d-flex justify-content-center align-items-center my-f-10 overflow-hidden rounded-1 bg-sa-7 co-sa-1">{{$payments->count()}}</span>
        </span>

        <span @click="open_page_cal" class="w-100 my-1 bo-sa-1 w-100 p-1 bo-sa-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-calculator mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1">محاسبه شارژ</span>
        </span>

        <span @click="new_cost_admin_vote" class="w-100 my-1 p-1 bo-sa-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-node-plus mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >درخواست آرا</button>
        </span>

        <span @click="new_cost_adminـone" class="w-100 my-1 p-1 bo-sa-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-plus-circle mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" > ایجاد هزینه</button>
        </span>

        <span @click="open_save_page_cost" class="w-100 my-1 p-1 bo-sa-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-floppy mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >هزینه های ذخیره شده</button>
        </span>

        <span @click="edit_status_by_user" class="w-100 my-1 p-1 bo-sa-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-ui-checks mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >تغییر وضعیت بر اساس کاربر</button>
        </span>

        <span @click="new_cost_admin_link" class="w-100 my-1 p-1 bo-sa-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-link-45deg mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" > اطلاعات پرداخت</button>
        </span>

    </x-btn-page>

    <x-base-search>
        <x-form-search name="search_global_1" placeholder=" نام هزینه..." route="{{route('panel.cost.admin.index')}}"></x-form-search>
        <x-form-search name="search_global_3" placeholder=" نام کاربر..." route="{{route('panel.cost.admin.index')}}"></x-form-search>
    </x-base-search>

    <x-base-page>
        <x-slot:page>
            {{$costs_public->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <div class=" col-12 text-center p-2 rounded-2" style="height: 85vh">

            @forelse ($costs_public as $cost)

                <div class="p-2">
                    <div dir="rtl" class="w-100 p-2 bo-sa-1 bg-sa-3 border-bottom-0 my-pointer d-none d-md-flex justify-content-between rounded-0 rounded-top-2 align-items-center">
                        <div>
                            <i class="bi bi-caret-left-fill co-sa-1 my-f-12 mx-1"></i>
                            <span @click="open_cost_public_admin('{{$cost->id}}')"  class="my-font-IYM-i co-sa-1 bg-sa-4 rounded-1 p-1 my-f-11-i my-2">{{$cost->title}}</span>
                            @if ($cost->costBreacks->count() != 0)

                                <span class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-10-i mx-1 my-2">
                                    @if ($cost->costBreacks->where('status', '!=', 2)->count() == 0)

                                        هزینه بسته

                                    @else

                                        هزینه باز

                                    @endif
                                </span>

                            @else

                                <span class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-10-i mx-1 my-2">
                                    بدون کاربر
                                </span>

                            @endif
                        </div>
                        <div class="d-flex">
                            <button class="btn-sa-vvl  mx-1" @click="open_save_page('{{$cost->id}}')"> <i class="bi bi-floppy"></i> ذخیره هزینه</button>
                            <button class="btn-sa-h  mx-1" @click="open_delete_cost('{{$cost->id}}')"> <i class="bi bi-trash3"></i> حذف</button>
                            @if (count($cost->costBreacks) == 0)
                                <button class="btn-sa-vl  mx-1" @click="open_new_user_for_cost_public('{{$cost->id}}')"> <i class="bi bi-person-plus"></i> ایجاد افراد</button>

                            @elseif (count($cost->costBreacks) < count(myUserWorld()))
                                <button class="btn-sa-vl  mx-1" @click="open_new_user_for_cost_publicـone('{{$cost->id}}')"> <i class="bi bi-plus-lg"></i>  ساکن جدید  </button>
                            @endif
                            <i class="bi bi-box-arrow-in-up-right bg-sa-4 rounded-1 p-1 co-sa-1 my-f-15"></i>
                        </div>

                    </div>

                    <div  dir="rtl" class="w-100 p-2 bo-sa-1 bg-sa-3 border-bottom-0 my-pointer d-flex d-md-none flex-column rounded-0 rounded-top-2 align-items-start">
                        <div dir="rtl" class="d-flex justify-content-between align-items-center w-100">
                            <div class="d-flex justify-content-end align-items-center">
                                <i class="bi bi-caret-left-fill co-sa-1 my-f-12 mx-1"></i>
                                <span @click="open_cost_public_admin('{{$cost->id}}')" class="my-font-IYM-i co-sa-1 bg-sa-4 rounded-1 p-1 my-f-11-i my-2">{{$cost->title}}</span>
                                @if ($cost->costBreacks->count() != 0)

                                    <span class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-9-i mx-1 my-2">
                                        @if ($cost->costBreacks->where('status', '!=', 2)->count() == 0)

                                            هزینه بسته

                                        @else

                                            هزینه باز

                                        @endif
                                    </span>

                                @else

                                    <span class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-9-i mx-1 my-2">
                                        بدون کاربر
                                    </span>


                                @endif
                            </div>

                            <div class="d-flex justify-content-start">

                                <i class="bi bi-box-arrow-in-up-right my-f-10 co-sa-1 bg-sa-4 p-1 rounded-1"></i>
                            </div>

                        </div>
                        <div class="d-flex my-2 flex-wrap">

                            <button class="btn-sa-h  m-1" @click="open_delete_cost('{{$cost->id}}')"> <i class="bi bi-trash3"></i> حذف</button>
                            <button class="btn-sa-vvl  m-1" @click="open_save_page('{{$cost->id}}')"> <i class="bi bi-floppy"></i> ذخیره هزینه</button>
                            @if (count($cost->costBreacks) == 0)
                                <button class="btn-sa-vl  m-1" @click="open_new_user_for_cost_public('{{$cost->id}}')"> <i class="bi bi-person-plus"></i> ایجاد افراد</button>

                            @elseif (count($cost->costBreacks) < count(myUserWorld()))
                                <button class="btn-sa-vl  m-1" @click="open_new_user_for_cost_publicـone('{{$cost->id}}')"> <i class="bi bi-plus-lg"></i>  ساکن جدید  </button>
                            @endif
                        </div>

                    </div>


                    <div class="w-100 p-2 bg-sa-3 bo-sa-1 d-flex justify-content-between align-items-center border-bottom-0 border-top-0 ">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1">  جمع کل هزینه :<span class="my-f-11 my-font-IYL" >{{number_price($cost->total_price)}} <x-to></x-to> </span></span>
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 co-sa-1"> مهلت پرداختی : <span class="my-f-11 my-font-IYL" >{{jdate($cost->exp_date)->format('%d، %B  %Y')}} </span></span>
                    </div>

                    <div class="w-100 p-1 bg-sa-3 bo-sa-1 border-top-0 d-flex justify-content-center  align-items-center rounded-bottom-2">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-12 co-sa-1">  نوع هزینه : {{$cost->category->name}}</span>
                    </div>

                </div>



            @empty
            <div class="d-flex justify-content-center align-items-center w-100 h-100">

                <x-none-data></x-none-data>
            </div>
            @endforelse



        </div>
    </x-base-page>

</x-base>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4 pt-0">

        <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">ایجاد هزینه جدید برای ساختمان</p>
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
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="ms-1">
                    <label class="label-sa" for="select_user_category">
                        دسته هزینه
                    </label>
                    <select v-model="cost_request_category" value="{{old('category_id')}}" class="select-sa" name="category_id" id="select_user_category" aria-label="Default select example">
                        @forelse (categoryAll() as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @empty
                            <option>خطا در خواندن اطلعات</option>
                        @endforelse
                    </select>
                </div>
                <div class="me-1">
                    <label for="title_cost_public" class="label-sa">موضوع هزینه</label>
                    <input type="text" name="title" value="{{old('title')}}" v-model="cost_request_title" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="title_cost_public">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


            </div>
            <div class="mb-0">
                <label for="body_cost_public" class="label-sa">توضیحات هزینه</label>
                <input v-model="cost_request_desc" type="body" name="body" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="body_cost_public">
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="mb-1 ms-1">
                    <label for="totla_cost_public" class="label-sa">هزینه کل  <x-to></x-to> (عدد لاتین وارد شود)</label>
                    <input v-model="cost_request_price" type="text" name="total_price" value="{{old('total_price')}}" class="input-sa my-f-13-i" placeholder="500,000" onkeyup="separateNum(this.value,this);" id="totla_cost_public">

                    @error('total_price')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="mb-1 me-1">
                    <label for="date_cost_public" class="label-sa">مهلت پرداخت </label>
                    <input type="text" name="exp_date" value="{{old('exp_date')}}" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public">
                    @error('exp_date')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

            </div>

            <div>
                <div dir="rtl" class="d-flex">

                    <div class="d-flex w-100 me-1 my-1 bg-sa-3 bo-sa-1 p-2 rounded-2 justify-content-between align-items-center">

                        <label class="label-sa-b" for="cut_cost_2">
                            هزینه خصوصی
                        </label>
                        <input class="form-check-input bg-sa-1" type="radio" v-model='type_cost' name="type" id="cut_cost_2" value="private">
                    </div>
                    <div  class="d-flex w-100 ms-1 my-1 bg-sa-3 bo-sa-1 p-2 rounded-2 justify-content-between align-items-center">
                        <label class="label-sa-b" for="cut_cost_1">
                            هزینه عمومی
                        </label>
                        <input class="form-check-input bg-sa-1" type="radio" v-model='type_cost' name="type" id="cut_cost_1" value="public" checked>
                    </div>

                </div>

                <div v-if="type_cost == 'private'" class="">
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
            <x-chech-box name="file_upload" title="آپلود تصاویر" vmodel="status_file_upload"></x-chech-box>
            <div class=" rounded-2 " v-show="status_file_upload">

                <div class="d-flex justify-content-center align-items-center">

                    <div class="w-50">

                        <x-file-input name="img_cost" class="mx-2" title="برای اپلود تصویر هزینه این را کلیک یا درگ کنید"></x-file-input>
                        @error('img_cost')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="w-50">

                        <x-file-input name="img_pay" class="mx-2" title="برای اپلود رسید پرداخت هزینه در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید"></x-file-input>
                        @error('img_pay')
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

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s">انتخاب افراد برای ثبت هزینه</p>
        <hr class="mb-2">


        <div @click="open_user_list" class="p-1 bg-sa-1 rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3 n-s">تقسیم بندی مساوی بین همه ساکنین</span>
        </div>
        <div id="list_user" style="height: auto;" class="w-100 list-profile overflow-y-scroll bo-sa-1 rounded-2 ">
            <div class="p-2">

                <p dir="rtl" class="my-font-IYM my-f-10 pb-0 text-end co-sa-1 text-js text-ju"> <i class="bi bi-caret-left-fill"></i> در صورت تایید بین همه ساکنین حاضر بر اساس قیمت کل هزینه اعلام شده تقیسم بندی کاملا مساوی انجام خواهد شد.  </p>
                <form action="{{route('panel.cost.admin.new.user.public.auto')}}" method="POST">
                    @csrf
                    <input type="hidden" name="cost_id" :value="cost_id">
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>

                </form>
            </div>

        </div>

        <div @click="open_role_list" class="p-1 bg-sa-1 mt-2 rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3 n-s">تقسیم بندی دلخواه بین همه ساکنین</span>
        </div>
        <div  id="list_roles" style="display: none;height: auto;" class="w-100 list-profile   bo-sa-1 rounded-2" >
            <div class="p-2">
                <p dir="rtl" class="my-font-IYM my-f-10 pb-0 text-end co-sa-1 text-js text-ju"> <i class="bi bi-caret-left-fill"></i> در این بخش بین تمام ساکنین حاضر در ساختمان باید هزینه تخصیص داده شود (درصورت نبود یک یا چند کاربر در پرداخت این هزینه میتواند مقدار پرداختی را صفر '0' قرار دهید.)</p>
                <form action="{{route('panel.cost.admin.new.user.public')}}" method="POST">
                    @csrf
                    <div style="height: 250px!important;max-height: 250px!important" class="overflow-y-scroll my-3 p-1 bg-sa-6 rounded-1 shadow">
                        @foreach (myUserWorld() as $user)

                            <div class="p-1 rounded-2 my-3 bo-sa-1" >

                                <p class="my-font-IYM my-f-12 co-sa-1 text-end m-0 p-0">{{$user->name}}</p>
                                <input type="hidden" name="cost_id" :value="cost_id">
                                <input type="hidden" name="mobile[]" value="{{$user->mobile}}">
                                <div class="form-check">
                                    <label class="label-sa" for="cost_user_{{$user->id}}">
                                        میزان پرداختی (اجباری) <x-to></x-to>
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
                    </div>
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>
        </div>

        <div @click="open_role_new" class="p-1 bg-sa-1 rounded-1 mb-1 mt-2 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3 n-s">تقسیم بندی دلخواه بین ساکنین دلخواه</span>
        </div>
        <div id="list_roles_new" style="display: none;" class="w-100 list-profile mt-1 overflow-y-scroll bo-sa-1 rounded-2 " >
            <div class="p-2">
                <p dir="rtl" class="my-font-IYM my-f-10 pb-0 text-end co-sa-1 text-js text-ju"> <i class="bi bi-caret-left-fill"></i> تقسیم هزینه بین ساکنین دلخواه با میزان دلخواه (درصورتی که عدد وارد نشود یا عدد فارسی وارد شود میزان پرداختی 0 لحاظ می شود)</p>
                <form action="{{route('panel.cost.admin.new.user.select')}}" method="POST">
                    @csrf
                    <div style="height: 250px!important;max-height: 250px!important" class="overflow-y-scroll my-3 p-1 bg-sa-6 rounded-1 shadow">
                        <input type="hidden" name="cost_id" :value="cost_id">
                        @foreach (myUserWorld() as $user)

                            <div class="p-1 rounded-2 my-3 bo-sa-1" >

                                <p class="my-font-IYM my-f-12 co-sa-1 text-end m-0 p-0">{{$user->name}}</p>
                                <input type="hidden" name="data[]" value="{{$user->mobile}}">
                                <div class="form-check">
                                    <label class="label-sa" for="cost_user_{{$user->id}}">
                                        میزان پرداختی <x-to></x-to>
                                    </label>
                                    <input type="text" name="data[]" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="میزان هزینه" id="cost_user_{{$user->id}}">
                                </div>

                            </div>

                        @endforeach
                    </div>
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>
        </div>

        <div @click="open_list_home" class="p-1 bg-sa-1 rounded-1 mb-1 mt-2 d-flex my-pointer justify-content-between align-items-center ">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3 n-s">ایجاد ساکنین برای هزینه با فایل اکسل</span>
        </div>
        <div id="list_home" style="display: none; height: auto;" class="w-100 list-profile  bo-sa-1 rounded-2 " >
            <div class="p-2">
                <p dir="rtl" class="my-font-IYM my-f-10 pb-0 text-end co-sa-1 my-2 text-js text-ju"> <i class="bi bi-caret-left-fill"></i> ایجاد ساکنین برای هزینه با فایل اکسل </p>
                <div style="height: 250px!important;max-height: 250px!important" class="overflow-y-scroll p-2">
                    <div dir="rtl">
                        <div>
                            <div>
                                <label for="formFile" class="form-label label-sa my-font-IYL my-f-10 co-sa-1">برای انتخاب فایل اکسل کیلک کنید یا فایل را در این بخش رها کنید</label>
                                <input class="input-sa bg-sa-4 file-upload-excel" type="file" @change="preview_files" >
                            </div>

                        </div>
                        <div class="p-1 rounded-1 bo-sa-1">
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">توجه :</p>
                            <span class="my-f-10 my-font-IYL co-sa-1">فرمت فایل اکسل باید به شکل زیر باشد <a href="{{route('panel.sample.excel', ['name' => 'add_cost.xlsx'])}}" class="btn-sa-vvl">  <i class="bi bi-file-earmark-excel"></i> دانلود نمونه فایل   </a></span>
                            <div class="my-2">
                                <table class="table table-bordered">
                                    <thead>
                                <tr>
                                    <th class=" my-f-11 my-font-IYM co-sa-1">میزان پرداختی</th>
                                    <th class=" my-f-11 my-font-IYM co-sa-1">شماره همراه</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">250000</td>
                                    <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">*******0915</td>
                                </tr>
                                <tr>
                                    <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">250000</td>
                                    <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">*******0993</td>
                                </tr>
                                </tbody>

                                </table>
                            </div>
                            <span class="my-f-10 my-font-IYL co-sa-1">فرمت قابل قبول برای ایجاد فقط xlsx است</span>
                            <br>
                            <span class="my-f-10 my-font-IYL co-sa-1">میزان پرداختی وارد شده باید به <x-to></x-to> باشد</span>
                            <br>
                            <span class="my-f-10 my-font-IYL co-sa-1">نیازی به وارد کردن سطر اول که عبارت شماره همراه و میزان پرداختی است نیست، فقط توجه داشته باشید که سطر اول از سمت چپ شماره همراه و دومین سطر از سمت چپ میزان پرداختی  باید باشد</span>
                            <br>
                            <span class="my-f-10 my-font-IYL co-sa-1">شماره کاربران رد می شود در صورتی که شماره تکراری باشد - شماره عضو ساختمان دیگری باشد - فرمت شماره درست نباشد - شماره دارای حروف باشد - عدد ها فارسی وارد شده باشد</span>
                        </div>
                        <div class="d-flex justify-content-end">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_file_excel_cost"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
            </div>
        </div>

        <div @click="open_if_mode" class="p-1 bg-sa-1 rounded-1 mb-1 mt-2 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3 n-s">ایجاد ساکنین با حالت شرطی</span>
        </div>
        <div id="if_mode" style="display: none;height: auto;" class="w-100 list-profile overflow-y-scroll bo-sa-1 rounded-2" >
            <div class="p-2">
                <div class="my-2">
                    <label for="select_user_by_edit" class="label-sa">انتخاب نوع شرط: </label>
                    <select v-model="value_if_mode_cost_add_user" @change="set_if_mode" class="select-sa" name="category_id" id="select_user_by_edit">
                        <option v-for="(item, index) in featrue_if_mode_add_user_for_cost" dir="rtl" :value="index">@{{item}}</option>
                    </select>
                </div>

                <div  class="p-1 ">
                    <form action="{{route('panel.cost.admin.if.mode')}}" method="post">
                        @csrf
                        <input type="hidden" :value="cost_id" name="cost_id">
                        <div style="height: auto;max-height: 150px!important" id="if_modes" class="overflow-y-scroll mb-0 my-2 p-1">

                        </div>
                        <div dir="rtl" class="my-f-10 my-font-IYL co-sa-1 mt-0">با توجه به هزینه اعلام شده و تعداد کاربران پیدا شده بین تمام الان ها میزان مساوی تقسیم می شود در صورت تغییر میتواند پس از ساختن ویرایش کنید.</div>
                        <br>
                        <button v-if="id_if_mode.length" type="submit" class="btn-sa-vl my-2 btn-lg mx-2"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                    </form>

                </div>
            </div>

        </div>

        <button type="button" class="btn-sa-vvl mt-2 btn-lg mt-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف داده های هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-3 my-f-15-i"></i> با حذف این مورد ریز هزینه های کاربران این هزینه هم پاک می شود</p>
            <form action="{{route('panel.cost.admin.delete')}}" method="POST">
                @csrf
                <input type="hidden" name="cost_id" :value="cost_id">

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="bo-sa-1 page-error-one-format-excel page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> امکان آپلود غیر از فایل اکسل وجود ندارد، فرمت های مجاز xlsx </p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_yoy">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="bo-sa-1 page-error-one-size-excel page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> امکان آپلود فایل با حجم بالاتر از 5 مگابایت ممکن نسیت، در صورت نیاز میتوانید فایل اکسل خود را تقسیم به چند فایل کنید و یکی یکی اپلود کنید</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_yoy_2">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-4 bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                ویرایش قیمت هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <form action="{{route('panel.cost.admin.edit')}}" method="POST">
                @csrf
                <input type="hidden" name="cost_id" :value="id_edit_cost">
                <label for="totla_cost_public" class="label-sa">میزان هزینه</label>
                <input type="text" name="total_price" class="input-sa my-f-13-i" placeholder="500,000" onkeyup="separateNum(this.value,this);" v-model="price_edit_cost" id="totla_cost_public">
                <p dir="rtl" class="my-font-IYL my-f-10 m-0 p-0 py-1 co-sa-1"> در صورتی که حروف یا عدد فارسی وارد کنید به صورت خودکار میزان هزینه 0 لحاظ می شود</p>
                @error('total_price')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

        <p class="my-2 my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1"> ویرایش اطلاعات پرداخت</p>
        <hr>
        <div class="p-1 rounded-2 bg-sa-4 shadow text-center my-font-IYL my-f-10 my-2 co-sa-1" dir="rtl">

            @if (myWorld()->link_pay)
                اطلاعات پرداختی: <b class="my-font-IYB co-sa-1">{{myWorld()->link_pay}}</b>
            @else
                در حال حاضر اطلاعات پرداخت فعال نیست
            @endif

        </div>
        <div class=" p-1" style="max-height: 300px;">
            <form action="{{route('panel.cost.admin.edit.link')}}" method="POST">
                @csrf
                <label for="totla_cost_public" class="label-sa">اطلاعات پرداخت</label>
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

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">تصاویر مربوط به هزینه مورد نظر</p>
        <hr>
        <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill">
            <span class="d-flex justify-content-between align-items-center" dir="rtl">
                    <span class="my-font-IYM my-f-11 co-sa-4">تصویر اصلی هزینه</span>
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

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_page_oen">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    <div class="new-cost-public-page-7 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلاعات</div>
            <div class="loader my-4"></div>
        </div>

    </div>

    <div class="new-cost-public-page-8 page-open bg-white rounded-2 p-2">

        <p dir="rtl" class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                خطا...!  </p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> دریافت داده با خطا مواجه شده است</p>

                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>

    </div>

    <div class="new-cost-public-page-9 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">درخواست های تایید شده مدیریت برای ایجاد هزینه</p>
        <hr>
        <div class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 300px;min-height: auto">
            @forelse ($cost_request as $cost)
                <div class="p-2 bo-sa-5-2 rounded-2 my-2">
                    <p class="my-f-12 my-font-IYM co-sa-1 text-center ">{{$cost->title}}</p>
                    <p class="text-end my-f-11 my-font-IYM co-sa-1">توضیحات هزینه :‌{{$cost->desc}}</p>
                    <p class="text-end my-f-11 my-font-IYM co-sa-1">حدود هزینه :‌{{$cost->price}} <x-to></x-to></p>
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
        <hr class="my-3">
        <div @click="open_user_list_cost_price_box" class="p-1 bg-sa-1 n-s rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">ایجاد دسته ای ساکنین</span>
        </div>
        <div id="menu_list_cost_price_box" class="menu-profile" >
            <form action="{{route('panel.cost.admin.user.box')}}" method="post" class="p-2">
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
        <div id="menu_list_cost_price_box_auto" class="menu-profile"    style="display: none;height: auto!important" >
            <div class=" p-2 rounded-2 my-3 p-2">
                <label for="search_name_user_auto" class="label-sa"> جمع کل قیمت </label>
                <input dir="rtl" v-model="price_auto_new_user" type="text" id="search_name_user_auto"  class="input-sa my-f-13-i" placeholder="لطفا مبلغ کل که قرار است بین ساکنین جدید تقیسم شود را وارد کنید">
                <p class="co-sa-1 my-f-10 my-font-IYM text-end m-0 p-0">درصورتی که ۵ کاربر جدید دارید و هر فرد 100,000 هزار تومان باید بپردازد جمع کل باید 500,000 هزار تومان وارد شود</p>
            </div>
            <div>
                <p dir="rtl" class="text-end co-sa-1 my-font-IYM my-f-10 my-3">جمع کل هزینه : <span class="p-1 rounded-1 bg-sa-6">@{{formatNumber(price_auto_new_user)}}</span></p>
                <p dir="rtl" class="text-end co-sa-1 my-font-IYM my-f-10 my-3">تعداد کاربران جدید : <span class="p-1 rounded-1 bg-sa-6">@{{user_id_search_all_temp.length}}</span></p>
                <p dir="rtl" class="text-end co-sa-1 my-font-IYM my-f-10 my-3">سهم هر کاربر : <span class="p-1 rounded-1 bg-sa-7">@{{formatNumber(parseInt(price_auto_new_user/user_id_search_all_temp.length)) }}</span></p>
            </div>
            <button type="button" @click="auth_price_new_user" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>
        <div @click="open_user_list_cost_price" class="p-1 bg-sa-1 n-s rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">ایجاد تکی ساکن</span>
        </div>
        <div id="menu_list_cost_price" class="menu-profile" style="display: none">


            <div class="input-group mb-3 d-flex justify-content-between align-items-center p-2">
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
                        <label for="totla_cost_public" class="label-sa">هرینه برای ٬@{{id_user_search_name}}</label>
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

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف درخواست هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با ساختن درخواست تایید شده توسط مدیریت یا رای گیری بعد از تایید این درخواست حذف خواهد شد. آیا از این عمل اطمینان دارید؟</p>
                <button @click="ok_delete_cost_request" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div v-if="data_edit_user_by.length" class="new-cost-public-page-14 page-open bg-white rounded-2 n-s p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">تایید هزینه بر اساس کاربران</p>
        <hr>
        <div class="my-2">
            <label for="select_user_by_edit" class="label-sa">انتخاب ساکن: </label>
            <select v-model="cost_request_category_user_by"  class="select-sa" name="category_id" id="select_user_by_edit">
                @forelse (myUserWorld() as $user)
                    <option value="{{$user->id}}">{{$user->name}}</option>
                @empty
                    <option>خطا در خواندن اطلعات</option>
                @endforelse
            </select>
        </div>
        <div v-if="cost_request_category_user_by">
            <section-search-user :data_edit_user_by="data_edit_user_by" :id_user="cost_request_category_user_by"></section-search-user>
        </div>

    </div>

    <div class="new-cost-public-page-12 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3 pt-0" style="height: auto">
        <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1 mb-2">برسی اطلاعات دریافت شده</p>
        <hr>

        <div class="row m-0 p-0">

            <div dir="rtl" class="col-6 p-1">
                <span class="my-f-10 co-sa-1 my-font-IYM">شماره های تایید شده</span>
                <div v-if="output_excel_accept.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                    <div v-for="(mobile, index) in output_excel_accept" :key="index" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                        <i class="bi bi-circle-fill my-f-8" style="color: rgb(9, 140, 0)"></i> شماره همراه @{{mobile[0]}} با نام @{{mobile[1]}}
                    </div>
                </div>
                <div v-else class="p-1 rounded-1 bo-sa-1" style="height: 150px">

                    <div class="text-center my-f-11 co-sa-1 my-font-IYM">شماره مورد تایید یافت نشد</div>

                </div>
            </div>
            <div dir="rtl" class="col-6 p-1">
                <span class="my-f-10 co-sa-1 my-font-IYM">شماره های رد شده</span>
                <div v-if="output_excel_reject.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                    <div v-for="(mobile2, index1) in output_excel_reject" :key="index1" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                        <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 0, 0)"></i> شماره همراه @{{mobile2[0]}} با نام @{{mobile2[1]}}
                    </div>
                </div>
                <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 150px">

                    <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                </div>
            </div>
            <div class="col-12 mt-3 text-end" dir="rtl">
                <span class="my-f-10 co-sa-1 my-font-IYM">خطا های شماره های رد شد</span>
            </div>
            <div dir="rtl" class="col-12 p-1">
                <div v-if="output_excel_error.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                    <div v-for="(error, index2) in output_excel_error" :key="index2" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                        <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 95, 0)"></i> @{{error}}
                    </div>
                </div>
                <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 150px">

                    <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                </div>
            </div>
            <div dir="rtl" class="col-12 shadow d-flex justify-content-between align-items-center  bg-sa-4 p-2 my-2 rounded-2">

                <span class="my-f-12 co-sa-1 my-font-IYM mx-1">میزان پرداختی</span>
                <span class="my-f-12 co-sa-1 my-font-IYM mx-1"> شماره های تایید شده :‌@{{output_excel_accept.length}}</span>

                <span class="my-f-14 co-sa-1 my-font-IYB mx-1">@{{number_price(new_price_excel)}} <x-to /> </span>

            </div>
            <div class="d-felx">

                <form class="d-inline-block" action="{{route('panel.admin.pay.excel')}}">
                    <input type="hidden" :value="output_excel_accept" name="users">
                    <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2">  ایجاد <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
                <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>


    </div>

    <div class="new-cost-public-page-13 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">برسی اطلاعات دریافت شده</p>
        <hr>

        <div class="row m-0 p-0">

            <div dir="rtl" class="col-6 p-1">
                <span class="my-f-10 co-sa-1 my-font-IYM">شماره های تایید شده</span>
                <div v-if="output_excel_accept.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                    <div v-for="(mobile, index) in output_excel_accept" :key="index" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                        <i class="bi bi-circle-fill my-f-8" style="color: rgb(9, 140, 0)"></i> شماره همراه @{{mobile[0]}} با مقدار @{{number_price(mobile[1])}} <x-to></x-to>
                    </div>
                </div>
                <div v-else class="p-1 rounded-1 bo-sa-1" style="height: 150px">

                    <div class="text-center my-f-11 co-sa-1 my-font-IYM">شماره مورد تایید یافت نشد</div>

                </div>
            </div>
            <div dir="rtl" class="col-6 p-1">
                <span class="my-f-10 co-sa-1 my-font-IYM">شماره های رد شده</span>
                <div v-if="output_excel_reject.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                    <div v-for="(mobile2, index1) in output_excel_reject" :key="index1" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                        <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 0, 0)"></i> شماره همراه @{{mobile2[0]}}
                    </div>
                </div>
                <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 150px">

                    <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                </div>
            </div>
            <div class="col-12 mt-3 text-end" dir="rtl">
                <span class="my-f-10 co-sa-1 my-font-IYM">خطا های شماره های رد شد</span>
            </div>
            <div dir="rtl" class="col-12 p-1">
                <div v-if="output_excel_error.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                    <div v-for="(error, index2) in output_excel_error" :key="index2" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                        <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 95, 0)"></i> @{{error}}
                    </div>
                </div>
                <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 150px">

                    <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                </div>
            </div>
            <div dir="rtl" class="col-12 shadow d-flex justify-content-between align-items-center  bg-sa-4 p-2 my-2 rounded-2">

                <span class="my-f-12 co-sa-1 my-font-IYM mx-1"> شماره های تایید شده :‌@{{output_excel_accept.length}}</span>

            </div>
            <div class="d-felx">

                <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_ok_file_excel_cost">  ایجاد <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>


    </div>

    <div class="new-cost-public-page-17 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 n-s mb-3 pb-0 text-center co-sa-1"> هزینه های ذخیره شده </p>
        <hr>




        <div v-if="data_save_name.length" class=" p-1 my-2">

            <section-search-save-cost :zuns="data_save_name"></section-search-save-cost>

        </div>
        <div v-else>

            <x-none-data></x-none-data>

        </div>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-15 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center n-s co-sa-1">انتخاب نام برای هزینه ذخیره شده</p>
        <hr>

        <div>
            <div class=" me-0">
                <label for="save_name_id" class="label-sa">نام برای هزینه ذخیره</label>
                <input type="text" v-model="save_name" class="input-sa my-f-13-i" placeholder="شارژ بر اساس متراژ ساختمان..." id="save_name_id">
                <p dir="rtl" v-if="error_save_name != null" class="my-font-IYL my-f-10 mt-0 " style="color: red">@{{error_save_name}}</p>
            </div>
        </div>

        <button type="submit" class="btn-sa-vl btn-lg mx-2" @click="send_save_cost_admin"> تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    <div class="new-cost-public-page-16 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s"> ساخت هزینه بر اساس ذخیره</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: green"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از ساخت هزینه جدید بر اساس ذخیره اطمینان دارید؟</p>
                <a :href="'/panel/costs/admin/new/cost/save/'+id_save" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </a>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-18 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s"> حذف هزینه بر اساس ذخیره</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از حذف هزینه ذخیره شده اطمینان دارید؟ با حذف این ذخیره زیر هزینه های برای ساکنین این ذخیره هم حذف خواهد شد.</p>
                <a :href="'/panel/costs/admin/delete/cost/save/'+id_save" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </a>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-19 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s">برسی و ویرایش هزینه ذخیره شده</p>
        <hr>
        <div class=" p-1" v-if="data_det_save_cost.hasOwnProperty('save')">

            <div dir="rtl" >
                <form :action="'/panel/costs/admin/edit/sav/name/'+id_save" method="post" class="d-flex justify-content-between align-items-end">
                    @csrf
                <div>
                    <label class="label-sa my-f-11 p-0 m-0 co-sa-1 my-font-IYM" for="name_save_name">
                        نام ذخیره هزینه
                    </label>
                    <input name="name" :value="data_det_save_cost.save.name" class="mx-1 rounded-1 bg-sa-4 input-sa" type="text" id="name_save_name">
                </div>
                <div>
                    <button type="submit" class="btn-sa-vl"><i class="bi bi-pen"></i></button>
                </div>

                </form>
            </div>

            <hr class="my-2">
            <div dir="rtl" class="my-font-IYM my-f-11 co-sa-1 ">افراد مورد خطاب این هزینه:</div>
            <div class="d-flex flex-column overflow-y-scroll p-2" style="max-height: 250px">

                <div class=" my-2 bg-sa-4 p-2 rounded-2" dir="rtl" v-for="(item, index) in data_det_save_cost.items" :key="index">

                    <div class="d-flex justify-content-between align-items-center">

                        <div class="my-font-IYM my-f-11 co-sa-1">
                            @{{item.user.name}}
                        </div>
                        <div class="my-font-IYM my-f-11 co-sa-1">
                            @{{number_price(item.price)}} <x-to></x-to>
                        </div>
                    </div>

                    <div dir="rtl" class="d-flex justify-content-end align-items-center">
                        <span @click="edit_item_save_cost(item.id, item.price)" class="p-1 rounded-1 bg-sa-2 my-f-11 m-1 my-pointer co-sa-3"><i class="bi bi-pencil"></i></span>
                        <span @click="delete_item_save_cost(item.id)" class="p-1 rounded-1 bg-sa-2 my-f-11 m-1 my-pointer co-sa-3"><i class="bi bi-trash3"></i></span>
                    </div>

                </div>

            </div>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


        </div>

    </div>

    <div class="new-cost-public-page-20 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s"> حذف کاربر از ذخیره هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 300px;">
            <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از حذف این کاربر از ذخیره هزینه اطمینان دارید؟</p>
                <a :href="'/panel/costs/admin/delete/cost/save/item/'+id_save_item" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </a>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-25 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s">ویرایش میزان پرداختی ساکن برای هزینه ذخیره شده</p>
        <hr>
        <div class=" p-1">
            <form :action="'/panel/costs/admin/edit/sav/price/'+id_save_item" method="post" >
                @csrf
                <div>
                    <label class="label-sa my-f-11 p-0 m-0 co-sa-1 my-font-IYM" for="name_save_name_edit">
                        میزان هزینه ذخیره
                    </label>
                    <input name="price" :value="price_save_cost_edit" class="mx-1 rounded-1 bg-sa-4 input-sa" type="text" id="name_save_name_edit">
                </div>
                <div>
                    <button type="submit" class="btn-sa-vl btn-lg mx-2"> تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                </div>

            </form>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-22 shadow bo-sa-1 page-open bg-white rounded-2 p-2 z-3">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 n-s">کاربران هزینه مورد نظر</p>
        <hr>

        <div class=" p-2 my-2 overflow-y-scroll" style="max-height: 300px;height: 300px;">


            <div v-for="(cost, index) in data_cost_user" :key="index">
                <form :action="set_form_url" class="" method="POST">
                    <div class="py-2 d-flex flex-wrap">
                        @csrf
                        <div v-if="cost.cost_breacks.length > 0" class="d-flex justify-content-end">

                            <div  @click="select_all_box(cost.id)" class=" mx-1 my-1 text-start d-flex align-items-center btn-sa-vl my-pointer">

                                <button type="button" class="my-font-IYL my-f-10 co-sa-3" style="position: relative;bottom: 1px"> انتخاب همه </button>
                                <i  class="bi mx-1 bi-check2-all my-f-15 co-sa-3 my-pointer" ></i>

                            </div>
                            <div class=" mx-1 text-start my-1  d-flex align-items-center btn-sa-l my-pointer">

                                <button type="submit" @click="set_form_url = '/panel/costs/admin/edit/status/all/yes' " class="my-font-IYL my-f-10 co-sa-3" style="position: relative;bottom: 1px">تایید </button>
                                <i  class="bi mx-1 bi-database-check my-f-15 co-sa-3 my-pointer" ></i>

                            </div>

                            <div class=" mx-1 my-1 text-start d-flex align-items-center btn-sa-l my-pointer" >

                                <button type="submit" @click="set_form_url = '/panel/costs/admin/edit/status/all/no' " class="my-font-IYL my-f-10 co-sa-3" style="position: relative;bottom: 1px">عدم تایید </button>
                                <i  class="bi mx-1 bi-database-x my-f-15 co-sa-3 my-pointer" ></i>

                            </div>

                        </div>

                        <div v-if="cost.img_cost != null || cost.img_pay != null">

                            <div  @click="show_img_cost(cost.id)" class=" mx-1 my-1 text-start d-flex align-items-center btn-sa-h my-pointer">

                                <span class="my-font-IYL my-f-10 co-sa-3" style="position: relative;bottom: 2px">تصاویر</span>

                                <i  class="bi mx-1 bi-images co-sa-3 my-pointer my-f-13"></i>
                            </div>

                        </div>

                    </div>

                    <div v-for="(cost_breack, index) in cost.cost_breacks" :key="index">
                        <div class="p-1 cost-user bg-sa-4 shadow rounded-2 my-3 bo-sa-1-2  text-center w-100" >

                            <div class="d-flex justify-content-between my-1 align-items-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="px-1 bo-sa-1 rounded-1 mx-1 my-pointer d-flex align-items-center p-2">
                                        <input :class="'mx-1 rounded-1 bg-sa-4 check-sa check-select-'+cost.id" name="id_input[]" :value="cost_breack.id" type="checkbox" :id="'select_cost_breack_'+cost_breack.id">
                                        <label class="label-sa my-f-11 p-0 m-0 co-sa-1 my-font-IYM" :for="'select_cost_breack_'+cost_breack.id">
                                            انتخاب
                                        </label>
                                    </div>
                                    <span class=" mx-1 my-font-IYM my-f-11 co-sa-2"> مقدار پرداختی :@{{formatNumber(cost_breack.price)}} <x-to></x-to></span>
                                </div>
                                <div>
                                    <span class=" mx-1 my-font-IYM my-f-11 co-sa-2 d-flex align-items-center">  <span class="mx-1">(@{{statusCodeCost(cost_breack.status)}}) @{{cost_breack.user.name}}</span> <i class="bi bi-play-circle my-f-13"></i> </span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-start my-1 align-items-center">
                                <button type="button" @click="open_edit_cost(cost_breack.id, cost_breack.price)" class="btn-sa-vl text-decoration-none my-f-11-i my-font-IYM-i mx-1">ویرایش <i class="bi bi-pen my-f-12"></i> </button>
                                <a class="btn-sa-l text-decoration-none my-f-11-i my-font-IYM-i mx-1" :href="'/panel/costs/admin/edit/status/yes/'+cost_breack.id"> تایید <i class="bi bi-check-circle my-f-12"></i> </a>
                                <a class="btn-sa-l text-decoration-none my-f-11-i my-font-IYM-i mx-1" :href="'/panel/costs/admin/edit/status/no/'+cost_breack.id">عدم تایید <i class="bi bi-x-circle my-f-12"></i> </a>
                            </div>

                        </div>
                    </div>

                </form>
            </div>

        </div>
        <div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2 mt-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>



    </div>

    <div class="new-cost-public-page-26 page-open bg-white rounded-2 p-2" style="z-index: 3!important">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1" >نمایش پرداختی هزینه های ساختمان</p>
        <hr>
        <div  class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 300px;min-height: auto">
            @forelse ($payments as $pay)
            <div class="w-100 p-2 my-2 bo-sa-1 rounded-1">
                <div @click="open_bill_desc('{{$pay->id}}')" class="d-flex justify-content-between align-items-center my-pointer">
                    <div>

                        <i class="bi bi-arrow-down-up p-1 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                    </div>
                    <div>

                        <span class="p-1 bg-sa-6 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 ">{{$pay->user->name}}</span>
                        <span class="p-1 bg-sa-4 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 ">{{dateFa($pay->created_at)}}</span>
                        <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                    </div>
                </div>
                <div dir="rtl" style="display: none" id="bill_desc_menu_{{$pay->id}}">
                    <div class="mt-3 d-flex">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            توضیحات:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            {{$pay->desc}}
                        </p>
                    </div>
                    <p class="my-font-IYM my-f-12" style="color: rgb(255, 0, 0)" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>حتما از پرداخت موفقیت امیز اطمینان حاصل کنید به این دلیل که اگر دکمه برسی شد را بزنید وضعیت پرداختی مورد نظر تایید میشود یعنی به معنی که کاربر پرداخت را نجام داده و از لیست بدهکاران کم میشود</p>
                    <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>ابتدا میزان پرداختی در پنل زین پال خود برسی کنید سپس دکمه برسی شد را بزنید</p>
                    <a class="btn-sa-vl" href="{{route('panel.debt.admin.check.cost', ['id' => $pay->id])}}"> <i class="bi bi-check2-all my-f-13-i" style="position: relative;top:2px"></i> برسی شد</a>
                </div>
            </div>
                @empty
                        <x-none-data></x-none-data>
                @endforelse



        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-27 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">نوع محاسبه شارژ ساختمان</p>
        <hr>

        <div class="d-flex justify-content-center mt-2">
            <div @click="cal_size" class="mx-1 bg-sa-6 p-2 shadow rounded-1 d-flex my-hover my-pointer flex-column flex-fill align-items-center justify-content-center">
                <i class="bi bi-rulers co-sa-1" style="font-size: 30px"></i>
                <span class="text-center my-f-11 co-sa-1 my-font-IYL">بر اساس متراژ</span>
            </div>
            <div @click="cal_size_family" class="mx-1 bg-sa-6 p-2 shadow rounded-1 d-flex my-hover my-pointer flex-column flex-fill align-items-center justify-content-center">
                <i class="bi bi-building-add co-sa-1" style="font-size: 30px"></i>
                <span class="text-center my-f-11 co-sa-1 my-font-IYL">بر اساس متراژ و نفرات</span>
            </div>
            <div @click="cal_family" class="mx-1 bg-sa-6 p-2 shadow rounded-1 d-flex my-hover my-pointer flex-column flex-fill align-items-center justify-content-center">
                <i class="bi bi-people co-sa-1" style="font-size: 30px"></i>
                <span class="text-center my-f-11 co-sa-1 my-font-IYL">بر اساس نفرات</span>
            </div>
        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2 mt-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-28 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">محاسبه شارژ ساختمان بر اساس متراژ و نفرات</p>
        <hr>


        <div dir="rtl" class="d-flex justify-content-between mb-0 align-content-center">

            <div class=" me-1">
                <label for="date_cost_public_event_s" class="label-sa">قیمت واحد هر متر مربع</label>
                <input type="text" v-model="p_size" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="1,500" id="date_cost_public_event_s">
            </div>
            <div class=" me-1">
                <label for="date_cost_public_event_e" class="label-sa">قیمت واحد هر نفر ساکن واحد</label>
                <input type="text" v-model="p_family" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="35,000" id="date_cost_public_event_e">

            </div>
        </div>
        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red" v-if="v_p_size">@{{v_p_size}}</p>
        <p class="my-f-9 co-sa-1 my-font-IYM mt-0  text-end">بسته به محله میتواند متفاوت باشد با جستوجو در اینترنت قیمت واحد این مورد را میتواند بدست آورید</p>
        <div class=" me-1 align-self-center mb-2">
            <button @click="cal_price_function" class="btn-sa-h">  محاسبه <i class="bi bi-calculator"></i> </button>
        </div>
        <div v-if="Object.keys(data_price_cal).length > 0" class="bo-sa-1 rounded-2 p-1 mb-2 overflow-y-scroll" style="max-height: 50%;height: 300px;">

            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer n-s" @click="open_price_ok">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">مشخصات کاربرانی که نفرات و متراژ را دارند</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu_list_price">

                <table dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">

                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">متر مربع</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تعداد خانواده</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">میزان شارژ <x-to></x-to> </th>
                        </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(cal, index) in data_price_cal" :key="index">

                                <th class="my-f-10 my-font-IYL  co-sa-2" scope="row"><span class="bg-sa-6 p-1 rounded-1">@{{cal.name}}</span></th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.size}}</th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.family}}</th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{formatNumber(cal.total)}}</th>
                            </tr>
                    </tbody>


                    </table>

                    <div class="d-flex justify-content-between flex-column align-items-center">

                        <span class="my-f-10 my-font-IYM co-sa-1 text-end my-2">   تعداد کل کاربرانی که متراژ و نفرات انها ثبت شده است : <span class="bg-sa-7 p-1 rounded-1">@{{cal_total_user_if}}</span> </span>

                    </div>

            </div>

            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer n-s" @click="open_price_no">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4"> کاربرانی که نفرات یا متراژ را ندارند</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu_list_price_no">

                <table dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">

                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">متر مربع</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تعداد خانواده</th>
                        </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(cal, index) in data_price_cal_no" :key="index">
                                <th class="my-f-10 my-font-IYL  co-sa-2" scope="row"><span class="bg-sa-6 p-1 rounded-1">@{{cal.name}}</span></th>
                                <th v-if="cal.size" class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.size}}</th>
                                <th v-else class="my-f-10 my-font-IYL co-sa-2" scope="row">خالی</th>
                                <th v-if="cal.family" class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.family}}</th>
                                <th v-else class="my-f-10 my-font-IYL co-sa-2" scope="row">خالی</th>
                            </tr>
                    </tbody>


                    </table>

                    <div class="d-flex justify-content-between flex-column align-items-center">

                        <span class="my-f-10 my-font-IYM co-sa-1 text-end my-2"> تعداد بدون داده : <span class="bg-sa-7 p-1 rounded-1">@{{cal_total_user - cal_total_user_if}}</span> </span>

                    </div>

            </div>







        </div>
        <div v-else class="bo-sa-1 rounded-2 p-1 mb-2">

            <x-none-data></x-none-data>

        </div>

        <button type="submit" class="btn-sa-vl btn-lg mx-2" v-if="cal_total_user_if" @click="save_cost('all')">  ذخیره هزینه <i class="bi bi-floppy my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    <div class="new-cost-public-page-29 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">محاسبه شارژ ساختمان بر اساس نفرات</p>
        <hr>


        <div class="">

            <div class=" me-1">
                <label for="date_cost_public_event_e" class="label-sa">قیمت واحد هر نفر ساکن واحد</label>
                <input type="text" v-model="p_family" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="35,000" id="date_cost_public_event_e">

            </div>

        </div>
        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red" v-if="v_p_size">@{{v_p_size}}</p>
        <p class="my-f-9 co-sa-1 my-font-IYM mt-0  text-end">بسته به محله میتواند متفاوت باشد با جستوجو در اینترنت قیمت واحد این مورد را میتواند بدست آورید</p>
        <div class=" me-1 align-self-center mb-2">
            <button @click="cal_price_function_family" class="btn-sa-h">  محاسبه <i class="bi bi-calculator"></i> </button>
        </div>

        <div v-if="Object.keys(data_price_cal).length > 0" class="bo-sa-1 rounded-2 p-1 mb-2 overflow-y-scroll" style="max-height: 50%;height: 300px;">

            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer n-s" @click="open_price_ok">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">مشخصات کاربرانی که تعداد خانواده را دارند</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu_list_price">

                <table dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">

                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تعداد خانواده</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">میزان شارژ <x-to></x-to> </th>
                        </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(cal, index) in data_price_cal" :key="index">
                                <th class="my-f-10 my-font-IYL  co-sa-2" scope="row"><span class="bg-sa-6 p-1 rounded-1">@{{cal.name}}</span></th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.family}}</th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{formatNumber(cal.total)}}</th>
                            </tr>
                    </tbody>


                    </table>

                    <div class="d-flex justify-content-between flex-column align-items-center">

                        <span class="my-f-10 my-font-IYM co-sa-1 text-end my-2">   تعداد کل کاربرانی که متراژ و نفرات انها ثبت شده است : <span class="bg-sa-7 p-1 rounded-1">@{{cal_total_user_if}}</span> </span>

                    </div>

            </div>

            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer n-s" @click="open_price_no">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4"> کاربرانی که نفرات  را ندارند</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu_list_price_no">

                <table dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">

                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تعداد خانواده</th>
                        </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(cal, index) in data_price_cal_no" :key="index">
                                <th class="my-f-10 my-font-IYL  co-sa-2" scope="row"><span class="bg-sa-6 p-1 rounded-1">@{{cal.name}}</span></th>

                                <th v-if="cal.family" class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.family}}</th>
                                <th v-else class="my-f-10 my-font-IYL co-sa-2" scope="row">خالی</th>
                            </tr>
                    </tbody>


                    </table>

                    <div class="d-flex justify-content-between flex-column align-items-center">

                        <span class="my-f-10 my-font-IYM co-sa-1 text-end my-2"> تعداد بدون داده : <span class="bg-sa-7 p-1 rounded-1">@{{cal_total_user - cal_total_user_if}}</span> </span>

                    </div>

            </div>







        </div>
        <div v-else class="bo-sa-1 rounded-2 p-1 mb-2">

            <x-none-data></x-none-data>

        </div>

        <button type="submit" class="btn-sa-vl btn-lg mx-2" v-if="cal_total_user_if" @click="save_cost('family')">  ذخیره هزینه <i class="bi bi-floppy my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    <div class="new-cost-public-page-30 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">محاسبه شارژ ساختمان بر اساس متراژ</p>
        <hr>


        <div class="">

            <div class=" me-1">
                <label for="date_cost_public_event_s" class="label-sa">قیمت واحد هر متر مربع</label>
                <input type="text" v-model="p_size" onkeyup="separateNum(this.value,this);" class="input-sa my-f-13-i" placeholder="1,500" id="date_cost_public_event_s">
            </div>

        </div>
        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red" v-if="v_p_size">@{{v_p_size}}</p>
        <p class="my-f-9 co-sa-1 my-font-IYM mt-0  text-end">بسته به محله میتواند متفاوت باشد با جستوجو در اینترنت قیمت واحد این مورد را میتواند بدست آورید</p>
        <div class=" me-1 align-self-center mb-2">
            <button @click="cal_price_function_size" class="btn-sa-h">  محاسبه <i class="bi bi-calculator"></i> </button>
        </div>
        <div v-if="Object.keys(data_price_cal).length > 0" class="bo-sa-1 rounded-2 p-1 mb-2 overflow-y-scroll" style="max-height: 50%;height: 300px;">

            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer n-s" @click="open_price_ok">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4 ">مشخصات کاربرانی که متراژ را دارند</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu_list_price">

                <table dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">

                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">متراژ</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">میزان شارژ <x-to></x-to> </th>
                        </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(cal, index) in data_price_cal" :key="index">
                                <th class="my-f-10 my-font-IYL  co-sa-2" scope="row"><span class="bg-sa-6 p-1 rounded-1">@{{cal.name}}</span></th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.size}}</th>
                                <th class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{formatNumber(cal.total)}}</th>
                            </tr>
                    </tbody>


                    </table>

                    <div class="d-flex justify-content-between flex-column align-items-center">

                        <span class="my-f-10 my-font-IYM co-sa-1 text-end my-2">   تعداد کل کاربرانی که متراژ و نفرات انها ثبت شده است : <span class="bg-sa-7 p-1 rounded-1">@{{cal_total_user_if}}</span> </span>

                    </div>

            </div>

            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer n-s" @click="open_price_no">
                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4"> کاربرانی که متراژ  را ندارند</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu_list_price_no">

                <table dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">

                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تعداد خانواده</th>
                        </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(cal, index) in data_price_cal_no" :key="index">
                                <th class="my-f-10 my-font-IYL  co-sa-2" scope="row"><span class="bg-sa-6 p-1 rounded-1">@{{cal.name}}</span></th>

                                <th v-if="cal.size" class="my-f-10 my-font-IYL co-sa-2" scope="row">@{{cal.size}}</th>
                                <th v-else class="my-f-10 my-font-IYL co-sa-2" scope="row">خالی</th>
                            </tr>
                    </tbody>


                    </table>

                    <div class="d-flex justify-content-between flex-column align-items-center">

                        <span class="my-f-10 my-font-IYM co-sa-1 text-end my-2"> تعداد بدون داده : <span class="bg-sa-7 p-1 rounded-1">@{{cal_total_user - cal_total_user_if}}</span> </span>

                    </div>

            </div>







        </div>
        <div v-else class="bo-sa-1 rounded-2 p-1 mb-2">

            <x-none-data></x-none-data>

        </div>
        <button type="submit" class="btn-sa-vl btn-lg mx-2" v-if="cal_total_user_if" @click="save_cost('size')">  ذخیره هزینه <i class="bi bi-floppy my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

    <div class="new-cost-public-page-31 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">انتخاب نام برای هزینه ذخیره شده</p>
        <hr>

        <div>
            <div class=" me-0">
                <label for="save_name_id" class="label-sa">نام برای هزینه ذخیره</label>
                <input type="text" v-model="save_name" class="input-sa my-f-13-i" placeholder="شارژ بر اساس متراژ ساختمان..." id="save_name_id">
                <p dir="rtl" v-if="error_save_name != null" class="my-font-IYL my-f-10 mt-0 " style="color: red">@{{error_save_name}}</p>
            </div>
        </div>

        <button type="submit" class="btn-sa-vl  btn-lg mx-2" @click="send_save_cost()"> تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>

</x-page-alert>

<x-show-msg></x-show-msg>

<script>
window.handleStackedSelect = function(event) {
    const select = event.target;
    const selectedValue = select.value;
    const selectedText = select.options[select.selectedIndex].text;

    const container = select.closest('[data-key="home_block"]');
    const hiddenInput = container.querySelector('#hidden_input_blocks');
    const textContainer = container.querySelector('#selected_block_names');

    let currentValues = hiddenInput.value ? hiddenInput.value.split(',') : [];

    if (!currentValues.includes(selectedValue)) {
        currentValues.unshift(selectedValue);
        hiddenInput.value = currentValues.join(',');

        // ساخت badge
        const badge = document.createElement('span');
        badge.className = 'p-1 rounded-1 my-f-11 my-font-IYB co-sa-3 bg-sa-5 d-flex align-items-center mx-1 my-1';
        badge.setAttribute('data-id', selectedValue);
        badge.innerHTML = `
            <span class="me-1">${selectedText}</span>
            <i class="bi bi-trash3 ms-1 my-f-15" style="cursor:pointer; color: white;"></i>
        `;

        // حذف
        badge.querySelector('.bi-trash3').addEventListener('click', () => {
            let values = hiddenInput.value.split(',');
            values = values.filter(val => val !== selectedValue);
            hiddenInput.value = values.join(',');
            badge.remove();
        });

        textContainer.prepend(badge);
    }

    // reset انتخاب
    select.selectedIndex = 0;
}


</script>

@endsection

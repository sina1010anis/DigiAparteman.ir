@extends('licence.page')

@section('index')

<div class="background">
    <div class="circle orange" style="filter: blur(80px);"></div>
    <div class="circle blue" style="filter: blur(80px);"></div>
</div>



<div style="height: 100vh;width: 100wh;display: flex;justify-content: center;align-items: center">
    <div class="expired-page glass my-font-IYM align-content-around" >
        <div class="text-center d-flex justify-content-center">
            <img src="/index/licence.png" width="100" alt="Error">
        </div>
        <h4 class="co-sa-1 my-font-IYM my-3 my-f-15" style="line-height: 20px">اشتراک پنل شما به پایان رسیده است برای تمدید اشتراک مدیریت اصلی ساختمان باید اغدام کند</h4>

        <div style="display: flex;justify-content: center;margin-top: 15px">
            <span style="margin: 5px;padding: 10px;border-radius: 10px" class="my-font-IYM d-flex flex-column co-sa-1 bg-sa-5 my-f-10"><span>پایان اشتراک </span>
                <span dir="rtl">{{dateFa(myWorld()->date_end)}}</span>
            </span>
            <span style="margin: 5px;padding: 10px;border-radius: 10px" class="my-font-IYM d-flex flex-column co-sa-1 bg-sa-5 my-f-10"><span>اخرین تمدید اشتراک </span>
                <span dir="rtl">{{dateFa(myWorld()->date_start)}}</span>
            </span>
        </div>

        <div class="co-sa-1 my-font-IYM bo-sa-1 rounded-2 p-1 my-3">
            <span class="my-f-12">درصورتی که به یادداشت ها یا قبوض شخصی خود نیاز دارید می توانید از این بخش استفاده کنید</span>

            <div class="d-flex justify-content-center align-items-center">

                <button @click="open_note_user_null" class="btn-sa-vl m-2">یادداشت ها <i class="bi bi-journal-text my-f-13"></i> </button>
                <button @click="open_bill_user_null" class="btn-sa-vl m-2">قبض ها <i class="bi bi-receipt my-f-13"></i> </button>
            </div>
        </div>

        @if (is_admin_org())

            <button @click="open_new_panel" class="btn-sa-h py-3 my-2 my-font-IYB my-f-12"> تمدید و تعییرات اشتراک  <i class="bi bi-arrow-clockwise my-f-20" style="position: relative;top: 4px;"></i> </button>

        @endif
    </div>
</div>





<x-page-alert>
    @if (is_admin_org())
        <div class="new-cost-public-page-7 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>درصورتی که نقش به روی مدیریت اصلی تنظیم شود مدیریت شما لغو و به شخص جدید انتصاب داده می شود و همچنین تمام دسترسی های دیگر مثل مدیر حسابدار و... گرفته خواهد شده و در صورت نیاز مدیر جدید دسترسی های مورد نظر را به شما خواهد داد. آیا از این عمل اطمینان دارید؟</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_sing_one_null">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vl btn-lg mx-2" @click="edit_admin_null">بله اطمینان دارم <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>
        <div v-if="data_delete_user.lenght != 0" class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
            <hr>
            <div class=" p-1" style="max-height: 100%;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از حذف کاربر با نام  @{{data_delete_user.name}} و شماره  @{{data_delete_user.mobile}} اطمینان دارید؟</p>
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-x-lg mx-1 my-f-15-i"></i>داده های که  بعد از حذف کاربر پاک خواهند شد</p>
                <ul>

                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">پیام های کاربر در بخش گفتوگو</span>
                        <span>تعداد : @{{data_delete_user.comment}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">هزینه های تقسیم شده که شامل پرداخت شده و پرداخت نشده است</span>
                        <span>تعداد : @{{data_delete_user.cost}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">درخواست های هزینه ثبت شده</span>
                        <span>تعداد : @{{data_delete_user.cost_r}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی نوتیفیکیشن های که برای این کاربر ثبت شده است</span>
                        <span>تعداد : @{{data_delete_user.notife}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی درخواست های برسی پرداختی های انجام شده</span>
                        <span>تعداد : @{{data_delete_user.payment}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی نقش های انتصاب داده شده به این کاربر</span>
                        <span>تعداد : @{{data_delete_user.role}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی رای های ثبت شده توسط این کاربر</span>
                        <span>تعداد : @{{data_delete_user.vote}}</span>
                    </li>

                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی اخطار های ثبت شده برای این کاربر</span>
                        <span>تعداد : @{{data_delete_user.warning}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی اخطار های که به این کار داده شده است</span>
                        <span>تعداد : @{{data_delete_user.warning_u}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی مشخصات واحد این کاربر</span>
                    </li>
                    <li  class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">میزان بدهی دستی وارد شده برای این کاربر</span>
                        <span v-if="data_delete_user.debt">مقدار : @{{formatNumber(data_delete_user.debt)}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">میزان بدهی های هزینه ها پرداخت نشده </span>
                        <span v-if="data_delete_user.detb_r" >مقدار : @{{formatNumber(data_delete_user.detb_r)}}</span>
                    </li>

                </ul>
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(0, 104, 0)"><i class="bi bi-check-lg mx-1 my-f-15-i"></i>داده های زیر از پنل شخصی کاربر حذف نمیشوند</p>

                <ul>

                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: rgb(0, 130, 0">
                        <span class="text-end" dir="rtl">یادداشت های شخصی</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: rgb(0, 130, 0">
                        <span class="text-end" dir="rtl">قبض های شخصی</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-11 my-2" dir="rtl" style="color: rgb(0, 130, 0">
                        <span class="text-end" dir="rtl">اطلاعات هویتی مثل شماره موبایل و نام</span>
                    </li>

                </ul>

                    <a :href="'/licence/user/delete/'+id_comment" type="submit" class="btn-sa-vl btn-lg mx-2">  بله حذف شود <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </a>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

        <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
            <hr>
            <div class=" p-1" style="max-height: 100%;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> برای حذف خود از نرم افزار ابتدا امتیاز مدیریت را از بخش <a class="border-bottom co-sa-1" href="{{route('panel.admin.role')}}">مدیریت نقش/ کاربران</a> به شخص دیگر انتصاب دهدید سپس اغدام به حذف کنید</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>
        <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2 z-3">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">تمدید و تعییرات سرویس</p>
            <hr>
            <div   class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span @click="list_end_user()" class="d-flex justify-content-between align-items-center"  dir="rtl">
                        <span  class="my-font-IYM my-f-11 co-sa-4">کاربران</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu-list-null" id="menu_list_user_null" style="display: none">

                <div class="p-2 bo-sa-1 rounded-1 overflow-y-scroll" style="max-height: 200px">

                    @foreach (myWorld()->users as $user)

                        <div class="d-flex justify-content-between my-2 align-items-center">
                            <span class="d-flex">
                                @if ($user->id != auth()->user()->id)
                                    <span @click="delete_user_null('{{$user->id}}')" class="mx-1 btn-sa-h my-pointer n-s">  حذف <i class="bi bi-trash3"></i> </span>
                                    <span @click="open_edit_admin_null('{{$user->id}}')" class="mx-1 btn-sa-vl my-pointer n-s">انتقال مدیریت <i class="bi bi-arrow-repeat"></i> </span>
                                @endif
                            </span>
                            <div class="d-flex">
                                <span class="my-font-IYM mx-1 my-f-9 co-sa-1 bg-sa-7 p-1 rounded-1">{{$user->name}}</span>
                                <span class="my-font-IYM mx-1 my-f-9 co-sa-1 bg-sa-6 p-1 rounded-1">{{$user->mobile}}</span>
                            </div>
                        </div>
                    @endforeach


                </div>
                <p class="m-0 p-0 my-font-IYM my-f-10 co-sa-1 text-end">درصورتی که کاربر جدید دارید میتواند از این بخش اغدام کنید</p>
                <button @click="open_new_user" class="btn-sa-vl mx-1">ایجاد کاربر به صورت دستی <i class="bi bi-plus"></i> </button>
                <button @click="open_new_user_excel" class="btn-sa-h mx-1">ایجاد کاربر با فایل اکسل   <i class="bi bi-file-earmark-excel"></i> </button>
            </div>
            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_plane_null_end_plane()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">ارتقا یا کاهش سرویس</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu-list-null" id="menu_list_plane_null" style="display: none">
                <div  class="p-2 rounded-1 overflow-y-scroll" style="max-height: 300px">

                    <div class="d-flex justify-content-around my-2 align-items-center flex-wrap">

                        @foreach (myPlane() as $plane)
                            @if ($plane->id == 1)
                                @if (myWorld()->test_plane == 'no')
                                    <div @click="set_new_plane('{{$plane->id}}')" class="d-flex my-hover my-pointer shadow flex-column align-items-center justify-content-center bg-sa-4 p-3 rounded-1 shadow" >
                                        <img src="/{{$plane->image}}" style="width: 50px" alt="{{$plane->name}}">
                                        <p class="my-f-14 co-sa-1 my-font-IYM my-3">{{$plane->name}}</p>
                                        <p class="my-font-IYL my-f-12 co-sa-1">{{number_price($plane->price)}} <span class="my-f-8 co-sa-1 bg-sa-4 p-1 rounded-1">تومان</span></p>
                                    </div>
                                @endif
                            @else
                                <div @click="set_new_plane('{{$plane->id}}')" class="d-flex flex-column my-pointer shadow my-hover align-items-center justify-content-center bg-sa-4 p-3 rounded-1 shadow" >

                                    <img src="/{{$plane->image}}" style="width: 50px" alt="{{$plane->name}}">
                                    <p class="my-f-14 co-sa-1 my-font-IYM my-3">{{$plane->name}}</p>
                                    <p class="my-font-IYL my-f-12 co-sa-1">{{number_price($plane->price)}} <span class="my-f-8 co-sa-1 bg-sa-4 p-1 rounded-1">تومان</span></p>
                                </div>
                            @endif

                        @endforeach
                    </div>

                </div>
                <p class="m-0 p-0 my-font-IYM my-f-10 co-sa-1 text-end">درصورتی که قصد تغییر نوع سرویس خود را دارید از این بخش میتواند اغدام کنید</p>

            </div>
            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_factor_null_end_plane()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">تمدید سرویس</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div class="menu-list-null" id="menu_list_factor_null">
                <div class="p-2 bo-sa-1 rounded-1 overflow-y-scroll" style="max-height: 300px">
                    <div class="d-flex justify-content-between my-2">
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer">{{myWorld()->users->count()}}</span>
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">تعداد کل کاربران</span>
                    </div>
                    <div class="d-flex justify-content-between my-2">
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer">{{myWorld()->plane->name}}</span>
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">سرویس انتخاب شده</span>
                    </div>
                    <div class="d-flex justify-content-between my-2">
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer">{{off()}}%</span>
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">تخفیف پله‌ای <i class="bi bi-question-circle-fill my-pointer" @click="open_off_page"></i> </span>
                    </div>
                    <div class="d-flex justify-content-between my-2">
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer">{{number_price(myWorld()->plane->price)}} <x-to></x-to></span>
                        <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">قیمت پایه هر کاربر در سرویس</span>
                    </div>
                    @if (off())
                        <div class="d-flex justify-content-between my-2">
                            <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer"><del>{{number_price(myWorld()->users->count() * myWorld()->plane->price) }}<x-to></x-to></del></span>
                            <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">میزان پرداختی قبل تخفیف</span>
                        </div>
                        <div class="d-flex justify-content-between my-2">
                            <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer">{{number_price((myWorld()->users->count() * myWorld()->plane->price) - (myWorld()->users->count() * myWorld()->plane->price * (off() /100))) }}<x-to></x-to></span>
                            <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">میزان پرداختی </span>
                        </div>
                    @else
                        <div class="d-flex justify-content-between my-2">
                            <span class="mx-1 my-font-IYM my-f-11 co-sa-1 bg-sa-6 p-1 rounded-1 my-pointer">{{number_price(myWorld()->users->count() * myWorld()->plane->price) }}<x-to></x-to></span>
                            <span class="mx-1 my-font-IYM my-f-11 co-sa-1  my-pointer">میزان پرداختی شما</span>
                        </div>

                    @endif
                    <a href="{{route('licence.revival.plane')}}">
                        <button class="Btn rounded-2 my-font-IYM" >
                            تمدید
                            <svg class="svgIcon" viewBox="0 0 576 512"><path d="M512 80c8.8 0 16 7.2 16 16v32H48V96c0-8.8 7.2-16 16-16H512zm16 144V416c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V224H528zM64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm56 304c-13.3 0-24 10.7-24 24s10.7 24 24 24h48c13.3 0 24-10.7 24-24s-10.7-24-24-24H120zm128 0c-13.3 0-24 10.7-24 24s10.7 24 24 24H360c13.3 0 24-10.7 24-24s-10.7-24-24-24H248z"></path></svg>
                        </button>
                    </a>
                    {{-- <button class="btn-sa-vl"> پرداخت <i class="bi bi-cashe"></i> </button> --}}

                </div>

            </div>
        </div>
        <div class="new-cost-public-page-8 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">ایجاد ساکن جدید</p>
            <hr>
            <form dir="rtl"  action="{{route('licence.new.user')}}" method="post">
                @csrf
                <div class="d-flex justify-content-between align-content-center">
                    <div class="mb-3 mx-1">
                        <label for="mobile" class="label-sa">شماره همراه (اجباری) </label>
                        <input type="text" name="mobile" class="input-sa my-f-13-i" id="mobile">
                        @error('mobile')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="mb-3 mx-1">
                        <label for="name" class="label-sa"> نام کاربر (اجباری) </label>
                        <input type="text" name="name" class="input-sa my-f-13-i" id="name">
                        @error('name')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <p dir="rtl" @click="open_det_new_user" class="m-0 p-0 my-f-10 bg-sa-6 p-1 rounded-1 mb-2 my-pointer my-font-IYL co-sa-1">  <i class="bi bi-arrow-down-up"></i> وارد جزئيات بیشتر ...</p>
                <div style="display: none" class="bo-sa-1 p-2 rounded-2 det_new_user">
                    <div class="d-flex justify-content-between align-content-center">
                        <div class="mb-3 mx-1">
                            <label for="home_size" class="label-sa my-f-8"> متراژ واحد (اختیاری) </label>
                            <input type="text" name="home_size" class="input-sa my-f-13-i" id="home_size">
                            @error('home_size')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3 mx-1">
                            <label for="home_family" class="label-sa my-f-8"> تعداد خانواده (اختیاری) </label>
                            <input type="number" name="home_family" class="input-sa my-f-13-i" id="home_family">
                            @error('home_family')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div >
                            <label for="home_parking" class="label-sa my-f-8"> پارکینگ (اختیاری) </label>

                            <select class="select-sa" name="home_parking" id="home_parking" aria-label="Default select example">
                                <option value="دارد">پارکینگ دارد</option>
                                <option value="ندارد">پارکینگ ندارد</option>
                            </select>
                            @error('home_parking')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-content-center">
                        <div >
                            <label for="home_store" class="label-sa my-f-8"> انباری (اختیاری) </label>

                            <select class="select-sa" name="home_store" id="home_store" aria-label="Default select example">
                                <option value="دارد">انباری دارد</option>
                                <option value="ندارد">انباری ندارد</option>
                            </select>
                            @error('home_store')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3 mx-1">
                            <label for="home_room" class="label-sa my-f-8"> تعداد اتاق (اختیاری) </label>
                            <input type="number" name="home_room" class="input-sa my-f-13-i" id="home_room">
                            @error('home_room')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div >
                            <label for="home_type" class="label-sa my-f-8"> وضعیت ملک (اختیاری) </label>

                            <select class="select-sa" name="home_type" id="home_type" aria-label="Default select example">
                                <option value="اجاره"> استیجاری</option>
                                <option value="مالک"> مالک</option>
                            </select>
                            @error('home_type')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-content-center">
                        <div class="mb-3 mx-1">
                            <label for="total_debt" class="label-sa my-f-8">  میزان بدهی (اختیاری) </label>
                            <input type="text" name="total_debt" class="input-sa my-f-13-i" id="total_debt">
                            @error('total_debt')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div >
                            <label for="role_id" class="label-sa my-f-8"> نقش نمایشی (اختیاری) </label>

                            <select class="select-sa" name="role_id" id="role_id" aria-label="Default select example">
                                @foreach (RoleAll() as $role)
                                    <option value="{{$role->id}}">{{$role->name}}</option>

                                @endforeach
                            </select>
                            @error('role_id')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">تمام مقدار های داخل کادر اختیاری هست و در پس از ثبت ساکن جدید قابل ویرایش است</p>
                </div>
                <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">در صورتی که کاربر قبلا وارد دیجیتال اپارتمان نشده است رمز عبور پیشفرض او همان شماره همراه او است لطفا به کاربر اطلاع دهید در اولین فرصت اغدام به تغییر رمز عبور خود کند</p>
                <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2" @click="cls_pages_new_user"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایحاد  </button>
                <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
            </form>

        </div>
        <div class="new-cost-public-page-10 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i>شما قبلا از پلن تست استفاده کرده ایید</p>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>
        <div class="new-cost-public-page-20 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">اضافه کردن کاربرن با اکسل</p>
            <hr>
            <div dir="rtl">
                @csrf
                <div>
                    <div>
                        <label for="formFile" class="form-label label-sa my-font-IYL my-f-11 co-sa-1">برای انتخاب فایل اکسل کیلک کنید یا فایل را در این بخش رها کنید</label>
                        <input class="input-sa bg-sa-4 file-upload-excel" type="file" @change="preview_files" >
                    </div>

                </div>
                <div class="p-1 rounded-1 bo-sa-1">
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">توجه :</p>
                    <span class="my-f-10 my-font-IYL co-sa-1">فرمت فایل اکسل باید به شکل زیر باشد <a href="{{route('licence.sample.excel', ['name' => 'add_user.xlsx'])}}" class="btn-sa-vvl">  <i class="bi bi-file-earmark-excel"></i> دانلود نمونه فایل   </a></span>
                    <div class="my-2">
                        <table class="table table-bordered">
                            <thead>
                          <tr>
                              <th class=" my-f-11 my-font-IYM co-sa-1">نام کاربری</th>
                            <th class=" my-f-11 my-font-IYM co-sa-1">شماره همراه</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                              <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">آقای ****</td>
                            <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">*******0915</td>
                          </tr>
                          <tr>
                              <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">خانم ****</td>
                            <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">*******0993</td>
                          </tr>
                        </tbody>

                        </table>
                    </div>
                    <span class="my-f-10 my-font-IYL co-sa-1">فرمت قابل قبول برای ایجاد فقط xlsx است</span>
                    <br>
                    <span class="my-f-10 my-font-IYL co-sa-1">رمز عبور پیشفرض همان شماره همراه وارد شده است و به کاربر حتما اطلاع دهید تا در اولین فرصت به ویرایش  رمز عبور خود اغدام کند تا جلو گیری از سواستفاده های آیینده شود</span>
                    <br>
                    <span class="my-f-10 my-font-IYL co-sa-1">حتما به ترتیب اطلاعات توجه کنید از سمت چپ ابتدا شماره همراه سپس نام کاربری</span>
                    <br>
                    <span class="my-f-10 my-font-IYL co-sa-1">نیازی به وارد کردن سطر اول که عبارت شماره همراه و نام کاربری است نیست، فقط توجه داشته باشید که سطر اول از سمت چپ شماره همراه و دومین سطر از سمت چپ نام کاربر  باید باشد</span>
                    <br>
                    <span class="my-f-10 my-font-IYL co-sa-1">شماره کاربران رد می شود در صورتی که شماره تکراری باشد - شماره عضو ساختمان دیگری باشد - یا فرمت شماره درست نباشد - شماره دارای حروف باشد - عدد ها فارسی وارد شده باشد</span>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
                    <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_file_excel_licence"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                </div>
            </div>

        </div>
        <div class="bo-sa-1 page-error-one-format-excel page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> امکان آپلود غیر از فایل اکسل وجود ندارد، فرمت های مجاز xlsx </p>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_yoy">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

        <div class="bo-sa-1 page-error-one-size-excel page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> امکان آپلود فایل با حجم بالاتر از 5 مگابایت ممکن نسیت، در صورت نیاز میتوانید فایل اکسل خود را تقسیم به چند فایل کنید و یکی یکی اپلود کنید</p>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_yoy_2">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

        <div class="new-cost-public-page-21 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">برسی اطلاعات دریافت شده</p>
            <hr>

            <div class="row m-0 p-0">

                <div dir="rtl" class="col-6 p-1">
                    <span class="my-f-10 co-sa-1 my-font-IYM">شماره های تایید شده</span>
                    <div v-if="output_excel_accept.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 150px">
                        <div v-for="(mobile, index) in output_excel_accept" :key="index" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                            <i class="bi bi-circle-fill my-f-8" style="color: rgb(9, 140, 0)"></i> شماره همراه @{{mobile[0]}}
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

                    <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_ok_file_excel_licence">  ایجاد <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>

            </div>


        </div>
    @endif

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2 z-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">یادداشت های شما</p>

        <hr>

            <div  v-if="data_notes.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 550px;min-height: auto">

                <div v-for="(data, index) in data_notes" class="w-100 p-2 my-2 bo-sa-1 rounded-1">
                    <div @click="open_bill_desc(data.id)" class="d-flex justify-content-between align-items-center my-pointer">
                        <div>

                            <i class="bi bi-arrow-down-up p-1 bg-sa-4 n-s rounded-1 my-f-9 co-sa-1 mr-auto"></i>
                        </div>
                        <div>

                            <span class="p-1 bg-sa-6 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 n-s">@{{data.title}}</span>

                            <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                        </div>
                    </div>
                    <div dir="rtl" style="display: none" class='menu-list-notes' :id="'bill_desc_menu_'+data.id">
                        <div class="mt-3">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                توضیحات:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1 text-js text-ju">
                                @{{data.desc}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else>
                <x-none-data></x-none-data>

            </div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>



        </div>


    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2 z-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">قبض های شما</p>

        <hr>

        <div  v-if="data_bills.length > 0" class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 550px;min-height: 500px">
            <div v-for="(data, index) in data_bills" class="w-100 p-2 my-2 bo-sa-1 rounded-1">
                <div @click="open_bill_2_desc(data.id)" class="d-flex justify-content-between align-items-center my-pointer">
                    <div>

                        <i class="bi bi-arrow-down-up p-1 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                    </div>
                    <div>

                        <span class="p-1 bg-sa-6 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 ">@{{data.title}}</span>

                        <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                    </div>
                </div>
                <div dir="rtl" style="display: none" class="menu-list-bills" :id="'bill_desc_2_menu_'+data.id">
                    <div class="mt-3">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            توضیحات:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{data.title}}
                        </p>
                    </div>
                    <div class="mt-3">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            شناسه اشتراک:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{data.code_sharing}}
                        </p>
                    </div>
                    <div class="mt-3">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                            شناسه پرداخت:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{data.code_pay}}
                        </p>
                    </div>
                    <div class="mt-3">
                        <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                نوع قبض:
                        </p>
                        <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                            @{{data.bill_type.name}}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div v-else>
            <x-none-data></x-none-data>
        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
    </div>


</x-page-alert>

<x-show-msg></x-show-msg>
@endsection

@extends('panel.page')

@section('index')
@if(is_admin_org())
    <x-btn-page>
        <span @click="open_new_user" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-plus-lg mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >افزودن کاربر</button>
        </span>
        <span @click="open_new_desc_user_only" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-file-earmark-excel mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >افزودن اطلاعات با اکسل</button>
        </span>
        <span @click="open_new_desc_user" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-file-earmark-excel mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >افزودن کاربر با اکسل</button>
        </span>
        <span @click="export_user" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-file-earmark-excel mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >خروجی اطلاعات کاربران با اکسل</button>
        </span>
        <span @click="open_edit_plane" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-boxes mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >تغییر سرویس</button>
        </span>
        <span @click="open_edit_name" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-building-check mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >تغییر نام ساختمان</button>
        </span>
        <span @click="open_block" class="w-100 p-1 bo-sa-1 my-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-bounding-box mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >بلوک بندی</button>
        </span>
    </x-btn-page>
@endif


    <x-base>
        <div class=" w-100 " style="height: calc(100vh - 90px);">
            <div class="row" style="height: 100%">
                <div class="p-2 col-md-3 col-12 p-2 mt-2 mt-md-0"  >
                    <div class="w-100 h-100 bg-sa-3 sha-box-panel rounded-1">

                        <div>
                            <div class="w-100 rounded-top-2 bg-sa-3">

                                <div dir="rtl" class="col-12 d-flex mb-2 justify-content-between p-2 rounded-2 mt-4 mt-md-0 ">

                                    <div class="d-flex align-items-center ">
                                        <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                            <i class="bi bi-box-seam co-sa-1" style="font-size: 25px"></i>
                                        </span>
                                        <div class="d-flex flex-column mx-2">
                                            <span class="my-font-IYM my-f-11 co-sa-1">نرم افزار فعلی</span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center align-items-center">
                                        <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                            <i class="bi bi-arrow-90deg-down co-sa-1" style="font-size: 17px"></i>
                                        </span>
                                    </div>

                                </div>

                            </div>
                            <div class="w-100 p-2 overflow-y-scroll  bg-sa-3 mt-md-0" style="height: 85%">

                                <div class="w-100 d-flex justify-content-around align-items-center">
                                    <div class="my-font-IYM my-f-11 co-sa-1 p-1 rounded-1 bg-sa-7">
                                        <span>&hearts;</span><span>&hearts;</span>برای همه نیاز های شما
                                    </div>
                                    <div class="p-2 rounded-3">

                                        <img src="/lc.png" style="width: 70px" alt="logo">
                                    </div>
                                </div>

                                <div class=" my-2 d-flex flex-column justify-content-between align-items-center align-items-stretch">

                                    <div class="d-flex justify-content-between flex-fill align-items-center my-1 bo-sa-1 border-end-0 border-start-0 py-2">

                                        <span dir="rtl" class="my-f-11 my-font-IYL co-sa-1 p-1 rounded-1">{{dateFa(myWorld()->created_at)}}</span>
                                        <span class="my-f-11 my-font-IYM co-sa-1 p-1 rounded-1">تاریخ ثبت ساختمان</span>

                                    </div>

                                    <div class="d-flex justify-content-between flex-fill align-items-center my-1 bo-sa-1 border-end-0 border-start-0 py-2">

                                        <span dir="rtl" class="my-f-11 my-font-IYL co-sa-1 p-1 rounded-1">{{dateFa(myWorld()->date_start)}}</span>
                                        <span class="my-f-11 my-font-IYM co-sa-1 p-1 rounded-1">تاریخ شروع اشتراک</span>

                                    </div>

                                    <div class="d-flex justify-content-between flex-fill align-items-center my-1 bo-sa-1 border-end-0 border-start-0 py-2">

                                        <span dir="rtl" class="my-f-11 my-font-IYL co-sa-1 p-1 rounded-1">{{dateFa(myWorld()->date_end)}}</span>
                                        <span class="my-f-11 my-font-IYM co-sa-1 p-1 rounded-1">تاریخ پایان اشتراک</span>

                                    </div>

                                    <div class="d-flex justify-content-between flex-fill align-items-center my-1 bo-sa-1 border-end-0 border-start-0 py-2">

                                        <span dir="rtl" class="my-f-11 my-font-IYL co-sa-1 p-1 rounded-1 d-flex align-items-center">
                                            <span class="mx-1">{{myWorld()->plane->name}}</span>
                                            <img src="/{{myWorld()->plane->image}}" style="width: 20px" alt="{{myWorld()->plane->name}}">
                                        </span>
                                        <span class="my-f-11 my-font-IYM co-sa-1 p-1 rounded-1"> نوع اشتراک</span>

                                    </div>

                                    <div class="d-flex justify-content-between flex-fill align-items-center my-1 bo-sa-1 border-end-0 border-start-0 py-2">

                                        <span class="my-f-11 my-font-IYL co-sa-1 p-1 rounded-1">{{myWorld()->key}}</span>
                                        <span class="my-f-11 my-font-IYM co-sa-1 p-1 rounded-1">کلید اشتراک</span>

                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="p-2 col-md-6 col-12 p-2 mt-2 mt-md-0 mt-4 mt-md-0" >



                    <div class="w-100 h-100 bg-sa-3 sha-box-panel rounded-1">

                        <div class="w-100 rounded-top-2 bg-sa-3">

                            <div dir="rtl" class="col-12 d-flex mb-2 justify-content-between p-2 rounded-2 ">

                                <div class="d-flex align-items-center ">
                                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                        <i class="bi bi-people co-sa-1" style="font-size: 25px"></i>
                                    </span>
                                    <div class="d-flex flex-column mx-2">
                                        <span class="my-font-IYM my-f-11 co-sa-1">کاربران یا ساکنین</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center align-items-center">
                                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                        <i class="bi bi-arrow-90deg-down co-sa-1" style="font-size: 17px"></i>
                                    </span>
                                </div>

                            </div>

                        </div>

                        <div class="w-100 p-2 rounded-bottom-2 overflow-y-scroll bg-sa-3 mt-md-0" style="height: 85%">
                            <div class="d-flex">

                                <div class="w-100">

                                    <x-base-search>
                                        <x-form-search name="search_global_1" placeholder=" جستوجو با نام کاربری..." route="{{route('panel.info')}}"></x-form-search>
                                    </x-base-search>
                                </div>

                                <div class="w-100">

                                    <x-base-search>
                                        <x-form-search name="search_global_2" placeholder=" جستوجو با شمار همراه..." route="{{route('panel.info')}}"></x-form-search>
                                    </x-base-search>
                                </div>
                            </div>


                            <table dir="rtl" class="table table-hover mt-2">
                            <thead style="background-color: rgb(165, 165, 165)">
                                <tr >
                                    <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">وضعیت</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">نقش نمایشی</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">بلوک</th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                    @if (is_admin_org())
                                        <th class="my-font-IYL my-f-12 co-sa-1">حذف کاربران</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$user->name}}</th>
                                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">                                <span class="my-f-7 my-font-IYM co-sa-1 bg-sa-7 p-1 rounded-1"> فعال</span>                            </th>
                                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row"><span class="my-f-7 my-font-IYM co-sa-1 bg-sa-6 p-1 rounded-1"> {{$user->role->name}}</span></th>
                                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">

                                            @if (empty($user->block_id))
                                                <span class="my-f-8 my-font-IYM co-sa-1 bg-sa-6 p-1 rounded-1">بدون بلوک </span><i @click="open_edit_block_one({{$user->id}})" class="bi bi-box-arrow-in-up-right co-sa-1 my-f-13 my-pointer mx-1"></i>
                                            @else
                                                <span class="my-f-8 my-font-IYM co-sa-1 bg-sa-7 p-1 rounded-1"> {{$user->block->name}}</span><i @click="open_edit_block_one({{$user->id}})" class="bi bi-box-arrow-in-up-right co-sa-1 my-f-13 my-pointer mx-1"></i>
                                            @endif

                                        </th>
                                        <td class="my-f-11 my-font-IYL co-sa-2">{{jdate($user->updated_at)->format('%d، %B  %Y')}}</td>
                                        @if (is_admin_org())
                                            <td class="my-f-11 my-font-IYL co-sa-2"><button class="btn-sa-vl" @click="delete_user('{{$user->id}}')"> <i class="bi bi-trash3"></i> حذف کاربر</button></td>
                                        @endif

                                    </tr>

                                @empty
                                    <tr>
                                        <th>

                                        </th>
                                        <td></td>
                                        <td>
                                            <x-none-data></x-none-data>

                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>

                                    </tr>
                                @endforelse

                            </tbody>


                            </table>

                        </div>

                    </div>

                </div>
                <div class="p-2 col-md-3 col-12 p-2 mt-2 mt-md-0" >

                    <div class="w-100 h-100 bg-sa-3 sha-box-panel rounded-1">

                        <div class="col-12  overflow-y-scroll">
                            <div dir="rtl" class="col-12 bg-sa-3 d-flex mb-2 justify-content-between p-2 rounded-2 mt-4 mt-md-0 ">

                                <div class="d-flex align-items-center ">
                                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                        <i class="bi bi-buildings co-sa-1" style="font-size: 25px"></i>
                                    </span>
                                    <div class="d-flex flex-column mx-2">
                                        <span class="my-font-IYM my-f-11 co-sa-1">نمای کلی ساختمان شما</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center align-items-center">
                                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                        <i class="bi bi-arrow-90deg-down co-sa-1" style="font-size: 17px"></i>
                                    </span>
                                </div>

                            </div>
                            <div dir="rtl" class="w-100 row m-0  p-2 mt-4 mt-md-0" style="height: 85%">

                                <div class="w-100 h-100 p-2">
                                    <div class="w-100 h-100 bg-sa-3 d-flex flex-column justify-content-center align-items-center rounded-2 shadow p-2">

                                        <div class="d-flex flex-wrap align-items-center">
                                            <span class="my-2 mx-1 my-font-IYM my-f-10 co-sa-1 text-center bg-sa-6 p-1 rounded-1">تعداد کل قبوض عمومی ساختمان شما</span>
                                            <span class="my-f-10 my-font-IYB bg-sa-4 p-1 rounded-1 co-sa-1 text-center">{{myWorld()->bills->count()}}</span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center">
                                            <span class="my-2 mx-1 my-font-IYM my-f-10 co-sa-1 text-center bg-sa-6 p-1 rounded-1">تعداد کل اخطارهای عمومی ساختمان شما</span>
                                            <span class="my-f-10 my-font-IYB bg-sa-4 p-1 rounded-1 co-sa-1 text-center">{{myWorld()->warnings->count()}}</span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center">
                                            <span class="my-2 mx-1 my-font-IYM my-f-10 co-sa-1 text-center bg-sa-6 p-1 rounded-1">جمع کل بدهی ها ساکنین ساختمان شما</span>
                                            <span class="my-f-10 my-font-IYB bg-sa-4 p-1 rounded-1 co-sa-1 text-center">{{number_price(myWorld()->users->sum('total_debt'))}}</span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center">
                                            <span class="my-2 mx-1 my-font-IYM my-f-10 co-sa-1 text-center bg-sa-6 p-1 rounded-1">تعداد کل ساکنین یا کاربران ساختمان شما</span>
                                            <span class="my-f-10 my-font-IYB bg-sa-4 p-1 rounded-1 co-sa-1 text-center">{{myWorld()->users->count()}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-100 h-100  p-2">
                                    <div class="w-100 h-100 bg-sa-3 d-flex flex-column justify-content-center align-items-center rounded-2 shadow p-2">

                                        <div class="d-flex flex-column align-items-center bo-sa-1 p-2 rounded-2 ">
                                            <span class="my-2 my-font-IYL my-f-18 co-sa-1 text-center p-1 rounded-1">امتیاز ساختمان شما</span>
                                            <span class="my-f-18 my-font-IYB co-sa-1 text-center">{{number_format((myWorld()->bills->count() + myWorld()->warnings->count() + myWorld()->users->count()) / 30, 3)}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                </div>
            </div>
        </div>
    </x-base>

    <x-page-alert>


        <div v-if="data_delete_user.lenght != 0" class="new-cost-public-page-1 page-open bg-white rounded-2 p-2 pt-0">

            <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">اخطار

                                    <x-play url="https://www.aparat.com/v/mwut63l?startTime=398"></x-play>


            </p>
            <hr>
            <div class=" p-1" style="max-height: 100%;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از حذف کاربر با نام  @{{data_delete_user.name}} و شماره  @{{data_delete_user.mobile}} اطمینان دارید؟</p>
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-x-lg mx-1 my-f-15-i"></i>داده های که  بعد از حذف کاربر پاک خواهند شد</p>
                <ul>

                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">پیام های کاربر در بخش گفتوگو</span>
                        <span>تعداد : @{{data_delete_user.comment}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">هزینه های تقسیم شده که شامل پرداخت شده و پرداخت نشده است</span>
                        <span>تعداد : @{{data_delete_user.cost}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">درخواست های هزینه ثبت شده</span>
                        <span>تعداد : @{{data_delete_user.cost_r}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی نوتیفیکیشن های که برای این کاربر ثبت شده است</span>
                        <span>تعداد : @{{data_delete_user.notife}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی درخواست های برسی پرداختی های انجام شده</span>
                        <span>تعداد : @{{data_delete_user.payment}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی نقش های انتصاب داده شده به این کاربر</span>
                        <span>تعداد : @{{data_delete_user.role}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی رای های ثبت شده توسط این کاربر</span>
                        <span>تعداد : @{{data_delete_user.vote}}</span>
                    </li>

                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی اخطار های ثبت شده برای این کاربر</span>
                        <span>تعداد : @{{data_delete_user.warning}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی اخطار های که به این کار داده شده است</span>
                        <span>تعداد : @{{data_delete_user.warning_u}}</span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">تمامی مشخصات واحد این کاربر</span>
                    </li>
                    <li  class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">میزان بدهی دستی وارد شده برای این کاربر</span>
                        <span v-if="data_delete_user.debt">مقدار : @{{formatNumber(data_delete_user.debt)}} <x-to></x-to> </span>
                    </li>
                    <li class=" d-flex justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: #ff6c00">
                        <span class="text-end" dir="rtl">میزان بدهی های هزینه ها پرداخت نشده </span>
                        <span v-if="data_delete_user.detb_r" >مقدار : @{{formatNumber(data_delete_user.detb_r)}} <x-to></x-to></span>
                    </li>

                </ul>
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(0, 104, 0)"><i class="bi bi-check-lg mx-1 my-f-15-i"></i>داده های زیر از پنل شخصی کاربر حذف نمیشوند</p>

                <ul class="d-flex flex-wrap justify-content-end">

                    <li class=" d-flex mx-1 justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: rgb(0, 130, 0">
                        <span class="text-end" dir="rtl">یادداشت های شخصی</span>
                    </li>
                    <li class=" d-flex mx-1 justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: rgb(0, 130, 0">
                        <span class="text-end" dir="rtl">قبض های شخصی</span>
                    </li>
                    <li class=" d-flex mx-1 justify-content-between align-content-center my-font-IYM my-f-9 my-2" dir="rtl" style="color: rgb(0, 130, 0">
                        <span class="text-end" dir="rtl">اطلاعات هویتی مثل شماره موبایل و نام</span>
                    </li>

                </ul>

                    <a :href="'/panel/admin/admin/user/delete/'+id_comment" type="submit" class="btn-sa-vl btn-lg mx-2">  بله حذف شود <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </a>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
            <hr>
            <div class=" p-1" style="max-height: 100%;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> برای حذف خود از نرم افزار ابتدا امتیاز مدیریت را از بخش <a class="border-bottom co-sa-1" href="{{route('panel.admin.role')}}">مدیریت نقش/ کاربران</a> به شخص دیگر انتصاب دهدید سپس اغدام به حذف کنید</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>

        </div>

        @if(is_admin_org())

            <div class="new-cost-public-page-8 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">ایجاد ساکن جدید
                                        <x-play url="https://digiaparteman.ir/help/%D8%A7%D9%81%D8%B2%D9%88%D8%AF%D9%86-%DA%A9%D8%A7%D8%B1%D8%A8%D8%B1-%D8%AA%D8%BA%DB%8C%DB%8C%D8%B1-%D8%B3%D8%B1%D9%88%DB%8C%D8%B3"></x-play>

                </p>
                <hr>
                <form dir="rtl"  action="{{route('panel.admin.new.user')}}" method="post">
                    @csrf
                    <div class="d-flex justify-content-between align-content-center">
                        <div class="mb-3 mx-1">
                            <label for="mobile" class="label-sa">شماره همراه (اجباری) </label>
                            <input type="text"  value="{{old('mobile')}}" placeholder="*******0915" name="mobile" class="input-sa my-f-13-i" id="mobile">
                            @error('mobile')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3 mx-1">
                            <label for="name" class="label-sa"> نام کاربر (اجباری) </label>
                            <input placeholder="آقای/خانم..." value="{{old('name')}}" type="text" name="name" class="input-sa my-f-13-i" id="name">
                            @error('name')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <p dir="rtl" @click="open_det_new_user" dir="rtl" class="m-0 p-0 my-f-10 d-flex justify-content-between align-items-center bg-sa-6 p-1 rounded-1 mb-2 my-pointer my-font-IYL co-sa-1"> <span>اضافه کردن جزئيات بیشتر ... (اختیاری)</span> <i class="bi bi-arrow-down-up"></i> </p>
                    <div style="display: none" class="bo-sa-1  rounded-2 det_new_user">

                        <div class="d-flex justify-content-between p-2 align-content-center">
                            <div class="mb-1 mx-1">
                                <label for="home_size" class="label-sa my-f-8"> متراژ واحد به مترع مربع وارد شود</label>
                                <input placeholder="130" value="{{old('home_size')}}" type="text" name="home_size" class="input-sa my-f-13-i" id="home_size">
                                @error('home_size')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                            <div class="mb-1 mx-1">
                                <label for="home_family" class="label-sa my-f-8"> تعداد خانواده </label>
                                <input placeholder="4" value="{{old('home_family')}}" type="number" name="home_family" class="input-sa my-f-13-i" id="home_family">
                                @error('home_family')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                            <div class="mb-1">
                                <label for="home_parking" class="label-sa my-f-8"> پارکینگ </label>

                                <select class="select-sa" name="home_parking" id="home_parking" aria-label="Default select example">
                                    <option selected value="دارد">پارکینگ دارد</option>
                                    <option value="ندارد">پارکینگ ندارد</option>
                                </select>
                                @error('home_parking')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-between p-2 align-content-center">
                            <div >
                                <label for="home_store" class="label-sa my-f-8"> انباری </label>

                                <select class="select-sa"  name="home_store" id="home_store" aria-label="Default select example">
                                    <option selected value="دارد">انباری دارد</option>
                                    <option value="ندارد">انباری ندارد</option>
                                </select>
                                @error('home_store')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                            <div class="mb-1 mx-1">
                                <label for="home_room" class="label-sa my-f-8"> تعداد اتاق </label>
                                <input type="number" placeholder="3" value="{{old('hoom_room')}}" name="home_room" class="input-sa my-f-13-i" id="home_room">
                                @error('home_room')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                            <div >
                                <label for="home_type" class="label-sa my-f-8"> وضعیت ملک </label>

                                <select  class="select-sa" name="home_type" id="home_type" aria-label="Default select example">
                                    <option selected value="اجاره"> استیجاری</option>
                                    <option value="مالک"> مالک</option>
                                </select>
                                @error('home_type')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-between p-2 align-content-center">
                            <div class="mb-1 mx-1">
                                <label for="total_debt" class="label-sa my-f-8">  میزان بدهی اولیه </label>
                                <input type="text" value="{{old('total_debt')}}" placeholder="500.000" name="total_debt" class="input-sa my-f-13-i" id="total_debt">
                                @error('total_debt')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                            <div >
                                <label for="role_id" class="label-sa my-f-8"> نقش نمایشی </label>

                                <select class="select-sa" name="role_id" id="role_id" aria-label="Default select example">
                                    @foreach (RoleAllNotAdmin() as $role)
                                        <option @if($role->id == 1) selected  @endif value="{{$role->id}}">{{$role->name}}</option>

                                    @endforeach
                                </select>
                                @error('role_id')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>


                            <div class="mx-1">
                                <label for="home_type" class="label-sa my-f-8">  بلوک بندی </label>

                                <select class="select-sa" name="block_id" id="block_id" aria-label="Default select example">
                                    <option value="{{null}}" selected>بدون بلوک</option>
                                    @foreach (myBlock() as $block)
                                        <option value="{{$block->id}}">{{$block->name}}</option>

                                    @endforeach
                                </select>
                                @error('block_id')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <p dir="rtl" class="my-1 p-0 my-f-10 my-font-IYL co-sa-1">در صورتی که شماره موبایل کاربر جدید باشد رمز عبور همان شماره موبایل گاربر است حتما این موضوع را اطلاع دهید.</p>
                    <div class="my-1 my-font-IYL my-f-10 co-sa-1 text-end">میزان هزینه پرداختی شما طبق روز های باقی مانده محاسبه خواهند شد.</div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
                        <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                    </div>
                </form>

            </div>
            <div v-if="data_bills" class="new-cost-public-page-18 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">میزان پرداختی بر اساس روز های باقی مانده برای یک کاربر

                    <x-play url="https://digiaparteman.ir/help/%D8%A7%D9%81%D8%B2%D9%88%D8%AF%D9%86-%DA%A9%D8%A7%D8%B1%D8%A8%D8%B1-%D8%AA%D8%BA%DB%8C%DB%8C%D8%B1-%D8%B3%D8%B1%D9%88%DB%8C%D8%B3"></x-play>

                </p>
                <hr>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">مقدار پرداختی هر کاربر در پلن شما</span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{number_price(data_bills.plane_price)}} <x-to></x-to> </span>
                </div>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">روز های باقی مانده پنل شما</span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{data_bills.days}}</span>
                </div>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">تخفیف پله‌ای <i class="bi bi-question-circle-fill my-pointer" @click="open_off_page"></i> </span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{data_bills.off}}%</span>
                </div>
                <div v-if="data_bills.off > 0" class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-12 co-sa-1">مبلغ نهایی پرداختی</span>
                    <span class="mx-1 my-font-IYM my-f-13 co-sa-1" dir="rtl"><del class="mx-1 my-f-10">@{{number_price(parseInt(data_bills.total_price))}} <x-to></x-to></del> @{{number_price(parseInt(data_bills.next_off_total_price))}} <x-to></x-to> </span>
                </div>
                <div v-else class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-12 co-sa-1">مبلغ نهایی پرداختی</span>
                    <span class="mx-1 my-font-IYM my-f-13 co-sa-1">@{{number_price(parseInt(data_bills.total_price))}} <x-to></x-to></span>
                </div>
                <div class="mx-1 my-font-IYL my-f-12 co-sa-1 text-end">برنامه طبق روز های باقی مانده و با توجه پلن مورد نظر مقدار نهایی را محاسبه میکند</div>

                <div class="d-felx">

                    <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="open_pay_one_user">  ادامه <i class="bi bi-arrow-left my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>

            </div>
            <div class="new-cost-public-page-3 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">  تغییر سرویس</p>
                <hr>
                <div  class="p-2 rounded-1 overflow-y-scroll" style="max-height: 300px">

                    <div class="d-flex justify-content-around my-2 align-items-center flex-wrap">

                        @foreach (myPlane() as $plane)
                            @if ($plane->id == 1)
                                @if (myWorld()->test_plane == 'no')
                                    @if (myWorld()->plane_id != $plane->id)
                                        <a @click="edit_plane('{{$plane->id}}')" class="d-flex my-hover my-pointer shadow flex-column align-items-center justify-content-center bg-sa-4 p-3 rounded-1 shadow text-decoration-none" >
                                            <img src="/{{$plane->image}}" style="width: 50px" alt="{{$plane->name}}">
                                            <p class="my-f-14 co-sa-1 my-font-IYM my-3">{{$plane->name}}</p>

                                            <p class="my-font-IYL my-f-12 co-sa-1">{{number_price($plane->price)}} <x-to></x-to></p>
                                            <p class="my-font-IYL my-f-10 co-sa-1">هر کاربر در ماه</p>
                                        </a>
                                    @endif
                                @endif
                            @else
                                @if (myWorld()->plane_id != $plane->id)
                                    <a @click="edit_plane('{{$plane->id}}')" class="d-flex flex-column my-pointer shadow my-hover align-items-center justify-content-center bg-sa-4 p-3 rounded-1 shadow text-decoration-none" >

                                        <img src="/{{$plane->image}}" style="width: 50px" alt="{{$plane->name}}">
                                        <p class="my-f-14 co-sa-1 my-font-IYM my-3">{{$plane->name}}</p>

                                        <p class="my-font-IYL my-f-12 co-sa-1">{{number_price($plane->price)}} <x-to></x-to></p>
                                        <p class="my-font-IYL my-f-10 co-sa-1">هر کاربر در ماه</p>
                                    </a>
                                @endif
                            @endif

                        @endforeach
                    </div>

                </div>
                <p class="m-0 p-0 my-font-IYM my-f-10 co-sa-1 text-end">درصورتی که قصد تغییر نوع سرویس خود را دارید از این بخش میتواند اقدام کنید</p>


            </div>
            <div class="new-cost-public-page-4 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">افزودن ساکنین با اکسل
                                                            <x-play url="https://digiaparteman.ir/help/%D8%A7%D9%81%D8%B2%D9%88%D8%AF%D9%86-%DA%A9%D8%A7%D8%B1%D8%A8%D8%B1-%D8%AA%D8%BA%DB%8C%DB%8C%D8%B1-%D8%B3%D8%B1%D9%88%DB%8C%D8%B3"></x-play>

                </p>
                <hr>
                <div dir="rtl">
                    @csrf
                    <div>
                        <div>
                            <label for="formFile" class="form-label label-sa my-font-IYL my-f-11 co-sa-1">برای انتخاب فایل اکسل کیلک کنید یا فایل را در این بخش رها کنید</label>
                            <input class="input-sa bg-sa-4 file-upload-excel" type="file" @change="preview_files" >
                        </div>

                    </div>
                    <div class="p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 250px">
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">توجه :</p>
                        <span class="my-f-10 my-font-IYL co-sa-1">فرمت فایل اکسل باید به شکل زیر باشد <a href="{{route('panel.sample.excel', ['name' => 'add_user.xlsx'])}}" class="btn-sa-vvl">  <i class="bi bi-file-earmark-excel"></i> دانلود نمونه فایل   </a></span>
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
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">برنامه طبق روز های باقی مانده و با توجه پنلن مورد نظر و تعداد کاربران وارد شده مقدار نهایی را محاسبه میکند</span>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
                        <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_file_excel"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                    </div>
                </div>

            </div>

            <div class="new-cost-public-page-6 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">اضافه کردن اطلاعات کاربران با اکسل

                                                            <x-play url="https://digiaparteman.ir/help/%D8%A7%D9%81%D8%B2%D9%88%D8%AF%D9%86-%DA%A9%D8%A7%D8%B1%D8%A8%D8%B1-%D8%AA%D8%BA%DB%8C%DB%8C%D8%B1-%D8%B3%D8%B1%D9%88%DB%8C%D8%B3"></x-play>

                </p>
                <hr>
                <div dir="rtl">
                    @csrf
                    <div>
                        <div>
                            <label for="formFile" class="form-label label-sa my-font-IYL my-f-11 co-sa-1">برای انتخاب فایل اکسل کیلک کنید یا فایل را در این بخش رها کنید</label>
                            <input class="input-sa bg-sa-4 file-upload-excel" type="file" @change="preview_files" >
                        </div>

                    </div>
                    <div class="p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 250px">
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">توجه :</p>
                        <span class="my-f-10 my-font-IYL co-sa-1">فرمت فایل اکسل باید به شکل زیر باشد <a href="{{route('panel.sample.excel', ['name' => 'add_det.xlsx'])}}" class="btn-sa-vvl">  <i class="bi bi-file-earmark-excel"></i> دانلود نمونه فایل   </a></span>
                        <div class="my-2">
                            <table class="table table-bordered table-def w-100">
                                <thead>
                              <tr>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> بلوک بندی (نام بلوک) </th>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> نوع مالکیت (اجاره / مالک) </th>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> تعداد اتاق خواب وارد (تعداد) </th>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> انباری (دارد / ندارد)</th>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> پارکیگ (دارد / ندارد)</th>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> تعداد خانواده (نفر)</th>
                                <th class=" my-f-11 my-font-IYM co-sa-1"> متراژ واحد (متر مربع)</th>
                                <th class=" my-f-11 my-font-IYM co-sa-1">شماره همراه</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL"></td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">مالک</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">3</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">دارد</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">دارد</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">5</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">130</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">*******0915</td>
                              </tr>
                              <tr>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">C2-2</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">2</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">ندارد</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">ندارد</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">5</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">130</td>
                                <td dir="rtl" class="my-f-11 co-sa-1 my-font-IYL">*******0993</td>
                              </tr>
                            </tbody>

                            </table>
                        </div>
                        <span class="my-f-10 my-font-IYL co-sa-1">فرمت قابل قبول برای ایجاد فقط xlsx است</span>
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">برای بلوک بندی نام بلوک مجتمع خود را بنوسید درصورت داره بودن حروف لاتین به حروق بزرگ و کوچک توجه کنید و همچنین به فاصله های توجه کنید،در صورت نداشتن بلوک قسمت اخر را خالی بگذارید.</span>
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">حتما به ترتیب اطلاعات توجه کنید از سمت چپ ابتدا شماره همراه سپس دیگر اطلاعات</span>
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">نیازی به وارد کردن سطر اول که عبارت شماره همراه و دیگر اطلاعات نیست، فقط توجه داشته باشید که سطر اول از سمت چپ شماره همراه و دیگر سطر ها باید به همین شکل باشد</span>
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">شماره کاربران رد می شود در صورتی که شماره تکراری باشد - شماره عضو ساختمان دیگری باشد - یا فرمت شماره درست نباشد - شماره دارای حروف باشد - عدد ها فارسی وارد شده باشد</span>
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">ستون های که مجاز به وارد کردن 'دارد' یا 'ندارد' حتما باید بدون فاصله و بدون غلط املایی باشد در غیر این صورت اطلاعات به درستی وارد نمیشود</span>
                        <br>
                        <span class="my-f-10 my-font-IYL co-sa-1">ستون های که مجاز به وارد کردن 'اجاره' یا 'مالک' حتما باید بدون فاصله و بدون غلط املایی باشد در غیر این صورت اطلاعات به درستی وارد نمیشود</span>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
                        <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_file_excel_only"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                    </div>
                </div>

            </div>

            <div class="new-cost-public-page-5 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">برسی اطلاعات دریافت شده</p>
                <hr>

                <div class="row m-0 p-0">

                    <div dir="rtl" class="col-6 p-1">
                        <span class="my-f-10 co-sa-1 my-font-IYM">شماره های تایید شده</span>
                        <div v-if="output_excel_accept.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 100px">
                            <div v-for="(mobile, index) in output_excel_accept" :key="index" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                                <i class="bi bi-circle-fill my-f-8" style="color: rgb(9, 140, 0)"></i> شماره همراه @{{mobile[0]}} با نام @{{mobile[1]}}
                            </div>
                        </div>
                        <div v-else class="p-1 rounded-1 bo-sa-1" style="height: 100px;">

                            <div class="text-center my-f-11 co-sa-1 my-font-IYM">شماره مورد تایید یافت نشد</div>

                        </div>
                    </div>
                    <div dir="rtl" class="col-6 p-1">
                        <span class="my-f-10 co-sa-1 my-font-IYM">شماره های رد شده</span>
                        <div v-if="output_excel_reject.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 100px">
                            <div v-for="(mobile2, index1) in output_excel_reject" :key="index1" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                                <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 0, 0)"></i> شماره همراه @{{mobile2[0]}} با نام @{{mobile2[1]}}
                            </div>
                        </div>
                        <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 100px;">

                            <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                        </div>
                    </div>
                    <div class="col-12 mt-3 text-end" dir="rtl">
                        <span class="my-f-10 co-sa-1 my-font-IYM">خطا های شماره های رد شد</span>
                    </div>
                    <div dir="rtl" class="col-12 p-1">
                        <div v-if="output_excel_error.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 100px">
                            <div v-for="(error, index2) in output_excel_error" :key="index2" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                                <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 95, 0)"></i> @{{error}}
                            </div>
                        </div>
                        <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 100px;">

                            <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                        </div>
                    </div>
                    <div dir="rtl" class="col-12 shadow d-flex justify-content-between align-items-center  bg-sa-4 p-2 my-2 rounded-2">

                        <span class="my-f-12 co-sa-1 my-font-IYM mx-1"> شماره های تایید شده :‌@{{output_excel_accept.length}}</span>

                        @if(myWorld()->plane_id != 1)

                            <span v-if="off_excel > 0" class="my-f-14 co-sa-1 my-font-IYB mx-1"><del>@{{number_price(new_price_excel)}} <x-to/></del>  :مبلغ کل </span>
                            <span v-else class="my-f-14 co-sa-1 my-font-IYB mx-1">مبلغ کل: @{{number_price(new_price_excel)}} <x-to/> </span>
                        @endif

                    </div>
                    <div v-if="off_excel > 0" dir="rtl" class="col-12 shadow d-flex justify-content-between align-items-center  bg-sa-4 p-2 my-2 rounded-2">
                        @if(myWorld()->plane_id != 1)
                            <span class="my-f-12 co-sa-1 my-font-IYM mx-1">تخفیف پله‌ای: @{{off_excel}}% <i class="bi bi-question-circle-fill my-pointer" @click="open_off_page"></i></span>
                        @endif

                        @if(myWorld()->plane_id != 1)
                            <span class="my-f-14 co-sa-1 my-font-IYB mx-1"> @{{number_price(next_price_off_new_price_excel)}} <x-to/> :مبلغ پرداخت</span>
                        @endif

                    </div>
                    <div class="d-felx">

                        <form class="d-inline-block" action="{{route('panel.admin.pay.excel')}}">
                            <input type="hidden" :value="output_excel_accept" name="users">
                            <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2">  پرداخت <i class="bi bi-cash my-f-13-i" style="position: relative;top:2px"></i> </button>
                        </form>
                        <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </div>

                </div>


            </div>

            <div class="new-cost-public-page-7 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">برسی اطلاعات دریافت شده</p>
                <hr>

                <div class="row m-0 p-0">

                    <div dir="rtl" class="col-6 p-1">
                        <span class="my-f-10 co-sa-1 my-font-IYM">شماره های تایید شده</span>
                        <div v-if="output_excel_accept.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 100px">
                            <div v-for="(mobile, index) in output_excel_accept" :key="index" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                                <i class="bi bi-circle-fill my-f-8" style="color: rgb(9, 140, 0)"></i> شماره همراه @{{mobile[0]}}
                            </div>
                        </div>
                        <div v-else class="p-1 rounded-1 bo-sa-1" style="height: 100px;">

                            <div class="text-center my-f-11 co-sa-1 my-font-IYM">شماره مورد تایید یافت نشد</div>

                        </div>
                    </div>
                    <div dir="rtl" class="col-6 p-1">
                        <span class="my-f-10 co-sa-1 my-font-IYM">شماره های رد شده</span>
                        <div v-if="output_excel_reject.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 100px">
                            <div v-for="(mobile2, index1) in output_excel_reject" :key="index1" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                                <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 0, 0)"></i> شماره همراه @{{mobile2[0]}}
                            </div>
                        </div>
                        <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 100px;">

                            <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                        </div>
                    </div>
                    <div class="col-12 mt-3 text-end" dir="rtl">
                        <span class="my-f-10 co-sa-1 my-font-IYM">خطا های شماره های رد شد</span>
                    </div>
                    <div dir="rtl" class="col-12 p-1">
                        <div v-if="output_excel_error.length" class="w-100 h-100 p-1 rounded-1 bo-sa-1 overflow-y-scroll" style="max-height: 100px">
                            <div v-for="(error, index2) in output_excel_error" :key="index2" class="my-f-11 my-font-IYL co-sa-1 my-1 text-end">
                                <i class="bi bi-circle-fill my-f-8" style="color: rgb(178, 95, 0)"></i> @{{error}}
                            </div>
                        </div>
                        <div class="p-1 rounded-1 bo-sa-1" v-else style="height: 100px;">

                            <div class="text-center my-f-11 co-sa-1 my-font-IYM">خطای یافت نشد</div>

                        </div>
                    </div>
                    <div dir="rtl" class="col-12 shadow d-flex justify-content-between align-items-center  bg-sa-4 p-2 my-2 rounded-2">

                        <span class="my-f-12 co-sa-1 my-font-IYM mx-1"> شماره های تایید شده :‌@{{output_excel_accept.length}}</span>

                    </div>
                    <div class="d-felx">

                        <button type="button" class="btn-sa-vl my-2 btn-lg mx-2" @click="send_ok_file_excel_only">  ایجاد <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </div>

                </div>


            </div>

            <div class="new-cost-public-page-9 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">تایید دریافت خروجی
                                        <x-play url="https://digiaparteman.ir/help/%D8%A7%D9%81%D8%B2%D9%88%D8%AF%D9%86-%DA%A9%D8%A7%D8%B1%D8%A8%D8%B1-%D8%AA%D8%BA%DB%8C%DB%8C%D8%B1-%D8%B3%D8%B1%D9%88%DB%8C%D8%B3"></x-play>


                </p>
                <hr>
                <div class="w-100 h-100 p-1 rounded-1" >
                    <div class="my-f-11 my-font-IYL co-sa-2 my-1 text-end" style="line-height: 25px">
                        محتوا خروجی شامل شماره همراه، نام کاربری، متراژ ساختمان، تعداد خانواده، وضعیت انباری، وضعیت پارکینگ، وضعیت انباری و تعداد اتاق خواب ها
                    </div>
                    <div class="my-f-11 my-font-IYL co-sa-2 my-1 text-end" style="line-height: 25px">
                        پس از تایید فایل اکسل در پوشه دانلود ها دستگاه شما ذخیره می شود
                    </div>
                </div>
                <div class="d-felx">

                    <a href="{{route('panel.admin.export.user')}}" type="button" class="btn-sa-vl my-2 btn-lg mx-2">  تایید <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </a>
                    <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>
            </div>

            <div class="new-cost-public-page-10 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto;">
                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1 mb-2">فاکتور تغییر پنل روز های باقی مانده</p>
                <hr>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">مقدار پرداختی هر کاربر در پلن </span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{number_price(data_factor.plane_price)}} <x-to></x-to> </span>
                </div>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">تعداد کاربر حاضر</span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{data_factor.number_user}}</span>
                </div>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">روز های باقی مانده پنل شما</span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{data_factor.days}}</span>
                </div>
                <div class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-11 co-sa-1">تخفیف پله‌ای <i class="bi bi-question-circle-fill my-pointer" @click="open_off_page"></i> </span>
                    <span class="mx-1 my-font-IYM my-f-12 co-sa-1">@{{data_factor.off}}%</span>
                </div>
                <div v-if="data_factor.off > 0" class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-12 co-sa-1">مبلغ نهایی پرداختی</span>
                    <span class="mx-1 my-font-IYM my-f-13 co-sa-1"><del class="mx-1">@{{number_price(parseInt(data_factor.total_price))}} <x-to></x-to></del> @{{number_price(parseInt(data_factor.next_off_total_price))}} <x-to></x-to></span>
                </div>
                <div v-else class=" p-3 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-3" dir="rtl">
                    <span class="mx-1 my-font-IYL my-f-12 co-sa-1">مبلغ نهایی پرداختی</span>
                    <span class="mx-1 my-font-IYM my-f-13 co-sa-1">@{{number_price(parseInt(data_factor.total_price))}} <x-to></x-to></span>
                </div>
                <div class="mx-1 my-font-IYL my-f-12 co-sa-1 text-end">برنامه طبق روز های باقی مانده و با توجه پنلن مورد نظر و تعداد کاربران حاضر مقدار نهایی را محاسبه میکند</div>

                <div class="d-felx">

                    <a href="{{route('panel.admin.edit.plane.pay')}}" type="button" class="btn-sa-vl my-2 btn-lg mx-2">  پرداخت <i class="bi bi-cash my-f-13-i" style="position: relative;top:2px"></i> </a>
                    <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages">  بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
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

            <div class="bo-sa-1 alert-pay-excel page-open bg-white rounded-2 p-2">

                <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">تاییده پرداخت</p>
                <hr>
                <div class=" p-1" style="max-height: 350px;">
                    <p class="my-font-IYL my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> آیا از پرداخت مبلغ @{{number_price(new_price_excel)}} <x-to /> اطمینان دارید؟</p>
                    {{-- TODO : Link Pay Send tag a --}}
                        <a href="/" class="btn-sa-vl btn-lg mx-2">بله پرداخت شود <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </a>

                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>

            </div>


            <div class="new-cost-public-page-11 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">ویرایش نام ساختمان</p>
                <hr>
                <form class="" action="{{route('panel.admin.edit.name.build')}}" method="post">
                    @csrf

                    <div class="mb-3 ms-1">
                        <label for="builde_name" class="label-sa">نام ساختمان</label>
                        <input type="text" name="name" value="{{myWorld()->name}}" class="input-sa my-f-13-i" placeholder="ساختمان ..." id="builde_name">
                        @error('name')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1"> تایید <i class="bi bi-check my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                </form>
            </div>

            <div class="new-cost-public-page-12 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">بلوک های ثبت شده ساختمان شما
                                                                <x-play url="https://digiaparteman.ir/help/%D8%A8%D9%84%D9%88%DA%A9-%D8%A8%D9%86%D8%AF%DB%8C-%D9%85%D8%AC%D8%AA%D9%85%D8%B9"></x-play>

                </p>
                <hr>
                <div v-if="data_block.length > 0" class="overflow-y-scroll p-2" style="max-height: 300px">
                    <div v-for="(item, index) in data_block" :key="index" class="p-2 bg-sa-4 rounded-1 my-3 ">
                        <div class="d-flex justify-content-between align-items-center">
                            <span dir="rtl" class="my-f-10 my-font-IYL co-sa-1"><i class="bi bi-people my-f-15"></i> تعداد ساکنین : @{{item.count}} <i @click="show_user_block(item.id)" class="bi bi-eye my-f-12 p-1 bg-sa-6 my-pointer my-hover rounded-1"></i> </span>
                            <span dir="rtl" class="my-f-10 my-font-IYM co-sa-1"><i class="bi bi-x-diamond my-f-15"></i> @{{item.name}} </span>
                        </div>
                        <div class="d-flex mt-4">
                            <button class=" me-2 btn-sa-h" @click="open_delete_block(item.id)">حذف <i class="bi bi-trash3"></i> </button>
                            <button class=" me-2 btn-sa-vl" @click="open_edit_block(item.name, item.id)">ویرایش <i class="bi bi-pen"></i> </button>
                        </div>

                    </div>
                </div>
                <div v-else class="overflow-y-scroll" style="max-height: 200px">
                    <x-none-data></x-none-data>
                </div>
                <div>
                    <button type="button" class="btn-sa-vl btn-lg my-f-9 mx-1" @click="page_new_block"> بلوک جدید <i class="bi bi-plus my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                </div>
            </div>

            <div class="new-cost-public-page-13 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">ایجاد بلوک جدید</p>
                <hr>
                <div>
                    <form action="{{route('panel.admin.new.block')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 mx-1">
                            <label for="name" class="label-sa">نام بلوک</label>
                            <input type="text" name="name" class="input-sa my-f-13-i" id="name">
                            @error('name')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>

                        <div >
                            <label class="label-sa" for="user_id">
                                  ساکنین
                            </label>

                            <select class="select-sa" @click="get_user_for_admin" v-model="user_vote_id" name="user_id" id="user_id" aria-label="Default select example">
                                @forelse ($users as $user)
                                    <option value="{{$user->id}}">{{$user->name}} <i class="bi bi-trash3"></i> </option>
                                @empty
                                    <option>خطا در خواندن اطلعات</option>
                                @endforelse
                            </select>
                            @error('user_id')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL " style="color: red">{{$message}}</p>
                            @enderror
                        </div>

                        <div v-if="user_voter_names.length == 0" dir="rtl">

                            <p class="my-font-IYM my-f-11 text-center co-sa-1 my-2">بدون ساکن</p>
                        </div>

                        <div v-else>

                            <div dir="rtl" class="d-flex flex-wrap" >
                                <span  v-for="(name, index) in user_voter_names" class="m-2">
                                    <span  class="my-font-IYM my-f-11 co-sa-1 bg-sa-5 rounded-2 p-1 my-pointer user-vote" @click="delete_usr_vote(index)">@{{name}}</span>
                                </span>
                                <br>

                            </div>
                            <div class="d-flex justify-content-end my-2">

                                <button @click="delete_all_user" type="button" class="btn-sa-h"> حذف همه ساکنین <i class="bi bi-trash3"></i> </button>
                            </div>
                        </div>

                        <input type="hidden" name="users" :value="user_voter_ids">


                        <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </form>
                </div>
            </div>

            <div class="new-cost-public-page-14 page-open bg-white rounded-2 p-2">

                <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">حذف بلوک ساختمانی</p>
                <hr>
                <div class=" p-1" style="max-height: 350px;">
                    <p class="my-font-IYL my-f-12 my-2" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف این بلوک، در صورتی که ساکنی برای این بلوک در نظر گرفته باشد وضعیت بلوک آن به "بدون بلوک" تغییر میکند.</p>
                        <button type="submit" @click="ok_delete_block" class="btn-sa-vl btn-lg mx-2" >  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </div>

            </div>


            <div class="new-cost-public-page-15 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">ویرایش نام بلوک</p>
                <hr>
                <div>
                    <form :action="'/panel/admin/admin/edit/block/'+id_block" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 mx-1">
                            <label for="name" class="label-sa">نام بلوک</label>
                            <input type="text" :value="name_edit_block" name="name" class="input-sa my-f-13-i" id="name">
                            @error('name')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </form>
                </div>
            </div>

            <div class="new-cost-public-page-16 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">ساکنین بلوک مورد نظر</p>
                <hr>
                <div v-if="user_data_block.length > 0" class="overflow-y-scroll p-2" style="max-height: 300px">
                    <div v-for="(item, index) in user_data_block" :key="index" class="p-2 bg-sa-4 rounded-1 my-3 ">
                        <div class="">
                            <p dir="rtl" class="my-f-10 my-2 my-font-IYL co-sa-1">نام : @{{item.name}}</p>
                            <p dir="rtl" class="my-f-10 my-2 my-font-IYL co-sa-1">شماره : @{{item.mobile}}</p>
                            <div class="d-flex justify-content-start my-2">
                                <a :href="'/panel/admin/admin/delete/user/block/'+item.id" class="btn-sa-vl" > <i class="bi bi-trash3"></i> حذف</a>
                            </div>
                        </div>

                    </div>
                </div>
                <div v-else class="overflow-y-scroll" style="max-height: 200px">
                    <x-none-data></x-none-data>
                </div>
                <div>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                </div>
            </div>

            <div class="new-cost-public-page-17 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">تغییر بلوک ساختمان</p>
                <hr>

                <label for="home_block" class="label-sa my-f-8"> بلوک </label>
                <form :action="'/panel/admin/admin/edit/block/user/'+block_id_edit" method="POST">
                    <div class="mb-1">
                        @csrf
                        <select class="select-sa" id="home_block" name="id" aria-label="Default select example">
                            @forelse (myWorld()->blocks as $block)


                                <option value="{{$block->id}}">{{$block->name}}</option>

                            @empty

                                <option value="{{null}}">بلوک ثبت نشده</option>

                            @endforelse
                        </select>
                        @error('home_parking')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg mx-2">ویرایش <i class="bi bi-check my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-h btn-lg mx-2" @click="none_block_user"> بدون بلوک <i class="bi bi-border my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                </form>
            </div>

        @endif

    </x-page-alert>
<x-show-msg></x-show-msg>
@endsection

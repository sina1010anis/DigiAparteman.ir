@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>


        <a href="{{route('panel.admin.role')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            مدیریت نقش ها
        </a>

    </x-base-bare>
        <x-btn-page>
            <span @click="open_view_admins" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-person-gear mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >مدیران</button>
            </span>

        </x-btn-page>
        <x-title-page title="مدیر های ساختمان من" desc="نمایش تمامی نقش های ساکنین ساختمان شما" icon="bi-person-video2"></x-title-page>
        <x-base-search>
            <x-form-search name="search_global_1" placeholder=" نام ساکن..." route="{{route('panel.admin.role')}}"></x-form-search>
            <x-form-search name="search_global_2" placeholder=" شماره ساکن..." route="{{route('panel.admin.role')}}"></x-form-search>
        </x-base-search>
        <x-base-page>
            <x-slot:page>
                {{$users->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>

            <table dir="rtl" class="table table-hover mt-2">
            <thead style="background-color: rgb(165, 165, 165)">
                <tr >
                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                <th class="my-font-IYL my-f-12 co-sa-1">شماره موبایل</th>
                <th class="my-font-IYL my-f-12 co-sa-1">بلوک</th>
                <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نقش نمایشی</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نقش ها</th>
                <th class="my-font-IYL my-f-12 co-sa-1">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <th class="my-f-10 my-font-IYL co-sa-1" scope="row">{{$loop->index+1}}</th>
                        <td class="my-f-10 my-font-IYL co-sa-1 "><span class="bg-sa-6 p-1 rounded-1 bo-sa-5">{{$user->name}}</span></td>
                        <td class="my-f-10 my-font-IYL co-sa-1">{{$user->mobile}}</td>
                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">

                            @if (empty($user->block_id))
                                <span class="my-f-8 my-font-IYM co-sa-1 bg-sa-6 p-1 rounded-1">بدون بلوک </span><i @click="open_edit_block({{$user->id}})" class="bi bi-box-arrow-in-up-right co-sa-1 my-f-13 my-pointer mx-1"></i>
                            @else
                                <span class="my-f-8 my-font-IYM co-sa-1 bg-sa-7 p-1 rounded-1"> {{$user->block->name}}</span><i @click="open_edit_block({{$user->id}})" class="bi bi-box-arrow-in-up-right co-sa-1 my-f-13 my-pointer mx-1"></i>
                            @endif

                        </th>
                        <td class="my-f-10 my-font-IYL co-sa-1">{{dateFa($user->create_at)}}</td>
                        <td class="my-f-10 my-font-IYL co-sa-1 "><span class="bg-sa-7 p-1 rounded-1 bo-sa-1">{{$user->role->name}}</span></td>
                        <td class="my-f-10 my-font-IYL co-sa-2 d-flex flex-wrap">
                            @if ($user->role_id == 8)
                                <span class="my-f-10 my-font-IYL bg-sa-6 bo-sa-5 co-sa-1 p-1 rounded-1 mx-1">مدیریت اصلی</span>
                            @else
                                @forelse ($user->roles as $role)
                                    <span class="my-f-10 my-font-IYL bg-sa-6 co-sa-1 p-1 rounded-1 m-1">{{$role->role->name}}</span>
                                @empty
                                    <span class="my-f-10 my-font-IYL bg-sa-7 co-sa-1 p-1 rounded-1 m-1">بدون نقش</span>
                                @endforelse
                            @endif
                        </td>

                        <td  class="my-f-10 my-font-IYL co-sa-2"><button @click="open_det_user('{{$user->id}}')" class="btn-sa-vl"><i class="bi bi-search my-f-11"></i> مشخصات </button></td>
                    </tr>
                @empty
                    <tr>
                        <th>

                        </th>
                        <td></td>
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
        </x-base-page>



</x-base>

<x-page-alert>




    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4" style="max-height: 100%">
        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">مشخصات کاربر مورد نظر</p>
        <hr>

        <div @click="open_user_list" class="p-1 bg-sa-1 rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">مشخصات کاربری</span>
        </div>
        <div id="list_user" style="display: none;height: 250px!important;max-height: 250px!important" class="w-100 list-profile overflow-y-scroll bo-sa-1 rounded-2" >

            <div class="w-100 h-100 p-2">
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="my-f-10 co-sa-1 ">نام :‌ @{{data_prfile.name}}</span>
                        <span @click="open_input('name')" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div style="display: none" class="edit_input" id="input_name">
                        <div  class="d-flex">
                            <input v-model="new_name" placeholder="نام جدید را وارد کنید..." class="flex-grow-1 input-sa mx-2" type="text" style="background: none">
                            <button @click="edit_new_name" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>

                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="my-f-10 co-sa-1 ">شماره : @{{data_prfile.mobile}}</span>
                        <span @click="open_input('mobile')"  class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div style="display: none" class="edit_input" id="input_mobile">
                        <div  class="d-flex">
                            <input  v-model="new_mobile"  placeholder="شماره جدید را وارد کنید..." class="flex-grow-1 input-sa mx-2" type="text" style="background: none">
                            <button @click="edit_new_mobile" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                        <p v-if="error_mobile" class="my-font-IYL my-f-10 m-0 p-0 my-1" style="color: rgb(163, 0, 0)">@{{error_mobile}}</p>
                    </div>
                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="my-f-10 co-sa-1 "> نقش نمایشی : @{{data_prfile.role}}</span>
                        <span v-if="id_comment != {{auth()->user()->id}}" @click="open_input_alert('role')" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div v-if="id_comment != {{auth()->user()->id}}" style="display: none" class="edit_input" id="input_role">
                        <div  class="d-flex">
                            <select v-model="new_role_show"  class="select-sa w-100 bg-sa-6" style="background-color: #ffcba0 !important;" name="category_id" id="select_user_category">
                                <option value="0">یک مورد انتخاب کنید</option>
                                <option v-for="(role_4, index) in data_profile_all_role"  :value="role_4.id">@{{role_4.name}}</option>
                            </select>
                            <button @click="edit_new_role_new" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>

                        <div class="d-flex align-items-center flex-column my-2 bo-sa-1 p-2 rounded-1 shadow">
                            <span class="my-font-IYM my-f-12 co-sa-1">با زدن دکمه امتیاز مدیریت از شما گرفته خواهد شد و به کاربر فعلی انتصاب داده می شود. آیا از این عمل اطمینان دارد؟</span>
                            <button @click="open_edit_admin" class="btn-sa-vl">تغییر <i class="bi bi-arrow-repeat"></i> </button>
                        </div>
                    </div>
                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-2 my-1 d-flex justify-content-start align-items-center">

                    <span class="my-f-10 co-sa-1 ">نقش ها :    <span class="d-flex flex-wrap"><span v-if="data_profile_roles.length" class="p-1 bo-sa-1 rounded-1 mx-1 my-1" v-for="(role, index) in data_profile_roles">@{{role.role_name}}</span> <span v-else class="p-1 rounded-1 mx-1 my-1">بدون نقش</span> </span></span>

                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 d-flex justify-content-start align-items-center">

                    <span dir="rtl" class="my-f-10 co-sa-1 ">تاریخ ثبت :‌ @{{data_prfile.create}}</span>

                </div>

            </div>


        </div>

        <div @click="open_role_list" class="p-1 bg-sa-1 mt-2 rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">نقش ها</span>
        </div>
        <div  id="list_roles" style="display: none;max-height: 200px!important" class="w-100 list-profile overflow-y-scroll bo-sa-1 rounded-2" >
            <div v-if="data_profile_roles.length" class="w-100 h-100 p-2">
                <div v-for="(role_2, index) in data_profile_roles" class="bg-sa-6 rounded-1 p-1 my-1 d-flex justify-content-between align-items-center">
                    <span @click="delete_role_as_user(role_2.role_user_id)" class="p-1 rounded-1 " style="background-color: rgb(255, 151, 151);color:rgb(140, 0, 0)"><i class="bi bi-trash3 my-f-11"></i></span>
                    <span class="my-f-10 co-sa-1 ">@{{role_2.role_name}}</span>

                </div>
            </div>

            <div v-else class="w-100 h-100 p-2 text-center">
                <span class="my-f-10 co-sa-1 bg-sa-6 p-1 rounded-1">بدون نقش</span>
            </div>
        </div>

        <div @click="open_role_new" class="p-1 bg-sa-1 rounded-1 mb-1 mt-2 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">ایجاد نقش</span>
        </div>
        <div id="list_roles_new" style="display: none;" class="w-100 list-profile mt-1 overflow-y-scroll bo-sa-1 rounded-2" >
            <div class="w-100 h-100 p-2">

                <form v-if="data_profile_new_role.length" :action="'/panel/admin/admin/new/role/'+id_comment" method="post">
                    @csrf
                    <div class="ms-1">
                        <label class="label-sa" for="select_user_category">
                            انتخاب نقش جدید
                        </label>
                        <select v-model="role_id"  class="select-sa" name="id" id="select_user_category">
                            <option value="0">یک مورد انتخاب کنید</option>
                            <option v-for="(role_3, index) in data_profile_new_role"  :value="role_3.id">@{{role_3.name}}</option>
                        </select>
                    </div>
                    <button v-if="role_id != 0" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>

                <div v-else class="w-100 h-100 p-2 text-center">
                    <span class="my-f-10 co-sa-1 bg-sa-6 p-1 rounded-1">بدون نقش</span>
                </div>

            </div>


        </div>

        <div @click="open_list_home" class="p-1 bg-sa-1 rounded-1 mb-1 mt-2 d-flex my-pointer justify-content-between align-items-center">
            <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
            <span class="my-f-11 my-font-IYM co-sa-3">مشخصات واحد</span>
        </div>
        <div id="list_home" style="display: none;height: 250px!important;max-height: 250px!important" class="w-100 list-profile overflow-y-scroll bo-sa-1 rounded-2" >

            <div class="w-100 h-100 p-2">
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="my-f-10 co-sa-1 ">متراژ : @{{(data_prfile.home_size) ? data_prfile.home_size : 'وارد نشده'}}</span>
                        <span @click="open_list_home_user(1)" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>

                    </div>

                    <div  class="edit_input" id="home_user_1" style="display: none">
                        <div  class="d-flex">
                            <input v-model="new_name" placeholder="وارد کردن متراژ واحد اندازه بر حسب متر مربع است" class="flex-grow-1 input-sa mx-2" type="text" style="background: none">
                            <button @click="edit_new_home('home_size')" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>
                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="my-f-10 co-sa-1 ">تعداد اتاق : @{{(data_prfile.home_room) ? data_prfile.home_room : 'وارد نشده'}}</span>
                        <span @click="open_list_home_user(2)" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div  class="edit_input" id="home_user_2" style="display: none">
                        <div  class="d-flex">
                            <input v-model="new_name" placeholder="وارد کردن به صورت عددی مثل 5" class="flex-grow-1 input-sa mx-2" type="text" style="background: none">
                            <button @click="edit_new_home('home_room')" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>
                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="my-f-10 co-sa-1 "> انباری : @{{(data_prfile.home_store) ? data_prfile.home_store : 'وارد نشده'}}</span>
                        <span @click="open_list_home_user(3)" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div  class="edit_input" id="home_user_3" style="display: none">
                        <div  class="d-flex">
                            <select class="select-sa co-sa-1" v-model="new_name" style="background-color:#ffcba0!important" name="" id="">
                                <option value="دارد">دارد</option>
                                <option value="ندارد">ندارد</option>
                            </select>
                            <button @click="edit_new_home('home_store')" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>

                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-2 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="my-f-10 co-sa-1 "> پارکینگ : @{{(data_prfile.home_parking) ? data_prfile.home_parking : 'وارد نشده'}} </span>
                        <span @click="open_list_home_user(4)" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div  class="edit_input" id="home_user_4" style="display: none">

                        <div  class="d-flex">
                            <select class="select-sa co-sa-1" v-model="new_name" style="background-color:#ffcba0!important" name="" id="">
                                <option value="دارد">دارد</option>
                                <option value="ندارد">ندارد</option>
                            </select>
                            <button @click="edit_new_home('home_parking')" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>
                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="my-f-10 co-sa-1 ">تعداد نفرات : @{{(data_prfile.home_family) ? data_prfile.home_family : 'وارد نشده'}} </span>
                        <span @click="open_list_home_user(5)"  class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div  class="edit_input" id="home_user_5" style="display: none">
                        <div  class="d-flex">
                            <input v-model="new_name" placeholder="وارد کردن به صورت عددی مثل 3" class="flex-grow-1 input-sa mx-2" type="text" style="background: none">
                            <button @click="edit_new_home('home_family')" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>
                </div>
                <div dir="rtl" class="bg-sa-6 rounded-1 p-1 my-1 ">
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="my-f-10 co-sa-1 "> نوع مالکیت : @{{(data_prfile.home_type) ? data_prfile.home_type : 'وارد نشده'}} </span>
                        <span   @click="open_list_home_user(6)" class="p-1 rounded-1 my-pointer bo-sa-5" style="background-color: rgb(255, 196, 151);color:rgb(140, 75, 0)"><i class="bi bi-pen my-f-11"></i></span>
                    </div>
                    <div  class="edit_input" id="home_user_6" style="display: none">

                        <div  class="d-flex">
                            <select class="select-sa co-sa-1" v-model="new_name" style="background-color:#ffcba0!important" name="" id="">
                                <option value="مالک">مالک</option>
                                <option value="اجاره">اجاره</option>
                            </select>
                            <button @click="edit_new_home('home_type')" class="btn-sa-h align-self-center d-flex justify-content-between mx-2"> <i class="bi bi-download"></i> <span> ثبت </span></button>
                        </div>
                    </div>
                </div>


            </div>


        </div>

        <button type="button" class="btn-sa-vvl mt-2 btn-lg mt-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>
    <div class="new-cost-public-page-2 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>درصورتی که نقش به روی مدیریت اصلی تنظیم شود مدیریت شما لغو و به شخص جدید انتصاب داده می شود و همچنین تمام دسترسی های دیگر مثل مدیر حسابدار و... گرفته خواهد شده و در صورت نیاز مدیر جدید دسترسی های مورد نظر را به شما خواهد داد. آیا از این عمل اطمینان دارید؟</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_sing_one">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vl btn-lg mx-2" @click="edit_admin">بله اطمینان دارم <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
    <div class="new-cost-public-page-3 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYM my-f-12" style="color: rgb(216, 0, 0)" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>آیا از گرفتن امتیاز مورد نظر از این کاربر اطمینان دارید؟</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_delete">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vl btn-lg mx-2" @click="delete_role_admin_user">بله اطمینان دارم <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-4 pt-0" style="max-height: 100%">
        <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">مدیران ساختمان من</p>
        <hr>
        <div class=" p-2 bo-sa-1 mb-2 rounded-2 shadow" dir="rtl">
            <p class="my-font-IYM co-sa-1 my-f-10">دسترسی های معلق (برای ساخت سریع روی یکی از نقش های زیر کلیک کنید)</p>
            <div class="d-flex flex-wrap">
                @forelse (getRoleWorldNot(false) as $role)

                    <span @click="new_role_fase('{{$role->id}}')" class="p-2 rounded-1 bg-sa-6 co-sa-1 my-font-IYL my-f-11 my-pointer my-hover m-1 n-s" >
                        {{$role->name}}
                    </span>

                @empty

                    <x-none-data></x-none-data>

                @endforelse
            </div>

        </div>

        <div class="overflow-y-scroll" style="max-height: 200px;height: 200px">
            <table class="table table-hover" dir="rtl">
                <thead>
              <tr>
                <th class="my-font-IYM my-f-11 co-sa-1 text-center" scope="col">ردیف</th>
                <th class="my-font-IYM my-f-11 co-sa-1 text-center" scope="col">نام</th>
                <th class="my-font-IYM my-f-11 co-sa-1 text-center" scope="col">دسترسی</th>
                <th class="my-font-IYM my-f-11 co-sa-1 text-center" scope="col">وضعیت</th>
              </tr>
            </thead>
            <tbody>
                @forelse (getRoleWorldUser(false) as $user)
                    <tr>
                        <th class="my-font-IYL my-f-11 co-sa-1 text-center" scope="row">{{$loop->index+1}}</th>
                        <td class="my-font-IYL my-f-11 co-sa-1 text-center">{{$user->name}}</td>
                        <td class="my-font-IYL my-f-11 co-sa-1 text-center d-flex flex-wrap">
                            @foreach ($user->roles as $role)

                                <span class="my-font-IYL my-f-9 p-1 bo-sa-1 rounded-1 m-1">{{$role->role->name}}</span>

                            @endforeach
                        </td>
                        <td class="my-font-IYL my-f-11 co-sa-1 text-center"><span class="my-f-7 my-font-IYM co-sa-1 bg-sa-7 p-1 rounded-1">فعال</span></td>
                    </tr>

                @empty

                    <x-none-data></x-none-data>

                @endforelse
            </tbody>

            </table>
        </div>

        <button type="button" class="btn-sa-vvl mt-2 btn-lg mt-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-4" style="max-height: 100%">
        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">انتخاب کاربر</p>
        <hr>
        <form :action="'/panel/admin/admin/new/role/fast/'+id_role_fast" method="post">
            <div id="list_roles_new"  class="w-100 list-profile mt-1 rounded-2" >
                <div class="w-100 h-100 p-2">
                    @csrf
                    <div class="ms-1">
                        <label class="label-sa" for="select_user_category">
                            انتخاب کاربر برای نقش جدید
                        </label>
                        <select v-model="role_id"  class="select-sa" name="id" id="select_user_category">
                            <option value="0">یک ساکن را انتخاب کنید</option>
                            @forelse (myUserWorld() as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>

                </div>
            </div>
            <button v-if="role_id != 0" type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl mt-2 btn-lg mt-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-17 bo-sa-1 shadow page-open bg-white rounded-2 p-2 z-3" style="height: auto">
        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1 mb-2 n-s">تغییر بلوک ساختمان</p>
        <hr>

        <label for="home_block" class="label-sa my-f-8"> پارکینگ </label>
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

</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

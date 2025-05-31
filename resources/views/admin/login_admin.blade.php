@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">ویرایش اطلاعات هویتی</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">token</th>
                <th class="my-font-IYM my-f-10 co-sa-1">username</th>
                <th class="my-font-IYM my-f-10 co-sa-1">password</th>
                <th class="my-font-IYM my-f-10 co-sa-1">اخرین ویرایش</th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$admin->index+1}}</td>
                <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$admin->token}}</td>
                <td class="my-font-IYL my-f-10 co-sa-1">{{$admin->username}}</td>
                <td class="my-font-IYL my-f-10 co-sa-1">{{$admin->password}}</td>
                <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($admin->updated_at)}}</td>
                <td>
                    <a @click="open_login_admin('{{$admin->id}}', '{{myAdmin()->token}}')" class="btn-sa-vl text-decoration-none my-pointer"><i class="bi bi-pen"></i></a>
                </td>
            </tr>
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش اطلاعات ورود مدیر</p>
        <hr>

        <div>
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="user_local" class="label-sa">نام کاربری فعلی</label>
                    <input type="text" name="user_local" v-model="user_local" value="{{old('user_local')}}" class="input-sa my-f-13-i" id="user_local">
                    @error('user_local')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="pass_local" class="label-sa">رمز عبور فعلی</label>
                    <input type="text" name="pass_local" v-model="pass_local" value="{{old('pass_local')}}" class="input-sa my-f-13-i" id="pass_local">
                    @error('pass_local')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <hr>
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="user_new" class="label-sa">نام کاربری جدید</label>
                    <input type="text" name="user_new" v-model="user_new" value="{{old('user_new')}}" class="input-sa my-f-13-i" id="user_new">
                    @error('user_new')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="pass_new" class="label-sa">رمز عبور جدید</label>
                    <input type="text" name="pass_new" v-model="pass_new" value="{{old('pass_new')}}" class="input-sa my-f-13-i" id="pass_new">
                    @error('pass_new')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div class="bg-sa-6 rounded-2 my-2 p-2 my-font-IYL my-f-11 co-sa-1 text-js text-ju" dir="rtl">

                <i class="bi bi-exclamation-lg my-f-13-i"></i>
                بعد از ویرایش اطلاعات مقدار token هم تغییر میکند، در صورت تایید شدن ویرایش تمامی اطلاعات جدید علاوه بر token جدید فقط یک بار نمایش داده میشود حتما اطلاعات را در جای ایمن نگهداری کنید.

            </div>
            <div class="bg-sa-6 rounded-2 my-2 p-2 my-font-IYL my-f-11 co-sa-1 text-js text-ju" dir="rtl">

                <i class="bi bi-exclamation-lg my-f-13-i"></i>
                پیشنهاد میشود از رمز عبور های عادی استفاده نکنید و در همین صفحه با استفاده از دکمه رمز ایمن یک رمز عبور قدرتمند دریافت کنید و استفاده کنید.

            </div>
        </div>

        <button type="button" class="btn-sa-vl btn-lg mx-2" @click="send_data_for_edit_admin('{{myAdmin()->token}}')">جدید <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-l btn-lg mx-2" @click="safe_password">رمز ایمن <i class="bi bi-key my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2 page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i>رمز عبور یا نام کاربری قدیمی نادرس وارد شده است.</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2 page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i>اطلاعات وارد شده ناقص وارد شده است</p>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_ones_in">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2 page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">عملیات با موفقت انجام شد</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">

            <div class="p-2 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-1" >

                <p class="my-font-IYM my-f-11 co-sa-2"><span id="data_token">@{{data_new_admin[0]}}</span> <i class="bi bi-copy mx-1 my-pointer" @click="copy_txt('data_token')"></i></p>
                <p class="my-font-IYB my-f-11 co-sa-1">نا :م کاربری</p>

            </div>
            <div class="p-2 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-1" >

                <p class="my-font-IYM my-f-11 co-sa-2"><span id="data_username">@{{data_new_admin[1]}}</span> <i class="bi bi-copy mx-1 my-pointer" @click="copy_txt('data_username')"></i></p>
                <p class="my-font-IYB my-f-11 co-sa-1">نا :م کاربری</p>

            </div>
            <div class="p-2 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-1" >

                <p class="my-font-IYM my-f-11 co-sa-2"><span id="data_password">@{{data_new_admin[2]}}</span> <i class="bi bi-copy mx-1 my-pointer" @click="copy_txt('data_password')"></i></p>
                <p class="my-font-IYB my-f-11 co-sa-1"> :رمز عبور</p>

            </div>

            <div class="bg-sa-6 rounded-2 my-2 p-2 my-font-IYL my-f-11 co-sa-1 text-js text-ju" dir="rtl">

                <i class="bi bi-exclamation-lg my-f-13-i"></i>
                بعد از بستن این صفحه دو ثانیه بعد مجدد به صفحه اصلی هدایت خواهید شد

            </div>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_go_to_admin">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2 page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">نمایش پسور ایمن</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">

            <div class="p-2 rounded-1 bg-sa-4 d-flex justify-content-between align-items-center my-1" >

                <p class="my-font-IYM my-f-11 co-sa-2"><span id="safe_pass">@{{safe_pass}}</span> <i class="bi bi-copy mx-1 my-pointer" @click="copy_txt('safe_pass')"></i></p>
                <p class="my-font-IYB my-f-11 co-sa-1">پسور ایمن: </p>

            </div>


            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_go_to_password">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
</x-page-alert>

@endsection

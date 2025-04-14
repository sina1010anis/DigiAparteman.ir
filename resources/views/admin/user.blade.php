@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$users->count()}} تست) ({{$users->count() - 30}} واقعی)</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">کاربران دیجیتال آپارتمان</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">نام</th>
                <th class="my-font-IYM my-f-10 co-sa-1">موبایل</th>
                <th class="my-font-IYM my-f-10 co-sa-1">وضعیت تایید</th>
                <th class="my-font-IYM my-f-10 co-sa-1">نام ساختمان</th>
                <th class="my-font-IYM my-f-10 co-sa-1">نقش نمایشی</th>
                <th class="my-font-IYM my-f-10 co-sa-1">بدهی دستی</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تاریخ ثبت</th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{$user->mobile}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{$user->name}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{!!($user->status) ? '<span class="badge text-bg-success">تایید</span>' : '<span class="badge text-bg-warning">عدم تایید</span>'!!}</td>
                    @if ($user->world_id == '5')
                        <td class="my-font-IYL my-f-10 multi-line"><span class="bg-sa-1 co-sa-3 p-1   rounded-1">بدون ساختمان</span> </td>
                    @elseif ($user->world_id == null)
                        <td class="my-font-IYL my-f-10 multi-line"><span class="bg-sa-2 co-sa-3 p-1   rounded-1">خروج از ساختمان</span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="bg-sa-5 co-sa-1 p-1   rounded-1" @click="open_det_world_admin('{{$user->world->id}}', '{{myAdmin()->token}}')">{{$user->world->name}}</span> </td>
                    @endif
                    @if ($user->role_id == '8')
                        <td class="my-font-IYL my-f-10 multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-success">مدیر اصلی</span></span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="co-sa-3 p-1 my-hover  rounded-1"><span class="badge text-bg-info">{{$user->role->name}}</span></span> </td>
                    @endif
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{($user->debt) ? $user->debt: '0'}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($user->created_at)}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 "><i class="bi bi-pencil-square bg-sa-5 p-1 my-pointer rounded-1 my-f-15" @click="show_det_user_admin('{{$user->id}}', '{{myAdmin()->token}}')"></i></td>
                    {{-- <td>
                        <a @click="open_tiket_admin('{{$data->id}}', '{{myAdmin()->token}}')" class="btn-sa-vl text-decoration-none my-pointer"><i class="bi bi-envelope"></i></a>
                    </td> --}}
                </tr>
            @empty
                <tr>
                    <td></td>
                    <td ></td>
                    <td></td>
                    <td class="multi-line">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <i class="bi bi-file-earmark-x my-f-18 co-sa-1"></i>
                            <span dir="rtl" class="my-font-IYM my-f-10 co-sa-1 text-center my-1">داده یافت نشد...!</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endforelse
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2" v-if="data_support_admin">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">مشخصات کاربر</p>
        <hr>

        <form :action="'\/admin/'+'{{myAdmin()->token}}'+'/edit/data/user/'+id_chat_admin" method="POST">
            <div style="max-height: 350px" >

                @csrf
                <div class="mb-3 ms-1 w-100">
                    <label for="name_profile" class="label-sa">نام کاربری</label>
                    <input type="text" name="name" :value="data_support_admin.name" class="input-sa my-f-13-i" placeholder="3" id="name_profile">
                    @error('name')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="mb-3 ms-1 w-100">
                    <label for="mobile_profile" class="label-sa">موبایل</label>
                    <input type="text" name="mobile" :value="data_support_admin.mobile" class="input-sa my-f-13-i" placeholder="3" id="mobile_profile">
                    @error('mobile')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">ویرایش <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2" v-if="data_support_admin_2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">مشخصات کاربر</p>
        <hr>


            <div class="overflow-y-scroll p-3 overflow-x-hidden" style="max-height: 350px" >


                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">نام ساختمان</label>
                    <input type="text"  :value="data_support_admin_2.name" class="input-sa my-f-13-i" placeholder="3">
                </div>

                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">وضعیت پلن رایگان</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.test_plane" class="input-sa my-f-13-i" placeholder="3">
                </div>
                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">شروع اشتراک ساختمان</label>
                    <input type="text"  :value="data_support_admin_2.date_start" class="input-sa my-f-13-i" placeholder="3">
                </div>

                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">پایان اشتراک ساختمان</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.date_end" class="input-sa my-f-13-i" placeholder="3">
                </div>


                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">کلید اشتراک</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.key" class="input-sa my-f-13-i" placeholder="3">
                </div>

                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">ایدی منو مخفی</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.menu_hidden" class="input-sa my-f-13-i" placeholder="3">
                </div>
                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">وضعیت نگهبانی</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.gurd_hidden" class="input-sa my-f-13-i" placeholder="3">
                </div>
                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">لینک زین پال</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.link_pay" class="input-sa my-f-13-i" placeholder="3">
                </div>
                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">توکن پیام رسان</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.token" class="input-sa my-f-13-i" placeholder="3">
                </div>
                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">پلن اکانت</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.plane_id" class="input-sa my-f-13-i" placeholder="3">
                </div>
                <div class="mb-3 ms-1 w-100">
                    <label class="label-sa">کاربر ذخیره</label>
                    <input type="text" name="mobile" :value="data_support_admin_2.temp_user" class="input-sa my-f-13-i" placeholder="3">
                </div>
            </div>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

</x-page-alert>

@endsection

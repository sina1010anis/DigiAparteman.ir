@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{10}} تست) ({{$worlds->count() - 10}} واقعی)</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">ساختمان های دیجیتال آپارتمان</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">نام</th>
                <th class="my-font-IYM my-f-10 co-sa-1">وضعیت پنل تست</th>
                <th class="my-font-IYM my-f-10 co-sa-1">شروع اشتراک</th>
                <th class="my-font-IYM my-f-10 co-sa-1">پایان اشتراک</th>
                <th class="my-font-IYM my-f-10 co-sa-1">کلید اشتراک</th>
                <th class="my-font-IYM my-f-10 co-sa-1">وضعیت نگهبانی</th>
                <th class="my-font-IYM my-f-10 co-sa-1">لینک  پرداخت</th>
                <th class="my-font-IYM my-f-10 co-sa-1">توکن پیام رسان</th>
                <th class="my-font-IYM my-f-10 co-sa-1">نوع پلن</th>
                <th class="my-font-IYM my-f-10 co-sa-1">ذخیره کاربر</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تاریخ ثبت</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($worlds as $world)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{$world->name}}</td>
                    @if ($world->test_plane == 'no')
                        <td class="my-font-IYL my-f-10 multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-danger">دریافت نشده</span></span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-success">دریافت شده</span></span> </td>
                    @endif
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($world->date_start)}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($world->date_end)}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{$world->key}}</td>
                    @if ($world->gurd_hidden == 1)
                        <td class="my-font-IYL my-f-10 multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-success">فعال</span></span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-danger">غیر فعال</span></span> </td>
                    @endif
                    @if ($world->link_pay)
                        <td class="my-font-IYL my-f-10 multi-line"><span class="co-sa-1 p-1   rounded-1">{{$world->link_pay}}</span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-danger">بدون لینک</span></span> </td>
                    @endif
                    @if ($world->token)
                        <td class="my-font-IYL my-f-10 multi-line"><span class="co-sa-1 p-1   rounded-1">{{$world->token}}</span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-warning">بدون توکن</span></span> </td>
                    @endif
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{$world->plane->name}}</td>
                    @if ($world->temp_user)
                        <td class="my-font-IYL my-f-10 multi-line"><span class="co-sa-1 p-1   rounded-1">{{$world->temp_user}}</span> </td>
                    @else
                        <td class="my-font-IYL my-f-10  multi-line"><span class="co-sa-3 p-1   rounded-1"><span class="badge text-bg-primary">بدون ذخیره</span></span> </td>
                    @endif
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($world->created_at)}}</td>

                </tr>
            @empty
                <tr>
                    <td></td>
                    <td></td>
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
                    <td></td>
                    <td></td>
                </tr>
            @endforelse
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">پیام های پشتیبانی خصوصی</p>
        <hr>

        <div class="overflow-y-scroll" style="max-height: 350px" >

            <div v-for="(data, index) in data_support_admin" :key="index">

                <div  v-if="data.from == 'user'" class="w-100 p-2 bg-sa-6 bo-sa-5 rounded-2 my-3">

                    <p dir="rtl" class="my-font-IYL my-f-10 co-sa-1 opacity-50">پیام کاربر</p>

                    <div v-if="is_null(data.image)" class="d-flex justify-content-center align-items-center">
                        <img :src="'\/storage/'+data.image" alt="">
                    </div>

                    <div dir="rtl" class="my-font-IYM text-js text-ju my-f-11 co-sa-1">

                        @{{data.body}}

                    </div>

                    <div class="my-font-IYM my-f-11 co-sa-1 opacity-50">
                        @{{dateFa(data.created_at)}}
                    </div>

                </div>

                <div v-else class="w-100 p-2 bg-sa-7 bo-sa-1 rounded-2 my-3">

                    <p dir="rtl" class="my-font-IYL my-f-10 co-sa-1 opacity-50">پیام پشتیبان</p>

                    <div v-if="is_null(data.image)" class="d-flex justify-content-center align-items-center">
                        <img :src="'\/storage/'+data.image" alt="">
                    </div>

                    <div dir="rtl" class="my-font-IYM text-js text-ju my-f-11 co-sa-1">

                        @{{data.body}}

                    </div>

                    <div class="my-font-IYM my-f-11 co-sa-1 opacity-50">
                        @{{dateFa(data.created_at)}}
                    </div>

                </div>

            </div>
        </div>

        <button type="button" class="btn-sa-vl btn-lg mx-2" @click="new_chat_admin">جدید <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>


    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ارسال پیام جدید</p>
        <hr>

        <form class="upload-form" :action="'\/admin/'+'{{myAdmin()->token}}'+'/new/tiket/public/'+id_chat_admin" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن پیام</label>
                <textarea dir="rtl" type="text" name="body" v-model="desc_clean" class=" text-end textarea-sa my-f-13-i" placeholder="لطفا قبل از ورود به ساختمان ..." id="desc_cost_public"></textarea>
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <input type="file" name="image_1">


            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

</x-page-alert>

@endsection

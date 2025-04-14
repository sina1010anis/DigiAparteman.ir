@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$helps->count()}} واقعی)</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">بستر های  پشتیبانی خصوصی</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">موضوع</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تاریخ ثبت</th>
                <th class="my-font-IYM my-f-10 co-sa-1"> پیام ها</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($helps as $data)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->title}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($data->created_at)}}</td>
                    <td>
                        <a @click="open_tiket_admin('{{$data->id}}', '{{myAdmin()->token}}')" class="btn-sa-vl text-decoration-none my-pointer"><i class="bi bi-envelope"></i></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td></td>
                    <td class="multi-line">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <i class="bi bi-file-earmark-x my-f-18 co-sa-1"></i>
                            <span dir="rtl" class="my-font-IYM my-f-10 co-sa-1 text-center my-1">داده یافت نشد...!</span>
                        </div>
                    </td>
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


            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

</x-page-alert>

@endsection

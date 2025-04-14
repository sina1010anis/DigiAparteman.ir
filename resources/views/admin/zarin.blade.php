@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$zarins->count()}} واقعی)</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">بستر های  پشتیبانی</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1">شماره موبایل</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">کد شبا بانکی</th>
                <th class="my-font-IYM my-f-10 co-sa-1">فایل کارت ملی</th>
                <th class="my-font-IYM my-f-10 co-sa-1">فایل فورم زرین</th>
                <th class="my-font-IYM my-f-10 co-sa-1">توضیحات</th>
                <th class="my-font-IYM my-f-10 co-sa-1">وضعیت</th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($zarins as $data)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->user->mobile}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->shaba}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1"><a href="{{route('admin.download.file', ['token' => myAdmin()->token, 'patch' => (explode('/', $data->cart))[2], 'id' => $data->user_id])}}">دانلود فایل</a></td>
                    <td class="my-font-IYL my-f-10 co-sa-1"><a href="{{route('admin.download.file', ['token' => myAdmin()->token, 'patch' => (explode('/', $data->form))[2], 'id' => $data->user_id])}}">دانلود فایل</a></td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{$data->body}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{$data->status}}</td>
                    <td>
                        <a @click="open_edit_zarin_request('{{$data->id}}')" class="btn-sa-vl text-decoration-none my-pointer"><i class="bi bi-search"></i></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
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
                </tr>
            @endforelse
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش درخواست لینک پرداخت</p>
        <hr>

        <form  :action="'/admin\/'+'{{myAdmin()->token}}'+'/edit/request/zarin/'+id_comment" method="POST">
            @csrf
            <div class="ms-1">
                <label class="label-sa" for="select_user_category">
                    تغییر وضعیت
                </label>
                <select class="select-sa" name="status" id="select_user_category" aria-label="Default select example">
                        <option value="برسی دیجیتال آپارتمان">برسی دیجیتال آپارتمان</option>
                        <option value="برسی زرین پال">برسی زرین پال</option>
                        <option value="رد شده توسط دیجیتال آپارتمان">رد شده توسط دیجیتال آپارتمان</option>
                        <option value="رد شدن توسط زرین پال">رد شدن توسط زرین پال</option>
                        <option value="تایید شدن اطلاعات">تایید شدن اطلاعات</option>
                        <option value="دریافت لینک پرداخت">دریافت لینک پرداخت</option>

                </select>
            </div>

            <div class="me-1">
                <label for="title_cost_public" class="label-sa">توضیحات</label>
                <input type="text" name="body" value="{{old('body')}}" v-model="cost_request_title" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="title_cost_public">
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2" >ویرایش <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>


    </div>

</x-page-alert>

@endsection

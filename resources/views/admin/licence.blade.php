@extends('admin.page')

@section('index')
<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$licences->count()}} واقعی)</p>

    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">بستر های  پشتیبانی</p>
</div>

<x-btn-page>

    <span @click="open_new_lic" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
        <i class="bi bi-plus mx-2 co-sa-1 mx-1 my-f-15"></i>
        <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">مقاله جدید</span>
    </span>
</x-btn-page>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">نام وارد شده</th>
                <th class="my-font-IYM my-f-10 co-sa-1">محتوا</th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($licences as $licence)

                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$licence->index+1}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$licence->title}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{!!$licence->body!!}</td>
                    <td>
                        <a @click="open_edit_licence(`{{$licence->id}}`, `{{$licence->title}}`, `{{$licence->body}}`)" class="btn-sa-l m-2 text-decoration-none my-pointer"><i class="bi bi-pen"></i>ویرایش</a>
                        <a href="{{route('admin.delete.licence', ['token' => myAdmin()->token, 'id' => $licence->id])}}" class="btn-sa-vl m-2 text-decoration-none my-pointer"><i class="bi bi-trash"></i>حذف</a>
                    </td>
                </tr>
            @empty

                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4"></td>
                    <td class="my-font-IYL my-f-10 co-sa-1"><x-none-data></x-none-data></td>
                    <td class="my-font-IYL my-f-10 co-sa-1"></td>
                    <td class="my-font-IYL my-f-10 co-sa-1"></td>
                </tr>
            @endforelse
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">


        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ساخت مجوز جدید</p>
        <hr>

        <form action="{{route('admin.new.licence', ['token' => myAdmin()->token])}}" method="post">
            @csrf

            <div class="me-1">
                <label for="title_cost_public" class="label-sa">موضوع مجوز</label>
                <input type="text" name="title"  class="input-sa my-f-13-i" placeholder="مجوز اینماد" id="title_cost_public">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="me-1">
                <label for="title_cost_public_2" class="label-sa">محتوا مجوز</label>
                <input type="text" name="body"  v-model="title_art" class="input-sa my-f-13-i" placeholder="HTML" id="title_cost_public_2">
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="my-2">
                <p class="my-f-12 my-font-IYB co-sa-1 ">نمایش کاربر</p>
                <div class="preview-box" v-html="title_art" style="margin-top: 10px; border: 1px solid #ccc; padding: 10px;"></div>
            </div>
            <div>
                <button type="submit" class="btn-sa-vl btn-lg mx-2">ایجاد <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>
        </form>



    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">


        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش مجوز </p>
        <hr>

        <form :action="'/admin/'+'{{myAdmin()->token}}'+'/edit/licence/'+cost_id" method="post">
            @csrf

            <div class="me-1">
                <label for="title_cost_public" class="label-sa">موضوع مجوز</label>
                <input type="text" name="title" v-model="title_art_3" class="input-sa my-f-13-i" placeholder="مجوز اینماد" id="title_cost_public">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="me-1">
                <label for="title_cost_public_2" class="label-sa">محتوا مجوز</label>
                <input type="text" name="body"  v-model="title_art_2" class="input-sa my-f-13-i" placeholder="HTML" id="title_cost_public_2">
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="my-2">
                <p class="my-f-12 my-font-IYB co-sa-1 ">نمایش کاربر</p>
                <div class="preview-box" v-html="title_art_2" style="margin-top: 10px; border: 1px solid #ccc; padding: 10px;"></div>
            </div>
            <div>
                <button type="submit" class="btn-sa-vl btn-lg mx-2">ایجاد <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>
        </form>



    </div>

</x-page-alert>
@endsection

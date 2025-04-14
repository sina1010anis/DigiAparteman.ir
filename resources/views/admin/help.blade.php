@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$helps->count()}} واقعی)</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">بستر های  پشتیبانی</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">موضوع</th>
                <th class="my-font-IYM my-f-10 co-sa-1">شماره</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تاریخ ثبت</th>
                <th class="my-font-IYM my-f-10 co-sa-1">وضعیت</th>
                <th class="my-font-IYM my-f-10 co-sa-1"> پیام ها</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($helps as $data)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->title}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{$data->mobile}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($data->created_at)}}</td>
                    <td>
                        @if (count($data->chats))

                            {!!($data->status == 'user') ?
                                '<span class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-6" title="یام کاربر"><i class="bi bi-person"></i></span>' :
                                '<span class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4" title="پیام کارشناس"><i class="bi bi-person-badge"></i></span>'
                            !!}

                        @else

                            <span class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-6" title="بدون پیام"><i class="bi bi-database-fill-x"></i></span>

                        @endif
                    </td>
                    <td>
                        <a @click="open_help_admin('{{$data->id}}', '{{myAdmin()->token}}')" class="btn-sa-vl text-decoration-none my-pointer"><i class="bi bi-envelope"></i></a>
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
                    <td></td>
                    <td></td>
                </tr>
            @endforelse
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">پیام های پشتیبانی عمومی</p>
        <hr>

        <div class="overflow-y-scroll" style="max-height: 350px" >

            <div v-for="(data, index) in data_support_admin" :key="index">

                <div  v-if="data.mode == 'user'" class="w-100 p-2 bg-sa-6 bo-sa-5 rounded-2 my-3">

                    <p dir="rtl" class="my-font-IYL my-f-10 co-sa-1 opacity-50">پیام کاربر</p>

                    <div dir="rtl" class="my-font-IYM text-js text-ju my-f-11 co-sa-1">

                        @{{data.body}}

                    </div>

                    <div class="my-font-IYM my-f-11 co-sa-1 opacity-50">
                        @{{dateFa(data.created_at)}}
                    </div>

                </div>

                <div v-else class="w-100 p-2 bg-sa-7 bo-sa-1 rounded-2 my-3">

                    <p dir="rtl" class="my-font-IYL my-f-10 co-sa-1 opacity-50">پیام پشتیبان</p>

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

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ارسال پیام جدید</p>
        <hr>
        <form :action="'\/admin/'+'{{myAdmin()->token}}'+'/new/chat/public/'+id_chat_admin" method="POST">
            @csrf
            <div class="mb-3 mx-1">
                <label for="title_input" class="label-sa">متن پیام</label>
                <textarea type="text"  value="{{old('body')}}" placeholder="چطور میتونم...." name="body" class="textarea-sa my-f-13-i" id="title_input"></textarea>
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="d-flex justify-content-end" dir="rtl">
                <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
            </div>
        </form>

    </div>

</x-page-alert>

@endsection

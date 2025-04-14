@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌{{$planes->count()}}</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">پلن های دیجیتال آپارتمان</p>
</div>

<div>

    <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">نام</th>
                <th class="my-font-IYM my-f-10 co-sa-1">میزان هزینه</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تصویر </th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($planes as $plane)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{$plane->name}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line">{{number_price($plane->price)}}</td>
                    <td class="my-font-IYM my-f-10 co-sa-1 multi-line"><img class="img-fluid" src="/{{$plane->image}}" style="width: 50px" alt=""></td>
                    <td class="my-font-IYL my-f-10 co-sa-1 "><i class="bi bi-pencil-square bg-sa-5 p-1 my-pointer rounded-1 my-f-15" @click="show_det_plane_admin('{{$plane->id}}', '{{myAdmin()->token}}')"></i></td>
                </tr>
            @empty
                <tr>
                    <td></td>
                    <td></td>
                    <td>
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

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2" v-if="data_support_admin">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">مشخصات کاربر</p>
        <hr>

        <form :action="'\/admin/'+'{{myAdmin()->token}}'+'/edit/data/plane/'+id_chat_admin" method="POST">
            <div style="max-height: 350px" >

                @csrf
                <div class="mb-3 ms-1 w-100">
                    <label for="name_profile" class="label-sa">نام اشتراک</label>
                    <input type="text" name="name" :value="data_support_admin.name" class="input-sa my-f-13-i" placeholder="3" id="name_profile">
                </div>

                <div class="mb-3 ms-1 w-100">
                    <label for="mobile_profile" class="label-sa">هزینه اشتراک</label>
                    <input type="text" name="price" :value="data_support_admin.price" class="input-sa my-f-13-i" placeholder="3" id="mobile_profile">
                </div>
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">ویرایش <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

</x-page-alert>

@endsection

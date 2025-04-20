@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$crms->count()}} واقعی)</p>
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">مشتری های بلقوه</p>
</div>

<x-btn-page>

    <span @click="open_new_crm" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
        <i class="bi bi-plus mx-2 co-sa-1 mx-1 my-f-15"></i>
        <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">مشتری جدید</span>
    </span>
</x-btn-page>
<div>

    <table dir="rtl" class="table table-hover mt-2">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1">شماره موبایل</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">نام</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تعداد واحد محتمع</th>
                <th class="my-font-IYM my-f-10 co-sa-1">چالش اصلی</th>
                <th class="my-font-IYM my-f-10 co-sa-1">سن</th>
                <th class="my-font-IYM my-f-10 co-sa-1">آدرس</th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($crms as $data)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->mobile}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->name}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->home_size}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->problem}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->age}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->address}}</td>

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

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ثبت مشتری بلقوه جدید</p>
        <hr>


        <form  action="{{route('admin.new.crm', ['token' => myAdmin()->token])}}" method="POST">
            @csrf
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="title_cost_public" class="label-sa">نام مشتری </label>
                    <input type="text" name="name" value="{{old('name')}}"  class="input-sa my-f-13-i" placeholder=" آقای حمیدی " id="title_cost_public">
                    @error('name')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="mobile_cost_public" class="label-sa">شماره همراه مشتری</label>
                    <input type="text" name="mobile" value="{{old('mobile')}}"  class="input-sa my-f-13-i" placeholder="091500000 " id="mobile_cost_public">
                    @error('mobile')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


            </div>
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="age_cost_public" class="label-sa">سن مشتری </label>
                    <input type="text" name="age" value="{{old('age')}}"  class="input-sa my-f-13-i" placeholder=" 35 " id="age_cost_public">
                    @error('age')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="size_cost_public" class="label-sa">تعداد واحد</label>
                    <input type="text" name="home_size" value="{{old('home_size')}}"  class="input-sa my-f-13-i" placeholder="50 " id="size_cost_public">
                    @error('home_size')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


            </div>
            <div class="mb-0">
                <label for="problem_cost_public" class="label-sa">توضیحات مشکل</label>
                <input v-model="cost_request_desc" type="body" name="problem" class="input-sa my-f-13-i" placeholder="مشکلات در عدم پرداخت ساکنین" id="problem_cost_public">
                @error('problem')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-0">
                <label for="address_cost_public" class="label-sa">ادرس مجتمع</label>
                <input type="body" name="address" class="input-sa my-f-13-i" placeholder="   مشهد" id="address_cost_public">
                @error('address')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>


    </div>

</x-page-alert>

@endsection

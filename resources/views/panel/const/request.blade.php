@extends('panel.page')

@section('index')
<script>
    function separateNum(value, input) {
        /* seprate number input 3 number */
        var nStr = value + '';
        nStr = nStr.replace(/\,/g, "");
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        if (input !== undefined) {

            input.value = x1 + x2;
        } else {
            return x1 + x2;
        }
    }
</script>


<x-base>
    @if (CheckCountCostRequest())

        <x-title-page url="https://digiaparteman.ir/help/%D8%AF%D8%B1%D8%AE%D9%88%D8%A7%D8%B3%D8%AA-%D9%87%D8%A7" title="ایجاد درخواست" desc="ایجاد درخواست جدید برای هزینه" icon="bi-gear"></x-title-page>

        <x-base-page-one>
            <x-slot:page>
            </x-slot:page>
            <form action="{{route('panel.cost.new.request')}}" method="POST" class="row m-0 p-0 bg-sa-3 p-2" dir="rtl">
                @csrf
                <div class="col-12 col-md-4  p-2">
                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="title_request">
                            موضوع درخواست
                        </label>
                        <input value="{{old('title')}}" type="text" name="title" class="input-sa my-f-13-i w-100 mb-0" placeholder=" موضوع درخواست" id="title_request">
                        <span dir="rtl" class="my-f-10 my-font-IYL co-sa-1">موضوع درخواست مثل "تعویض سیستم روشنایی ساختمان"</span>
                        @error('title')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <div class="col-12 col-md-8 p-2">
                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="w_request">
                            علت درخواست
                        </label>
                        <input type="text" name="elt" value="{{old('elt')}}" class="input-sa my-f-13-i w-100 mb-0" placeholder=" علت درخواست" id="w_request">
                        <span dir="rtl" class="my-f-10 my-font-IYL co-sa-1">علت درخواست مثل "کم نور بودن تعدادی از لامپ ها"</span>
                        @error('elt')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="select_user_category">
                            موضوع هزینه
                        </label>
                        <select class="select-sa" name="category_id" value="{{old('category_id')}}" id="select_user_category" aria-label="Default select example">
                            @forelse (categoryAll() as $category)
                                <option value="{{$category->id}}">{{$category->name}}</option>
                            @empty
                                <option>خطا در خواندن اطلعات</option>
                            @endforelse
                        </select>
                        @error('category_id')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="price_request">
                            حدود هزینه اجرا
                        </label>
                        <input onkeyup="separateNum(this.value,this);" type="text" name="price" value="{{old('price')}}" class="input-sa my-f-13-i w-100 mb-0" placeholder=" حدود هزینه اجرا" id="price_request">
                        <span dir="rtl" class="my-f-10 my-font-IYL co-sa-1"> هزینه به <x-to></x-to> وارد کنید</span>
                        @error('price')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="time_request">
                            میانگین زمان اجرا
                        </label>
                        <input value="{{old('time')}}" type="text" name="time" class="input-sa my-f-13-i w-100 mb-0" placeholder=" میانگین زمان اجرا" id="time_request">
                        <span dir="rtl" class="my-f-10 my-font-IYL co-sa-1"> مثل "هفت روز کاری / هفت روز"</span>
                        @error('time')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-check m-0 p-0">
                        <label class="label-sa" for="desc">
                            توضیحات راجب درخواست
                        </label>
                        <textarea type="text" name="desc" class="input-sa textarea-sa my-f-13-i w-100 mb-0" placeholder="توضیحات راجب درخواست" id="desc_request"></textarea>
                        <span dir="rtl" value="{{old('desc')}}" class="my-f-10 my-font-IYL co-sa-1">باید به طور کلی چرای هزینه علت هزینه وتوضیحات کلی راجب هزینه</span>
                        @error('desc')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <div class="form-check m-0 p-0 d-flex justify-content-end align-items-center">
                        <button class="btn-sa-l btn-lg mx-2 px-4 py-1 ">ثبت</button>
                    </div>
                </div>
            </form>
            <hr>
            <a class="my-font-IYM my-f-11 co-sa-5 text-decoration-none text-end d-block my-3" href="{{route('panel.cost.my.request')}}">برای دیدن درخواست ها لطفا این برای را کلیک کنید</a>
        </x-base-page-one>

    @else

        <x-title-page title="ایحاد درخواست" desc="ایحاد درخواست جدید برای هزینه" icon="bi-gear"></x-title-page>
        <x-slot:page>
        </x-slot:page>
        <x-base-page-one>
            <div dir="rtl" class="w-100 h-100 d-flex justify-content-center align-items-center flex-column my-f-13 my-font-IYL co-sa-1">
                <span class="text-center">
                    هر ساکن امکان ایجاد سه درخواست معلق دارد لطفا تا زمان برسی کامل هزینه صبر کنید. برای برسی درخواست ها لطفا به منو زیر وارد شوید
                </span>
                <span class="bg-sa-5 mx-2 p-2 rounded-2 mt-4">هزینه ها > <a class="co-sa-1" href="{{route('panel.cost.my.request')}}">پیگیری درخواست هزینه</a></span>
            </div>
        </x-base-page-one>


    @endif
</x-base>

<x-show-msg></x-show-msg>

@endsection

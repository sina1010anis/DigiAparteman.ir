@extends('panel.page')


@section('index')

<x-base>

    <x-title-page url="https://www.aparat.com/v/ock4n4f?startTime=505" title="درخواست رویداد" desc="ثبت درخواست رویداد جدید" icon="bi-person-workspace"></x-title-page>

    <x-base-page-one>
        <x-slot:page>
        </x-slot:page>

        <form action="{{route('panel.events.new.request')}}" method="POST" >
            @csrf
            <div class="me-1">
                <label for="elt_cost_public" class="label-sa"> علت</label>
                <input type="text" name="title" value="{{old('title')}}" class="input-sa my-f-13-i" placeholder="تغییر جلسه مدیریت" id="elt_cost_public">
                <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">توضیح کوتاه رجب درخواست رویداد مثل "رزرو استخر آقایان"</p>
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <div class="ms-1">
                <div class="form-check m-0 p-0">
                    <label class="label-sa" for="desc_request">
                        توضیحات
                    </label>
                    <textarea type="text" value="{{old('desc')}}" name="desc" class="input-sa textarea-sa my-f-13-i w-100 mb-0" placeholder="تغییر از ساعت..." id="desc_request"></textarea>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">توضیح کامل راجب درخواست رویداد با ذکر دقیق تاریخ و ساعت به صورتی دستی وارد شود</p>

                    @error('desc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-sa-h btn-lg mx-2 my-3">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

        <hr>
    </x-base-page-one>

</x-base>

<x-show-msg></x-show-msg>

@endsection

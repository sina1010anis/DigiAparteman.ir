@extends('index.page')

@section('index')

<div dir="rtl" class="d-flex justify-content-between align-items-center my-4">
    <div class="d-flex justify-content-start align-items-center">
        <span class="d-flex justify-content-center align-items-center bo-sa-1  mx-2 rounded-full bg-sa-4" style="width: 110px;height: 110px;">
            <i class="bi bi-chat-dots-fill co-sa-1" style="font-size: 60px"></i>
        </span>
        <span class="my-f-15 co-sa-1 my-font-IYM mx-2 ">
            مرکز پیام بستر
        </span>
    </div>
    <div>
        <span @click="open_support_page" class="d-flex justify-content-center  my-pointer align-items-center bo-sa-1  mx-2 rounded-full bg-sa-4" style="width: 30px;height: 30px;">
            <i class="bi bi-plus co-sa-1 my-f-20"></i>
        </span>
    </div>
</div>

<div class="p-4 rounded-2 shadow bg-sa-3 my-2 text-center my-font-IYB my-f-15 co-sa-1" style="max-width: 98%;margin-left: 1%">

    {{$support->title}}

</div>

<div class="w-100 bg-sa-3 rounded-3 shadow overflow-y-scroll p-2" style="max-height: 70vh;height: 70vh;max-width: 98%;margin-left: 1%">

    @forelse ($chats as $chat)
        @if ($chat->mode == 'user')
            <div class="w-100 p-2 bg-sa-6 bo-sa-5 rounded-2 my-3">

                <p dir="rtl" class="my-font-IYL my-f-10 co-sa-1 opacity-50">پیام کاربر</p>

                <div dir="rtl" class="my-font-IYM text-js text-ju my-f-11 co-sa-1">

                    {{$chat->body}}

                </div>

                <div class="my-font-IYM my-f-11 co-sa-1 opacity-50">
                    {{dateFa($chat->created_at)}}
                </div>

            </div>

        @else

            <div class="w-100 p-2 bg-sa-7 bo-sa-1 rounded-2 my-3">

                <p dir="rtl" class="my-font-IYL my-f-10 co-sa-1 opacity-50">پیام پشتیبان</p>

                <div dir="rtl" class="my-font-IYM text-js text-ju my-f-11 co-sa-1">

                    {{$chat->body}}

                </div>

                <div class="my-font-IYM my-f-11 co-sa-1 opacity-50">
                    {{dateFa($chat->created_at)}}
                </div>

            </div>

        @endif

    @empty
            <x-none-data></x-none-data>
    @endforelse


</div>



<x-page-alert>
    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ارسال پیام جدید</p>
        <hr>
        <form action="{{route('support.new.chat', ['id' => $support->id])}}" method="POST">
            @csrf
            <div class="mb-3 mx-1">
                <label for="title_input" class="label-sa">متن پیام</label>
                <textarea type="text"  value="{{old('body')}}" placeholder="چطور میتونم...." name="body" class="textarea-sa my-f-13-i" id="title_input"></textarea>
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="d-flex justify-content-end" dir="rtl">
                <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
                <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
            </div>
        </form>

    </div>
</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

@extends('panel.page')

@section('index')

<x-base>
        <x-title-page url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D9%BE%D8%B4%D8%AA%DB%8C%D8%A8%D8%A7%D9%86%DB%8C-%D8%AF%D8%A7%D8%AE%D9%84-%D9%BE%D9%86%D9%84-%D9%88-%D8%A8%D8%AE%D8%B4-%D8%A2%D9%85%D9%88%D8%B2%D8%B4-%D9%87%D8%A7" title="گفتوگو با کارشناس" desc="گفتوگو شما با کارشناس پشتیبان" icon="bi-chat-square-text"></x-title-page>

        @if ($tiket->status == 'فعال')
            <x-btn-page>
                <span @click="open_page_new_comment" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                    <i class="bi bi-envelope-arrow-up mx-2 co-sa-1  my-f-15"></i>
                    <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ارسال پیام</button>
                </span>
            </x-btn-page>
        @endif

        <x-base-page-one>
            <x-slot:page></x-slot:page>
            @forelse (collect($chats)->sortBy([['id', 'desc']])->values()->all() as $chat)

                <div class="d-flex {{($chat->from == 'user') ? 'justify-content-start' : 'justify-content-end'}}  align-items-center">

                    <div style="max-width: 55%;min-width: 30%;border-radius: {{($chat->from == 'user') ? '5px 5px 5px 20px' : '5px 5px 20px 5px'}}" class="my-3 {{($chat->from == 'user') ? 'bg-sa-6 bo-sa-5' : 'bg-sa-4 bo-sa-1'}}  shadow p-2">

                        <div class="d-flex justify-content-end align-items-center">
                            <span class="mx-1 my-font-IYL my-f-10">{{($chat->from == 'user') ? $chat->tiket->user->name : 'کارشناس پشتیبان'}}</span>
                        </div>
                        <hr class="m-1 p-1">
                        @if ($chat->image)
                            <div class="d-flex justify-content-center bg-sa-3 rounded-2 align-items-center">

                                <img src="/storage/{{$chat->image}}" style="max-height: 250px;max-width: 100%" @click="open_image('{{$chat->image}}')" alt="{{$chat->title}}">

                            </div>
                        @endif
                        <p dir="rtl" class=" m-0 p-0 my-font-IYM text-end my-f-11 my-3">{{$chat->body}}</p>
                        <hr>
                        <div class="m-0 p-0 d-flex justify-content-end align-items-center">
                            <span class="d-flex">
                                <span class="mx-1  my-3 my-font-IYL my-f-10" dir="rtl">{{dateFa($chat->created_at)}}</span>
                            </span>
                        </div>
                    </div>
                </div>

            @empty
                <x-none-data></x-none-data>
            @endforelse

        </x-base-page-one>
    </x-base>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ارسال پیام جدید</p>
        <hr>
        <form class="upload-form" action="{{route('panel.help.new.chat', ['id' => $tiket->id])}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن پیام</label>
                <textarea dir="rtl" type="text" name="body" v-model="desc_clean" class=" text-end textarea-sa my-f-13-i" placeholder="لطفا قبل از ورود به ساختمان ..." id="desc_cost_public"></textarea>
                @error('body')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <x-chech-box name="file_upload" title="اپلود تصاویر" vmodel="status_file_upload"></x-chech-box>
            <div class="p-3 rounded-2" v-show="status_file_upload">

                <div>

                    <x-file-input name="image_1" class="mx-2" title="برای ارسال عکس در این بخش کلیلک کنید یا تصویر را راه کنید"></x-file-input>
                    @error('image')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">تصویر</p>
        <hr>
        <div v-if="image_comment != null" class="w-100 h-75 d-flex justify-content-center align-items-center">
            <img :src="'/storage/'+image_comment" style="max-height: 250px;max-width: 100%" alt="logo">
        </div>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>


</x-page-alert>
<x-show-msg></x-show-msg>
@endsection

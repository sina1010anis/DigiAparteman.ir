@extends('panel.page')

@section('index')


<x-base>

    <x-title-page url="https://digiaparteman.ir/help/%DA%AF%D9%81%D8%AA%D9%88%DA%AF%D9%88-%D8%B9%D9%85%D9%88%D9%85%DB%8C" title="گفتوگو عمومی" desc="گفتوگو همه ساکنین" icon="bi-chat"></x-title-page>

    <x-btn-page>
        <span @click="open_page_new_comment" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-envelope-arrow-up mx-2 co-sa-1  my-f-15"></i>
            <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ارسال پیام</button>
        </span>
    </x-btn-page>

    <x-base-page-one>

        <x-slot:page>
        </x-slot:page>

        @forelse ($comments as $comment)

            @if ($comment->user_id == auth()->user()->id)


                <div class="d-flex justify-content-start  align-items-center">

                    <div style="max-width: 55%;min-width: 30%;border-radius: 5px 5px 5px 20px;" class="my-3 bg-sa-6 bo-sa-5 shadow p-2">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mx-1 my-font-IYL my-f-10">{{$comment->user->role->name}}</span>
                            <span class="mx-1 my-font-IYL my-f-10">{{$comment->user->name}}</span>
                        </div>
                        <hr class="m-1 p-1">
                        @if ($comment->comment_id)

                            <a dir="rtl" style="color: #696969;background-color: #ffd9ba" class="d-block bg-sa-5 shadow my-f-11 text-decoration-none p-1 rounded-2 my-1">
                                {{App\Models\Comment::find($comment->comment_id)->text}}
                            </a>

                        @endif
                        @if ($comment->image)
                            <div class="d-flex justify-content-center bg-sa-3 rounded-2 align-items-center">

                                <img loading="lazy" src="/storage/{{$comment->image}}" class="w-75" style="max-height: 300px" @click="open_image('{{$comment->image}}')" alt="{{$comment->image}}">

                            </div>
                        @endif
                        <p dir="rtl" class=" m-0 p-0 my-font-IYM text-end my-f-11 mt-3 text-js">{{$comment->text}}</p>
                        <hr>
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <span class="d-flex">
                                <span class="mx-1 my-font-IYL my-f-10" dir="rtl">{{dateFa($comment->created_at)}}</span>
                                @if ($comment->created_at != $comment->updated_at)

                                    <span class=" mx-1  my-pointer rounded-1  p-1 rounded-full my-f-8" style="color: #696969;background-color: #ffd9ba">
                                        (ویرایش شده)
                                    </span>
                                @endif
                            </span>
                            <span @click="open_page_my_comment('{{$comment->id}}')" class="d-flex justify-content-center  align-items-center my-pointer rounded-1">

                                <i class="bi bi-three-dots p-1 rounded-full my-f-12" style="color: #696969;background-color: #ffd9ba"></i>
                            </span>
                        </div>
                    </div>
                </div>

            @else

                <div class="d-flex justify-content-end  align-items-center">

                    <div style="max-width: 55%;min-width: 30%;border-radius: 5px 5px 20px 5px;" class="my-3 bg-sa-4 bo-sa-1 shadow p-2">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mx-1 my-font-IYL my-f-10">{{$comment->user->role->name}}</span>
                            <span class="mx-1 my-font-IYL my-f-10">{{$comment->user->name}}</span>
                        </div>
                        <hr class="m-1 p-1">
                        @if ($comment->comment_id)

                            <a dir="rtl" style="color: #696969;background-color: #d2eeff" class="d-block bg-sa-1 shadow my-f-11 text-decoration-none p-1 rounded-2 my-1">
                                {{App\Models\Comment::find($comment->comment_id)->text}}
                            </a>

                        @endif
                        @if ($comment->image)
                            <div class="d-flex justify-content-center bg-sa-3 rounded-2 align-items-center">

                                <img loading="lazy" src="/storage/{{$comment->image}}" class="w-75" style="max-height: 300px" @click="open_image('{{$comment->image}}')" alt="{{$comment->image}}">

                            </div>
                        @endif
                        <p dir="rtl" class=" m-0 p-0 my-font-IYM text-end my-f-11 mt-3 text-js">{{$comment->text}}</p>
                        <hr>
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <span class="d-flex">
                                <span class="mx-1 my-font-IYL my-f-10" dir="rtl">{{dateFa($comment->created_at)}}</span>
                                @if ($comment->created_at != $comment->updated_at)

                                    <span class=" mx-1  my-pointer rounded-1  p-1 rounded-full my-f-8" style="color: #696969;background-color: #d2eeff">
                                        (ویرایش شده)
                                    </span>
                                @endif
                            </span>                                <span class="d-flex">

                                @if (auth()->user()->role->id == permmistions()->getAdminOrginal())
                                    <span @click="open_page_delete_admin('{{$comment->id}}')" class="d-flex mx-1 justify-content-center  align-items-center my-pointer rounded-1">

                                        <i class="bi bi-trash3 p-1 rounded-full my-f-13" style="color: #696969;background-color: #d2eeff"></i>
                                    </span>
                                @endif
                                <span @click="open_page_reply_this('{{$comment->id}}')" class="d-flex mx-1 justify-content-center  align-items-center my-pointer rounded-1">

                                    <i class="bi bi-reply p-1 rounded-full my-f-13" style="color: #696969;background-color: #d2eeff"></i>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>

            @endif

        @empty
            <x-none-data></x-none-data>
        @endforelse

    </x-base-page-one>

</x-base>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1" style="z-index: 50">ارسال پیام جدید

            <x-play url="https://digiaparteman.ir/help/%DA%AF%D9%81%D8%AA%D9%88%DA%AF%D9%88-%D8%B9%D9%85%D9%88%D9%85%DB%8C"></x-play>

        </p>
        <hr>
        <form class="upload-form" action="{{route('panel.chat.new.comment')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن پیام</label>
                <textarea dir="rtl" type="text" name="text" v-model="desc_clean" class=" text-end textarea-sa my-f-13-i" placeholder="لطفا قبل از ورود به ساختمان ..." id="desc_cost_public"></textarea>
                @error('text')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <x-chech-box name="file_upload" title="اپلود تصاویر" vmodel="status_file_upload"></x-chech-box>
            <div class="p-3 rounded-2" v-show="status_file_upload">

                <div>

                    <x-file-input name="image_1" class="mx-2" title="برای ارسال عکس در این بخش کلیلک کنید یا تصویر را راه کنید"></x-file-input>
                    @error('image_1')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">عملیات های پیام شما

            <x-play url="https://digiaparteman.ir/help/%DA%AF%D9%81%D8%AA%D9%88%DA%AF%D9%88-%D8%B9%D9%85%D9%88%D9%85%DB%8C"></x-play>

        </p>
        <hr>
        <div>
            <div class="btn-edit-comment d-flex justify-content-between align-items-center bg-sa-6 p-1 rounded-1 my-pointer my-2 shadow" @click="open_page_edit">

                <i class="bi bi-pen p-1 rounded-full co-sa-1 my-f-13" style="color: #696969;background-color: #ffd9ba"></i>
                <span class="my-font-IYL my-f-12 co-sa-1">ویرایش</span>

            </div>
            <div class="btn-edit-comment d-flex justify-content-between align-items-center bg-sa-6 p-1 rounded-1 my-pointer my-2 shadow" @click="open_page_delete">

                <i class="bi bi-trash3 p-1 rounded-full co-sa-1 my-f-13" style="color: #696969;background-color: #ffd9ba"></i>
                <span class="my-font-IYL my-f-12 co-sa-1 ">حذف</span>

            </div>
            <div class="btn-edit-comment d-flex justify-content-between align-items-center bg-sa-6 p-1 rounded-1 my-pointer my-2 shadow" @click="open_page_reply">

                <i class="bi bi-reply p-1 rounded-full co-sa-1 my-f-13" style="color: #696969;background-color: #ffd9ba"></i>
                <span class="my-font-IYL my-f-12 co-sa-1">پاسخ</span>

            </div>
        </div>

        <button type="button" class="btn-sa-vvl btn-lg" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">پاسخ به پیام</p>
        <hr>
        <form  class="upload-form" :action="'/panel/chat/new/reply/'+id_comment" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن پیام</label>
                <textarea dir="rtl" type="text" name="text" class=" text-end textarea-sa my-f-13-i" placeholder="لطفا قبل از ورود به ساختمان ..." id="desc_cost_public"></textarea>
                @error('text')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <x-chech-box name="file_upload" title="اپلود تصاویر" vmodel="status_file_upload"></x-chech-box>
            <div class="p-3 rounded-2" v-show="status_file_upload">

                <div>

                    <x-file-input name="image_2" class="mx-2" title="برای ارسال عکس در این بخش کلیلک کنید یا تصویر را راه کنید" ></x-file-input>
                    @error('image')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>

                    @enderror
                </div>
            </div>
            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">حذف پیام</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i>ایا از حذف این این پیام اطمینان دارید؟</p>
                <button type="button" class="btn-sa-vl btn-lg mx-2" @click="delete_comment_end">تایید <i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش پیام شما</p>
        <hr>
        <form :action="'/panel/chat/edit/'+id_comment" method="POST">
            @csrf
            <div class="me-1">
                <label for="desc_cost_public" class="label-sa">متن پیام</label>
                <textarea dir="rtl" type="text" name="text" v-model="text_comment" class=" text-end textarea-sa my-f-13-i" placeholder="لطفا قبل از ورود به ساختمان ..." id="desc_cost_public"></textarea>
                @error('text')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">تصویر</p>
        <hr>
        <div v-if="image_comment != null" class="w-100 h-75 d-flex justify-content-center align-items-center">
            <img :src="'/storage/'+image_comment" class="w-75" alt="Image Comment " style="max-height: 300px">
        </div>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>


    </div>


</x-page-alert>

<x-show-msg></x-show-msg>
@endsection


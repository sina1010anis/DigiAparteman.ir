@extends('panel.page')

@section('index')

<x-base>
    <x-base-bare>

        <a href="{{route('panel.chat.admin')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            پیام های مدیریت
        </a>

    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%DA%AF%D9%81%D8%AA%D9%88%DA%AF%D9%88-%D8%B9%D9%85%D9%88%D9%85%DB%8C" title="پیام های مدیریت" desc="پیام های از سمت مدیریت برای ساختمان شما" icon="bi-person-lines-fill"></x-title-page>

    <x-base-search>
        <x-form-search name="search_global" placeholder="موضوع پیام مدیریت..." route="{{route('panel.chat.admin')}}"></x-form-search>
    </x-base-search>

    <x-btn-page>
        @if (is_admin_org())
            <span @click="open_page_comment_admin" class="w-100 my-1 bo-sa-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-envelope-arrow-up mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >پیام جدید</button>
            </span>
            <span @click="open_page_comment_template" class="w-100 my-1 bo-sa-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-ui-checks-grid mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >پیام آماده</button>
            </span>
            <span @click="open_page_report" class="w-100 my-1 w-100 p-1 bo-sa-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
                <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
            </span>
        @endif
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
    </x-btn-page>

    @if (is_admin_org())
        <x-base-page>
            <x-slot:page>
                {{$comments->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>
            @forelse ($comments as $comment)
                <div dir="rtl" class="d-flex align-items-center bo-sa-1 p-2 rounded-2 my-3">
                    <span class="align-self-start">
                        <div style="height: 60px!important;width: 60px!important" class="bg-sa-4 p-1  d-flex justify-content-center align-items-center rounded-3">
                            <i class="bi bi-person-square co-sa-1" style="font-size: 30px"></i>
                        </div>
                    </span>
                    <span class="flex-grow-1  mx-2 p-1">
                        <p class="my-font-IYM my-f-12 co-sa-1">موضوع :‌
                            {{$comment->title}}
                        </p>
                        <p class="my-font-IYL my-f-12 co-sa-1" style="line-height: 23px">توضیحات :‌
                            {{$comment->desc}}
                        </p>
                        @if (is_admin_org())
                            @if ($comment->users)
                                <div class="d-flex flex-wrap align-items-center">
                                    @foreach (json_decode($comment->users) as $user)
                                        <span class="p-1 rounded-1 m-1 bg-sa-6 my-font-IYM my-f-11 co-sa-1 ">{{findUser(intval($user))?->name}}</span>
                                    @endforeach
                                </div>

                            @else

                                <span class="p-1 rounded-1 mx-1 bg-sa-6 my-font-IYM  my-f-11 co-sa-1">نمایش برای همه</span>

                            @endif
                            <span class="my-font-IYL my-f-12 co-sa-1 d-flex mt-3">
                                <button @click="open_delete_page_admin('{{$comment->id}}')" class="btn-sa-h mx-1"> <i class="bi bi-trash3"></i> حذف</button>
                                <button @click="open_edit_page_comment_admin('{{$comment->id}}', `{{$comment->title}}`,`{{$comment->desc}}`)" class="btn-sa-vl mx-1"> <i class="bi bi-pen"></i> ویرایش </button>
                                <span v-if="status_print">
                                    <print-vue title=" پیام مدیریت :‌ {{$comment->title}}، ساختمان {{myWorld()->name}}">
                                        <template #body>
                                            <div class="d-flex justify-content-center">
                                                @if(isset($comment->image))
                                                    <img src="/storage/{{$comment->img}}" style="width: 100%;max-width: 550px;" alt="{{$comment->id}}">
                                                @endif
                                            </div>
                                            <p dir="rtl" class="my-font-IYM my-f-13">اطلاعیه : {{$comment->title}} </p>
                                            <div dir="rtl" >
                                                <div dir="rtl"  class="text-js  text-ju my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                                    {{$comment->desc}}
                                                </div>

                                            </div>
                                        </template>
                                        <template #date>
                                            {{dateFaNormal(Carbon\Carbon::now())}}
                                        </template>
                                        <template #time>
                                            {{timeFa(time())}}
                                        </template>
                                    </print-vue>
                                </span>
                            </span>
                        @endif
                    </span>
                </div>

            @empty
                <x-none-data></x-none-data>
            @endforelse


        </x-base-page>
    @else
        <x-base-page>
            <x-slot:page>
                {{$comments->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>
            @forelse ($comments as $comment)

                @if($comment->users == null || in_array(auth()->user()->id, json_decode($comment->users)))

                    <div dir="rtl" class="d-flex align-items-center bo-sa-1 p-2 rounded-2 my-3">
                        <span class="align-self-start">
                            <div style="height: 60px!important;width: 60px!important" class="bg-sa-4 p-1  d-flex justify-content-center align-items-center rounded-3">
                                <i class="bi bi-person-square co-sa-1" style="font-size: 30px"></i>
                            </div>
                        </span>
                        <span class="flex-grow-1  mx-2 p-1">
                            <p class="my-font-IYM my-f-12 co-sa-1">موضوع :‌
                                {{$comment->title}}
                            </p>
                            <p class="my-font-IYL my-f-12 co-sa-1" style="line-height: 23px">توضیحات :‌
                                {{$comment->desc}}
                            </p>
                            @if ($comment->users)
                                <div class="d-flex flex-wrap align-items-center my-font-IYM my-f-10 co-sa-1">برای :
                                    @foreach (json_decode($comment->users) as $user)
                                        <span class="p-1 rounded-1 m-1 bg-sa-6 my-font-IYM my-f-10 co-sa-1 "> {{findUser(intval($user))?->name}}</span>
                                    @endforeach
                                </div>

                            @else

                                <span class="p-1 rounded-1 mx-1 bg-sa-6 my-font-IYM  my-f-10 co-sa-1">نمایش برای همه</span>

                            @endif
                            <span v-if="status_print">
                                <print-vue title=" پیام مدیریت :‌ {{$comment->title}}، ساختمان {{myWorld()->name}}">
                                    <template #body>
                                        <div class="d-flex justify-content-center">
                                            @if(isset($comment->image))
                                                <img src="/storage/{{$comment->img}}" style="width: 100%;max-width: 550px;" alt="{{$comment->id}}">
                                            @endif
                                        </div>
                                        <p dir="rtl" class="my-font-IYM my-f-13">اطلاعیه : {{$comment->title}} </p>
                                        <div dir="rtl" >
                                            <div dir="rtl"  class="text-js  text-ju my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                                {{$comment->desc}}
                                            </div>

                                        </div>
                                    </template>
                                    <template #date>
                                        {{dateFaNormal(Carbon\Carbon::now())}}
                                    </template>
                                    <template #time>
                                        {{timeFa(time())}}
                                    </template>
                                </print-vue>
                            </span>
                        </span>
                    </div>
                @endif

            @empty
                <x-none-data></x-none-data>
            @endforelse


        </x-base-page>
    @endif

</x-base>

@if (is_admin_org())

    <x-page-alert>

        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ارسال پیام جدید

                <x-play url="https://digiaparteman.ir/help/%DA%AF%D9%81%D8%AA%D9%88%DA%AF%D9%88-%D8%B9%D9%85%D9%88%D9%85%DB%8C"></x-play>
            </p>
            <hr>

            <form action="{{route('panel.admin.new.comment')}}" method="POST" >
                <div >
                    <label class="label-sa" for="comment_template">
                          پیام های آماده
                    </label>
                    <select class="select-sa" @click="set_template(this)" v-model="comment_template_id" id="comment_template" aria-label="Default select example">
                        <option value="0">بدون قالب</option>
                        @forelse (getTempComment() as $temps)
                            <option value="{{$temps->desc}}">{{$temps->title}}</option>
                        @empty
                        @endforelse
                    </select>

                </div>
                @csrf
                <div class="mb-3">
                    <label for="title" class="label-sa">موضوع پیام</label>
                    <input type="text" name="title" v-model="title_comment_template_org" class="input-sa my-f-13-i" placeholder="تبریک سال نو..." id="title">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="desc_cost_public" class="label-sa">متن پیام</label>
                    <textarea dir="rtl" type="text" v-model="desc_comment_template_org" name="desc" v-model="desc_clean" class=" text-end textarea-sa my-f-13-i" placeholder="تبریک سال نو..." id="desc_cost_public"></textarea>
                    @error('desc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <x-chech-box name="file_users" title="انتخاب کاربر" vmodel="status_file_upload"></x-chech-box>
                <div v-if="status_file_upload">
                    <div >
                        <label class="label-sa" for="user_id">
                              ساکنین
                        </label>
                        <select class="select-sa" @click="send_id" v-model="user_vote_id" name="user_id" id="user_id" aria-label="Default select example">
                            @forelse (myUserWorld() as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                            @empty
                                <option>خطا در خواندن اطلاعات</option>
                            @endforelse
                        </select>
                        @error('user_id')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL " style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div v-if="user_voter_names.length == 0" dir="rtl">

                        <p class="my-font-IYM my-f-11 text-center co-sa-1 my-2">بدون ساکن</p>
                    </div>
                    <div dir="rtl" class="d-flex flex-wrap" v-else>
                        <span  v-for="(name, index) in user_voter_names" class="m-2">
                            <span  class="my-font-IYM my-f-11 co-sa-1 bg-sa-5 rounded-2 p-1 my-pointer user-vote" @click="delete_usr_vote(index)"> <i class="bi bi-trash3"></i> @{{name}}  </span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-end align-items-center">

                        <button v-if="user_voter_ids.length != 0" type="button" @click="delete_all_user" class="btn-sa-h">
                            حذف همه <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا با دقت ساکنین را اضافه کنید پس از اضافه شدن امکان ایجاد یا ویرایش ممکن نیست و فقط امکان حذف وجود دارد</p>


                </div>
                <p v-else dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">در صورت ارسال برای همه کاربران نیازی به فعال کردن بخش بالا نیست.</p>
                <input type="hidden" name="users" :value="user_voter_ids">


                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>

        </div>

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">                حذف پیام  </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> ایا از حذف کردن این پیام اطمینان دارید</p>
                <form :action="'/panel/admin/admin/comment/delete/'+id_comment" method="GET">
                    @csrf
                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>
            </div>

        </div>

        <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ویرایش پیام </p>
            <hr>
            <form :action="'/panel/admin/admin/edit/comment/'+id_comment" method="POST" >
                @csrf
                <div class="mb-3">
                    <label for="title" class="label-sa">موضوع پیام</label>
                    <input type="text" name="title" class="input-sa my-f-13-i" v-model="title_comment" placeholder="تبریک سال نو..." id="title">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="desc_cost_public" class="label-sa">متن پیام</label>
                    <textarea dir="rtl" type="text" name="desc" v-model="desc_comment" class=" text-end textarea-sa my-f-13-i" placeholder="تبریک سال نو..." id="desc_cost_public"></textarea>
                    @error('desc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>

        </div>

        <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-4">


            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ساخت پیام آماده جدید
                            <x-play url="https://www.aparat.com/v/ome1qz6?startTime=542"></x-play>


            </p>
            <hr>
            <form action="{{route('panel.admin.new.comment.tempalate')}}" method="POST" >
                @csrf
                <div class="mb-3">
                    <label for="title" class="label-sa">موضوع پیام</label>
                    <input type="text" name="title" class="input-sa my-f-13-i" v-model="title_comment" placeholder="تبریک سال نو..." id="title">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="desc_cost_public" class="label-sa">متن پیام</label>
                    <textarea dir="rtl" type="text" name="desc" v-model="desc_comment" class=" text-end textarea-sa my-f-13-i" placeholder="تبریک سال نو..." id="desc_cost_public"></textarea>
                    @error('desc')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>
        </div>

        <div class="chart">


            <x-page-report>

                @if (is_admin_org())
                    <x-slot:valAI>
                        <input type="hidden" value="msg_admin" id="model_ai_input">
                        <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                    </x-slot:valAI>
                @endif

                <x-slot:btn_chart>
                </x-slot:btn_chart>

                <x-slot:click>
                    @click='report_data_all("App\\Models\\CommentAdmin")'
                </x-slot:click>

                <x-slot:body>
                    <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 table-def">
                        <thead style="background-color: rgb(165, 165, 165)">
                            <tr >
                                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                <th class="my-font-IYL my-f-12 co-sa-1">توضیحات</th>
                                <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ایجاد</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                            </tr>

                        </tbody>

                    </table>
                </x-slot:body>

                <x-slot:btn_pdf>
                    <print-vue title="گزارش هزینه ها بر اساس افراد">
                        <template #body>
                            <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                <thead>
                                    <tr>
                                        <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1">توضیحات</th>
                                        <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ایجاد</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- نمونه داده‌ها -->
                                    <tr v-for="(data, index) in data_reports" :key="index">
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                                    </tr>
                                </tbody>
                            </table>
                        </template>
                        <template #date>
                            {{dateFaNormal(Carbon\Carbon::now())}}
                        </template>
                        <template #time>
                            {{timeFa(time())}}
                        </template>
                    </print-vue>
                </x-slot:btn_pdf>

                <x-slot:route_excel>
                    {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterCommentAdmin'])}}
                </x-slot:route_excel>

            </x-page-report>

        </div>

    </x-page-alert>
@endif

<x-show-msg></x-show-msg>

@endsection

@extends('panel.page')

@section('index')


<x-base>

    <x-base-bare>


        <a href="{{route('panel.vote.admin.create')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            بستر درخواست ها
        </a>

        <a href="{{route('panel.vote.admin.create_bst')}}" class="my-f-15 co-sa-1  text-decoration-none my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            بستر رای گیری
        </a>

    </x-base-bare>

    <x-title-page title="بستر درخواست ها" desc="تمامی بستر های درخواست های ثبت شده" icon="bi-box"></x-title-page>


    <x-base-search>
        <x-form-search name="search_global_2" placeholder=" موضوع درخواست رای گیری..." route="{{route('panel.vote.admin.create')}}"></x-form-search>
    </x-base-search>

    <x-base-page>
        <x-slot:page>
            {{$cost_request->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($cost_request as $request)

            <div class="p-2 bo-sa-1 my-hover rounded-2 my-3">
                <div @click="open_vote('{{$request->id}}')" class="text-center d-flex justify-content-between align-content-center my-pointer" dir="rtl" >
                    <i class="bi bi-caret-left-fill my-f-13 co-sa-1"></i>
                    <span class="my-font-IYM bg-sa-4 mx-1 p-1  my-f-10 rounded-1 co-sa-1">{{$request->code}}</span>
                    @if (Carbon\Carbon::now() >= $request->date_start and Carbon\Carbon::now() <= $request->date_end)
                        <span class="my-font-IYM bg-sa-6 co-sa-1 mx-1  p-1  my-f-10 rounded-1 co-sa-1">فعال</span>
                    @else
                        <span class="my-font-IYM bg-sa-1 mx-1  co-sa-3 p-1  my-f-10 rounded-1 co-sa-1">غیر فعال</span>
                    @endif
                    <i class="bi bi-arrow-down-up my-f-12 p-1 bg-sa-4 co-sa-1 rounded-1 mr-auto"></i>
                </div>
                <div id="menu_vote_{{$request->id}}" class=" detaile-vote">
                    <div>
                        <p class="my-font-IYM my-f-12 co-sa-1 mb-1 pb-0 mt-2 text-end">موضوع</p>
                        <p class="my-font-IYL my-f-11 co-sa-1 text-end mt-0 pt-0">
                            {{$request->title}}
                        </p>
                    </div>
                    <div>
                        <p class="my-font-IYM my-f-12 co-sa-1 mb-1 pb-0 mt-2 text-end">علت</p>
                        <p class="my-font-IYL my-f-11 co-sa-1 text-end mt-0 pt-0">
                            {{$request->elt}}
                        </p>
                    </div>
                    <div>
                        <p class="my-font-IYM my-f-12 co-sa-1 mb-1 pb-0 mt-2 text-end">توضیحات</p>
                        <p class="my-font-IYL my-f-11 co-sa-1 text-end mt-0 pt-0 text-js">
                            {{$request->desc}}
                        </p>
                    </div>
                    <div class="p-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex flex-column align-items-center">
                            <span class="my-font-IYM my-f-14 my-2 co-sa-1"> تاریخ پایان</span>
                            <span class="my-font-IYL my-f-11 co-sa-1 bo-sa-1 bg-sa-7 p-1 rounded-2">
                                @if ($request->date_end == Null)
                                    در انتظار ساختن

                                @else
                                    {{dateFa($request->date_end)}}
                                @endif
                            </span>

                        </div>
                        <div class="d-flex flex-column align-items-center">
                            <span class="my-font-IYM my-f-14 my-2 co-sa-1"> تاریخ بستر</span>
                            <span class="my-font-IYL my-f-11 co-sa-1 bo-sa-1 bg-sa-7 p-1 rounded-2">

                                @if ($request->date_start == Null)
                                در انتظار ساختن

                                @else
                                    {{dateFa($request->date_start)}}
                                @endif

                            </span>

                        </div>
                        <div class="d-flex flex-column align-items-center">
                            <span class="my-font-IYM my-f-14 my-2 co-sa-1"> تاریخ ثبت</span>
                            <span class="my-font-IYL my-f-11 co-sa-1 bo-sa-1 bg-sa-7 p-1 rounded-2">{{dateFa($request->created_at)}}</span>
                        </div>
                    </div>
                    <div class="p-1 bg-sa-6 shadow bo-sa-5-2 my-3 rounded-2 d-flex justify-content-evenly align-items-center">

                        @if ($request->date_start != Null)
                            <div class="d-flex flex-column align-items-center">
                                <span class="my-font-IYM my-f-14 my-2 co-sa-1">موافقین</span>
                                <span class="my-font-IYL my-f-11 co-sa-3 bg-sa-1 p-1 rounded-2">{{$request->yes_vote}}</span>

                            </div>
                            <div class="d-flex flex-column align-items-center">
                                <span class="my-font-IYM my-f-14 my-2 co-sa-1">مخالفین</span>
                                <span class="my-font-IYL my-f-11 co-sa-3 bg-sa-1 p-1 rounded-2">{{$request->no_vote}}</span>
                            </div>


                        @else
                            <div class="d-flex flex-column align-items-center">
                                <span class="my-font-IYL my-f-11 co-sa-3 bg-sa-1 p-1 rounded-2">در انتظار ساختن</span>
                            </div>

                        @endif




                    </div>
                    <div class="p-1 mt-2 d-flex justify-content-between align-items-center">
                        <a href="{{route('panel.vote.admin.delete.bst', ['cost' => $request->id])}}" class="btn-sa-vl text-decoration-none my-f-12">حذف بستر <i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> </a>
                        @if ($request->date_start == Null)

                            <button @click="set_id_request('{{$request->id}}')" class="btn-sa-h text-decoration-none my-f-12"> ایجاد بستر <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>

                        @else
                            <div class="d-flex flex-wrap">

                                @if ($request->title == 'رویداد ثبت شده توسط ساکن عادی')

                                    <button @click="open_new_event_delete('{{$request->id}}')" class="btn-sa-h text-decoration-none my-f-12">ساخت رویداد<i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                                @endif

                            <a href="{{route('panel.vote.admin.send.cost', ['cost' => $request->id])}}"  class="btn-sa-l mx-1 text-decoration-none my-f-12">ارسال به حسابدار <i class="bi bi-send my-f-13-i" style="position: relative;top:2px"></i> </a>

                            </div>
                        @endif
                    </div>
                    <div dir="rtl" class="p-1 mt-2 d-flex justify-content-between align-items-center">
                    </div>
                </div>
            </div>

        @empty
            <x-none-data></x-none-data>
        @endforelse
    </x-base-page>

</x-base>



<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ایجاد بستر رای گیری</p>
        <hr>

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
        <script type="text/javascript">
            $(document).ready(function() {
                $('#date_cost_public').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
                $('#date_cost_public_2').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
            });
        </script>

        <form action="{{route('panel.vote.admin.new.voter')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-check m-0 p-0">
                <label class="label-sa" for="desc">
                    توضیحات
                </label>
                <textarea type="text" name="desc" class="input-sa textarea-sa my-f-13-i w-100 mb-0" placeholder="توضیحات راجب رای گیری" id="desc_request"></textarea>
                @error('desc')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-3 mx-1">
                <label for="elt" class="label-sa">علت</label>
                <input type="text" name="elt" class="input-sa my-f-13-i" id="elt">
                @error('elt')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-content-center">
                <div class="mb-3 me-1">
                    <label for="date_cost_public_2" class="label-sa"> تاریخ اتمام </label>
                    <input type="text" name="date_end" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public_2">
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا تاریخ را با دقت وارد کنید بعد از ثبت قابل تغییر نمی باشد</p>
                    @error('date_end')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 me-1">
                    <label for="date_cost_public" class="label-sa"> تاریخ ساخت </label>
                    <input type="text" name="date_start" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public">
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا تاریخ را با دقت وارد کنید بعد از ثبت قابل تغییر نمی باشد</p>
                    @error('date_start')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>



            </div>
            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">برای ثبت تاریخ هر روزی که وارد شود به این معنی است که تا شروع همان روز فرصت است به عنوان مثال برای این که تا 03-05-1403 اخر مهلت دارد باشد تاریخ را 04-05-1403 قرار دهید</p>

            <div >
                <label class="label-sa" for="user_id">
                      کاندید
                </label>
                <select class="select-sa" @click="send_id" v-model="user_vote_id" name="user_id" id="user_id" aria-label="Default select example">
                    @forelse (myUserWorld() as $user)
                        <option value="{{$user->id}}">{{$user->name}}</option>
                    @empty
                        <option>خطا در خواندن اطلعات</option>
                    @endforelse
                </select>
                @error('user_id')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL " style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div v-if="user_voter_names.length == 0" dir="rtl">

                <p class="my-font-IYM my-f-11 text-center co-sa-1 my-2">بدون کاندید</p>
            </div>
            <div v-else>

                <div dir="rtl" class="d-flex flex-wrap" >
                    <span  v-for="(name, index) in user_voter_names" class="m-2">
                        <span  class="my-font-IYM my-f-11 co-sa-1 bg-sa-5 rounded-2 p-1 my-pointer user-vote" @click="delete_usr_vote(index)">@{{name}}</span>
                    </span>
                    <br>

                </div>
                <div class="d-flex justify-content-end my-2">

                    <button @click="delete_all_user" type="button" class="btn-sa-h"> حذف همه کاندید ها <i class="bi bi-trash3"></i> </button>
                </div>
            </div>
            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا با دقت کاندید ها را اضافه کنید پس از اضافه شدن امکان ایحاد یا ویرایش ممکن نیست و فقط امکان حذف وجود دارد</p>

            <input type="hidden" name="users" :value="user_voter_ids">


            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ایجاد بستر </p>
        <hr>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#date_cost_public_3').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });

            });
        </script>

        <form action="{{route('panel.vote.admin.new.voter.request')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="request_id" :value="request_id">

            <div class="d-flex justify-content-between align-content-center">
                <div class="mb-3 me-1">
                    <label for="date_cost_public_2" class="label-sa"> تاریخ اتمام </label>
                    <input type="text" name="date_end" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public_3">
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا تاریخ را با دقت وارد کنید بعد از ثبت قابل تغییر نمی باشد</p>
                    @error('date_end')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 me-1">
                    <label for="date_cost_public" class="label-sa"> تاریخ شروع </label>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">تاریخ شروع همان تاریخ ساخت بستر است </p>
                </div>

            </div>
            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">برای ثبت تاریخ هر روزی که وارد شود به این معنی است که تا شروع همان روز فرصت است به عنوان مثال برای این که تا 03-05-1403 اخر مهلت دارد باشد تاریخ را 04-05-1403 قرار دهید</p>


            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ایجاد رویداد عمومی جدید برای ساختمان</p>
        <p class="my-font-IYL my-f-12 mt-2 pt-0 text-center co-sa-1">مشخصات رویداد</p>
        <hr>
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
        <script type="text/javascript">
            $(document).ready(function() {

                $('#date_cost_public_event_s').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
                $('#date_cost_public_event_e').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });

                $('#time_cost_public_1').persianDatepicker({
                    onlyTimePicker: true,
                    format: '',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
                $('#time_cost_public_2').persianDatepicker({
                    onlyTimePicker: true,
                    format: '',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
            });

        </script>

        <form :action="'/panel/vote/admin/new/event/'+id_comment" method="POST">
            @csrf
            <div class="me-1">
                <label for="title_cost_public" class="label-sa">موضوع رویداد</label>
                <input type="text" name="title" value="{{old('title')}}" v-model="cost_request_title" class="input-sa my-f-13-i" placeholder="جلسه انتخاب مدیریت جدید" id="title_cost_public">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>


            <div class="d-flex justify-content-between align-content-center">
                <div class="mb-3 me-1">
                    <label for="date_cost_public_event_s" class="label-sa"> تاریخ پایان </label>
                    <input type="text" name="date_e" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public_event_s">
                    @error('date_e')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 me-1">
                    <label for="date_cost_public_event_e" class="label-sa"> تاریخ شروع </label>
                    <input type="text" name="date_s" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public_event_e">
                    @error('date_s')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>



            </div>
            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">در صورتی که فقط یک روز برای رویداد است تاریخ شروع باید با تاریخ پایان یکسان باشد</p>

            <div class="d-flex justify-content-between align-content-center">
                <div class="mb-3 me-1">
                    <label for="time_cost_public_2" class="label-sa"> ساعت پایان </label>
                    <input type="text" name="time_e" class="input-sa my-f-13-i" placeholder="1403-07-08" id="time_cost_public_2">
                    @error('time_e')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 me-1">
                    <label for="time_cost_public_1" class="label-sa"> ساعت شروع </label>
                    <input type="text" name="time_s" class="input-sa my-f-13-i" placeholder="1403-07-08" id="time_cost_public_1">
                    @error('time_s')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>



            </div>
            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا در ثبت تاریخ و ساعت دقت لازم را به عمل اورید در صورت وارد کردن اشتباه باید رویداد حذف و مجدد ایجاد شود</p>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">حذف بستر رای گیری</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12 my-2" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> بعد از ساخت رویداد درخواست مورد نظر حذف خواهد شد ایا از این عمل اطمینان دارید؟</p>
                <button type="submit" @click="open_new_event" class="btn-sa-vl btn-lg mx-2" >  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

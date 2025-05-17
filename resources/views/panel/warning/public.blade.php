@extends('panel.page')

@section('index')
{{-- <button class="btn-sa-h" @click="get_data">test</button> --}}
<x-base>

    <x-base-bare>

        <a href="{{route('panel.warning.public')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            اخطار های ساکنین
        </a>

    </x-base-bare>

            <x-btn-page>
                <span @click="new_warning_user" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                    <i class="bi bi-exclamation-triangle mx-2 co-sa-1  my-f-15"></i>
                    <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد اخطار</button>
                </span>

                <span @click="view_warnings" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                    <i class="bi bi-clock-history mx-2 co-sa-1  my-f-15"></i>
                    <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >تاریخچه اخطار</button>
                </span>

            </x-btn-page>

            <x-title-page  url="https://digiaparteman.ir/help/%D8%A7%D8%AE%D8%B7%D8%A7%D8%B1-%D9%87%D8%A7%DB%8C-%D8%B3%D8%A7%DA%A9%D9%86%DB%8C%D9%86" title="اخطار های عمومی ساکنین" desc="نمایش اخطار تمام اخطار های عمومی ساختمان" icon="bi-exclamation-diamond"></x-title-page>

            <x-base-search>
                <x-form-search name="search_global" placeholder="جستوجو بر اساس موضوع اخطار..." route="{{route('panel.warning.public')}}"></x-form-search>
            </x-base-search>
            <x-base-page>

                <x-slot:page>
                    {{$warnings->links('pagination::simple-bootstrap-5')}}
                </x-slot:page>
                @foreach ($warnings as $w)

                    <div class="p-2 bo-sa-1 rounded-2 my-3">

                        <div @click="open_list_warning('{{$w->id}}')" class="d-flex align-items-center my-pointer justify-content-between">
                            <div class="d-flex flex-column w-100" dir="rtl">
                                <div class="d-flex my-2 w-100 justify-content-between align-items-center" dir="rtl">
                                    <div class="d-flex justify-content-end align-items-center">

                                        <i class="bi bi-caret-left-fill my-f-12 co-sa-1 mx-1"></i>
                                        <span class="my-font-IYM my-f-12 co-sa-1 n-s bg-sa-4 rounded-1 p-1">{{$w->code}}</span>
                                    </div>
                                    <div>
                                        <i class="bi bi-arrow-down-up rounded-1 p-1 co-sa-1 bg-sa-4 my-f-10"></i>
                                    </div>
                                </div>
                                <div class="my-2 d-flex flex-wrap">
                                    @if (CheckWorldInWarningcheckUser($w->id))
                                        <span class="p-1 n-s rounded-1 bg-sa-6 co-sa-1 my-font-IYL my-f-11 mx-1">ثبت شما</span>
                                    @endif
                                    <span class="p-1 rounded-1 bg-sa-6 co-sa-1 my-font-IYL my-f-11 n-s mx-1">{{$w->active}}</span>
                                    @if (CheckUserInWarningcheck($w->id))
                                        <span class="p-1 n-s rounded-1 bg-sa-7 co-sa-1 my-font-IYL my-f-11 mx-1">
                                            اخطار برای شما

                                        </span>
                                    @endif
                                </div>


                            </div>
                        </div>

                        <div dir="rtl" id="menu_list_warnint_{{$w->id}}" class="menu-warning" style="display: none">
                            <div class="mt-3">
                                <p class="mt-3 mb-1 my-font-IYM co-sa-1 my-f-12">
                                    <i class="bi bi-arrow-down bg-sa-4 p-1 rounded-1" style="  transform: rotateX(150deg);"></i>
                                    موضوع
                                </p>
                                <p class="mt-2 mb-3 my-font-IYL co-sa-1 me-2 my-f-12">
                                    {{$w->title}}
                                </p>
                            </div>
                            <div>
                                <p class="mt-3 mb-1 my-font-IYM co-sa-1 my-f-12">
                                    <i class="bi bi-arrow-down bg-sa-4 p-1 rounded-1" style="  transform: rotateX(150deg);"></i>
                                    توضیحات
                                </p>
                                <p class="mt-2 mb-3 my-font-IYL co-sa-1 me-2 my-f-12 text-js">
                                    {{$w->desc}}
                                </p>
                            </div>

                            <div>
                                <p class="mt-3 mb-1 my-font-IYM co-sa-1 my-f-12">
                                    <i class="bi bi-arrow-down bg-sa-4 p-1 rounded-1" style="  transform: rotateX(150deg);"></i>
                                    باعث
                                </p>
                                <p class="mt-2 mb-3 my-font-IYL co-sa-1 me-2 my-f-12">
                                    {{$w->elt}}
                                </p>
                            </div>

                            <div class="d-flex justify-content-between mx-2 px-2">
                                <div class="bg-sa-6 bo-sa-1 co-sa-1 shadow rounded-1 p-2 d-flex flex-column align-items-center">
                                    <span>
                                        <i class="bi bi-calendar-date co-sa-1 my-f-20"></i>
                                    </span>
                                    <span class="my-1 my-f-10 my-font-IYM">
                                        تاریخ نیاز به اخطار
                                    </span>
                                    <span class="my-1 my-f-11 my-font-IYL">
                                        {{$w->date}}
                                    </span>
                                </div>

                                <div class="bg-sa-6 bo-sa-1 co-sa-1 shadow rounded-1 p-2 d-flex flex-column align-items-center">
                                    <span>
                                        <i class="bi bi-alarm co-sa-1 my-f-20"></i>
                                    </span>
                                    <span class="my-1 my-f-10 my-font-IYM">
                                        ساعت نیاز به اخطار
                                    </span>
                                    <span class="my-1 my-f-11 my-font-IYL">
                                        {{$w->time}}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <p class="mt-3 mb-1 my-font-IYM co-sa-1 my-f-12">افراد مورد خطاب</p>
                                <div class="d-flex">
                                    @if (count($w->userWarnings) == null)

                                        <span class="mt-1 mb-3 my-font-IYL co-sa-1 me-2 my-f-12 d-flex align-items-center bg-sa-7 p-1 rounded-1">
                                            <i class="bi bi-exclamation my-f-20"></i>
                                            <span class="my-f-12">همه ساکنین</span>
                                        </span>

                                    @else

                                        @foreach ($w->userWarnings as $user)
                                            <span class="mt-1 mb-3 my-font-IYL co-sa-1 me-2 my-f-12 d-flex align-items-center bg-sa-7 p-1 rounded-1">
                                                <i class="bi bi-exclamation my-f-20"></i>
                                                <span class="my-f-12">{{$user->user->name}}</span>
                                            </span>
                                        @endforeach
                                    @endif

                                </div>
                            </div>
                            <hr>
                            <div>

                                @if ($w->user_id == auth()->user()->id)

                                <div class="d-flex justify-content-between flex-column align-items-center">

                                        <span class="p-2 rounded-1 my-font-IYM my-f-12 co-sa-1">
                                            عملیات های شما
                                        </span>

                                        <span class="d-flex">
                                            @if ($w->active == 'رفع نشده')
                                                <a href="{{route('panel.warning.edit', ['id' => $w->id])}}" class="btn-sa-h text-decoration-none my-f-12 mx-1 d-flex align-items-center justify-content-between"><i class="bi bi-building-check my-f-15 mx-1"></i>رفع شد</a>
                                            @else
                                                <a href="{{route('panel.warning.edit', ['id' => $w->id])}}" class="btn-sa-h text-decoration-none my-f-12 mx-1 d-flex align-items-center justify-content-between"><i class="bi bi-building-check my-f-15 mx-1"></i>رفع نشده</a>
                                            @endif
                                            <button @click="delete_warning('{{$w->id}}')" class="btn-sa-l text-decoration-none my-f-12 mx-1 d-flex align-items-center justify-content-between"><i class="bi bi-building-exclamation my-f-15 mx-1"></i>حذف اخطار</button>
                                        </span>

                                    </div>

                                @else
                                    <div class="my-font-IYL bg-sa-6 my-f-13 shadow co-sa-1 p-2 rounded-1 text-center">
                                        ثبت توسط :‌ {{$w->user->name}}
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                @endforeach

            </x-base-page>

</x-base>
<div class="w-100 h-100 box-hiden" @click="cls_pages"></div>
<div class="new-cost-public">

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال در یافت اطلاعات</div>
            <div class="loader my-4"></div>
        </div>
    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-4 pt-0">

        <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">ایجاد اخطار جدید برای ساکنین ساختمان فعلی

            <x-play url="https://digiaparteman.ir/help/%D8%A7%D8%AE%D8%B7%D8%A7%D8%B1-%D9%87%D8%A7%DB%8C-%D8%B3%D8%A7%DA%A9%D9%86%DB%8C%D9%86"></x-play>


        </p>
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
                $('#time_cost_public_1').persianDatepicker({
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

        <form action="{{route('panel.warning.new')}}" method="POST">
            @csrf
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="title_warining_public" class="label-sa">موضوع اخطار</label>
                    <input type="text" name="title" value="{{old('title')}}" class="input-sa my-f-13-i" placeholder="ایجاد مزاحمت" id="title_warining_public">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="elt_warining_public" class="label-sa">علت اخطار</label>
                    <input type="text" name="elt" value="{{old('elt')}}" class="input-sa my-f-13-i" placeholder="ساعت نامناسب" id="elt_warining_public">
                    @error('elt')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div class="">
                <label for="desc_warining_public" class="label-sa">توضیحات اخطار</label>
                <textarea type="text" name="desc" value="{{old('desc')}}" dir="rtl" class="textarea-sa my-f-13-i " placeholder="از بین رفتن آرامش و مانع خواب" id="desc_warining_public"></textarea>
                @error('desc')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="time_cost_public_1" class="label-sa">زمان ایجاد مزاحمت</label>
                    <input type="text" name="time" value="{{old('time')}}" class="input-sa my-f-13-i" placeholder="11:30AM حدود ساعت" id="time_cost_public_1">
                    @error('time')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

                <div class="me-1">
                    <label for="date_cost_public" class="label-sa">تاریخ ایجاد مزاحمت</label>
                    <input type="text" name="date" value="{{old('date')}}" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public">
                    @error('date')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>


            <x-chech-box name="check_name" title="انتخاب ساکنین مشخص" vmodel="status_user_warning" class="mb-0"></x-chech-box>
            <div v-if="!status_user_warning" class="my-f-10 my-font-IYM co-sa-1 text-end mt-0 mb-1" dir="rtl">در صورت انتخاب نکردن گزینه بالا همه کاربران مورد خطاب قرار میگیرند</div>
            <div class="ms-1" v-if="status_user_warning">
                <label class="label-sa" for="select_user_warning">
                     ساکنین
                </label>
                <select @change="send_id" v-model="user_vote_id"  class="select-sa" name="user_id" id="select_user_warning" aria-label="Default select example">
                    @forelse (myUserWorld()->where('id', '!=' ,auth()->user()->id) as $user)
                        <option value="{{$user->id}}"> {{$user->name}}</option>
                    @empty
                        <option>خطا در خواندن اطلعات</option>
                    @endforelse
                </select>
                <div v-if="user_voter_names.length == 0" dir="rtl">

                    <p class="my-font-IYM my-f-11 text-center co-sa-1 my-2">بدون کاربر</p>
                </div>
                <div dir="rtl" class="d-flex flex-wrap" v-else>
                    <span  v-for="(name, index) in user_voter_names" class="m-2">
                        <span  class="my-font-IYM my-f-11 co-sa-1 bg-sa-5 rounded-2 p-1 my-pointer user-vote" @click="delete_usr_vote(index)"> <i class="bi bi-trash3"></i> @{{name}}  </span>
                    </span>
                </div>
                <div class="d-flex justify-content-end align-items-center">

                    <button v-if="user_voter_ids.length != 0" type="button" @click="delete_all_user" class="btn-sa-h">
                        حذف همه <i class="bi bi-trash3"> </i>
                    </button>
                </div>
            </div>
            <input type="hidden" name="users" :value="user_voter_ids">


            <div>
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>
        </form>

    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">                حذف داده های اخطار</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> با حذف این مورد افراد مورد خطاب هم حذف خواهد شده و اخطار های انها از بین خواهد رفت</p>

                <button @click="delete_warning_page" type="button" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال انجام عملیات</div>
            <div class="loader my-4"></div>
        </div>
    </div>

    <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> عملیات حذف داده با خطا مواجه شده است</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">عملیات موفقیت امیز </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: green"><i class="bi bi-check2-circle mx-1 my-f-15-i"></i> عملیات حذف داده با موفقیت انجام شد</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="new-cost-public-page-7 page-open bg-white rounded-2 p-2" >

        <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">برسی اخطار های همسایگان شما

            <x-play url="https://digiaparteman.ir/help/%D8%A7%D8%AE%D8%B7%D8%A7%D8%B1-%D9%87%D8%A7%DB%8C-%D8%B3%D8%A7%DA%A9%D9%86%DB%8C%D9%86"></x-play>


        </p>
        <hr class="my-3">

        <div class=" p-1 overflow-y-scroll" style="max-height: 350px;">

            <table dir="rtl" class="table table-hover table-def" id="myTable">
                <thead>
                    <tr class="my-font-IYM my-f-12 ">
                        <th class="my-pointer" @click="sort_data_warning('name')" scope="col" class="d-flex justify-content-between n-s  align-items-center">
                            <span class=" n-s ">
                                نام
                            </span>
                            <span class="d-flex flex-column">
                                <i class="bi bi-caret-up m-0 p-0"></i>
                                <i class="bi bi-caret-down m-0 p-0"></i>
                            </span>
                        </th>
                        <th class="my-pointer" @click="sort_data_warning('w_yes')" scope="col" class="d-flex justify-content-between n-s  align-items-center">
                            <span class=" n-s ">
                                تعداد اخطار های رفع شده
                            </span>
                            <span class="d-flex flex-column">
                                <i class="bi bi-caret-up m-0 p-0"></i>
                                <i class="bi bi-caret-down m-0 p-0"></i>
                            </span>
                        </th>
                        <th class="my-pointer" @click="sort_data_warning('w_not')" scope="col" class="d-flex justify-content-between  n-s align-items-center">
                            <span class=" n-s ">
                                تعداد اخطار های رفع نشده
                            </span>
                            <span class="d-flex flex-column">
                                <i class="bi bi-caret-up m-0 p-0 d-inline-block"></i>
                                <i class="bi bi-caret-down m-0 p-0 d-inline-block"></i>
                            </span>
                        </th>
                    </tr>
                    </thead>
                <tbody v-if="data_warning_user_one == null">
                    <tr v-for="(i, index) in data_warning_user['data']" class="my-font-IYL my-f-11">
                        <th scope="row">@{{i.name}}</th>
                        <td class="bg-sa-6 p-1 rounded-1">@{{i.warnings_yes}}</td>
                        <td class="bg-sa-7 p-1 rounded-1">@{{i.warnings_not}}</td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr  class="my-font-IYL my-f-11">
                        <th scope="row">@{{data_warning_user_one.name}}</th>
                        <td class="bg-sa-6 p-1 rounded-1">@{{data_warning_user_one.warnings_yes}}</td>
                        <td class="bg-sa-7 p-1 rounded-1">@{{data_warning_user_one.warnings_not}}</td>
                    </tr>
                </tbody>

            </table>

        </div>
        <div class="d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <select class="select-sa mx-1" @change="get_data_for_warning" v-model="user_warning_id" name="user_id" id="user_id" aria-label="Default select example">
                    <option value="all">همه</option>
                    @forelse (myUserWorld() as $user)
                        <option value="{{$user->id}}">{{$user->name}}</option>
                    @empty
                        <option>خطا در خواندن اطلعات</option>
                    @endforelse
                </select>
                <label class="label-sa" for="user_id">
                    فیلتر کاربر
                </label>
                @error('user_id')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL " style="color: red">{{$message}}</p>
                @enderror
            </div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

</div>
<x-show-msg></x-show-msg>


@endsection

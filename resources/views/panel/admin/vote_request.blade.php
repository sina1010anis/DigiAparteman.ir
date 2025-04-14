@extends('panel.page')

@section('index')

<x-base>

        <x-title-page title=" درخواست رای گیری ها" desc="مدیریت درخواست های رای گیری" icon="bi-envelope-arrow-down"></x-title-page>

        <x-base-search>
            <x-form-search name="search_global" placeholder=" علت درخواست..." route="{{route('panel.admin.vote.request')}}"></x-form-search>
        </x-base-search>

        <x-base-page>
            <x-slot:page>
                {{$requests->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>
                @forelse ($requests as $request)
                    <div class="p-2">
                        <div @click="open_cost_public('{{$request->id}}')" dir="rtl" class="w-100 shadow p-2 bo-sa-1 border-bottom-0 my-pointer d-flex rounded-0 rounded-top-2 align-items-center" dir="rtl">
                            <i class="bi bi-caret-left-fill co-sa-1 my-f-12 mx-1"></i>
                            <span class="my-font-IYB-i co-sa-1 bg-sa-4 rounded-1 p-1 my-f-12-i my-2" style="max-width: 50%">{{$request->elt}}</span>
                            <i class="bi bi-arrow-down-up my-f-12 bg-sa-4 rounded-1 p-1  co-sa-1 position-relative mr-auto"></i>
                        </div>
                        <div dir="rtl" class="w-100 bg-sa-3 bo-sa-1 border-bottom-0 border-top-0 box-cost cost-request-admin" style="display: none" id="box_cost_{{$request->id}}">


                            <div class="p-2 bo-sa-1 bg-sa-6 rounded-2" style="width: 98%;margin-right:1%">
                                <span class="my-font-IYM my-f-13 co-sa-1">علت رای گیری  : </span>
                                <span class="my-font-IYL my-f-12 co-sa-1 text-end" dir="rtl" >{{$request->elt}}</span>
                            </div>

                            <div class="p-2  bo-sa-1 bg-sa-6  rounded-2 mt-4" style="width: 98%;margin-right:1%">
                                <span class="my-font-IYM my-f-13 co-sa-1">توضیحات رای گیری  : </span>
                                <span class="my-font-IYL my-f-12 co-sa-1 text-end text-line" dir="rtl" style="    overflow-wrap: break-word;line-height: 25px">{{$request->desc}}</span>
                            </div>
                            <div class="p-2  bo-sa-1 bg-sa-6  rounded-2 mt-4" style="width: 98%;margin-right:1%">
                                <span class="my-font-IYM my-f-13 co-sa-1">پیشنهاد های کاندید ها: </span>
                                @forelse ($request->userVotes as $user)
                                    <span class="my-font-IYL my-f-12 co-sa-1 text-end bosa-1 bg-sa-7 co-sa-1 p-1 rounded-2 m-2" dir="rtl" style="overflow-wrap: break-word;line-height: 25px">{{$user->user->name}}</span>
                                @empty
                                    <x-none-data></x-none-data>
                                @endforelse

                            </div>
                            <div class="p-2 my-1 bo-sa-1 bg-sa-7 mt-4 rounded-2" style="width: 98%;margin-right:1%">
                                <span class="p-2 d-flex justify-content-center align-items-center">
                                    <span class="my-font-IYM my-f-13 text-center co-sa-1 ml-auto"> برسی درخواست </span>
                                    <button @click="open_page_new_vote_admin('{{$request->id}}')" class="btn-sa-h mx-2 text-decoration-none"> <i class="bi bi-check2 my-f-13-i" style="position: relative;top:2px"></i>  تایید شده</button>
                                    <a href="{{route('panel.admin.vote.request.edit', ['id' => $request->id, 'mode' => 'error'])}}" class="btn-sa-vl mx-2 text-decoration-none co-sa-1"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i>  رد شده</a>
                                </span>
                            </div>
                        </div>

                        <div class="w-100 p-2  bo-sa-1 bg-sa-3  border-top-0 d-flex justify-content-between  align-items-center rounded-bottom-2">
                            <span dir="rtl" class=" mx-1 text-center my-font-IYB my-f-12 co-sa-1"> وضعیت : <span class="bg-sa-6 p-1 rounded-1">{{$request->status}}</span></span>
                        </div>

                    </div>
                @empty
                    <x-none-data></x-none-data>
                @endforelse

        </x-base-page>


</x-base>

<x-show-msg></x-show-msg>
<div class="w-100 h-100 box-hiden" @click="cls_pages"></div>
<div class="new-cost-public">
    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">جزئیات درخواست هزینه</p>
        <hr>
        <div v-if="data_det_cost_request_error == null">
            <div v-if="data_det_cost_request != null">

                <div dir="rtl" class="d-flex justify-content-between bg-sa-4 bo-sa-1 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1">موضوع هزینه</span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{data_det_cost_request.title}}</span>
                </div>
                <div dir="rtl" class="d-flex justify-content-between bg-sa-4 bo-sa-1 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1">علت هزینه </span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{data_det_cost_request.elt}}</span>
                </div>
                <div dir="rtl" class="bg-sa-4 p-2 rounded-2 my-2 bo-sa-1" >
                    <span class="my-f-11 my-font-IYM co-sa-1"> توضیحات </span>
                    <div class="my-f-10 my-font-IYL co-sa-2 p-2 overflow-y-scroll "  style="max-width: 100%;max-height: 150px;word-wrap: break-word;line-height: 17px">
                        @{{data_det_cost_request.desc}}
                    </div>
                </div>
                <div dir="rtl" class="d-flex justify-content-between bo-sa-1 bg-sa-4 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1"> حدود هزینه اعلام شده </span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{formatNumber(data_det_cost_request.price)}}</span>

                </div>
                <div dir="rtl" class="d-flex justify-content-between bo-sa-1 bg-sa-4 rounded-2 my-2 p-2 align-content-center">
                    <span class="my-f-11 my-font-IYM co-sa-1"> حدود زمان اعلام شده </span>
                    <span class="my-f-10 my-font-IYL co-sa-2">@{{data_det_cost_request.time}}</span>
                </div>
                <div class="d-flex justify-content-center align-items-center">

                    <button type="button" class="btn-sa-h btn-lg mx-2" @click="cls_pages">بستن</button>
                </div>


            </div>
        </div>
        <p v-else>
            @{{data_det_cost_request_error}}

        </p>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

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

        <form action="{{route('panel.admin.vote.request.edit.pass')}}" method="POST" >
            @csrf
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
                <input type="hidden" name="request_id" v-model="id_voter">



            </div>
            <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">برای ثبت تاریخ هر روزی که وارد شود به این معنی است که تا شروع همان روز فرصت است به عنوان مثال برای این که تا 03-05-1403 اخر مهلت دارد باشد تاریخ را 04-05-1403 قرار دهید</p>


            <button class="btn-sa-l btn-lg mx-2">ثبت</button>
            <button type="button" class="btn-sa-h btn-lg mx-2" @click="cls_pages">بستن</button>
        </form>

    </div>
</div>
@endsection

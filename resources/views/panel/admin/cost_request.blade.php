@extends('panel.page')

@section('index')

<x-base>

        <x-title-page title="مدیریت درخواست ها " desc="مدیریت درخواست های ثبت شده توسط ساکنین" icon="bi-envelope-arrow-down"></x-title-page>

        <x-base-search>
            <x-form-search name="search_global" placeholder=" عنوان درخواست..." route="{{route('panel.admin.cost.request')}}"></x-form-search>
        </x-base-search>

        <x-base-page>
            <x-slot:page>
                {{$requests->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>


            @forelse ($requests as $request)
                <div class="p-2">
                    <div @click="open_cost_public('{{$request->id}}')" dir="rtl" class="w-100 p-2 bo-sa-1 bg-sa-3 border-bottom-0 my-pointer d-flex rounded-0 rounded-top-2 align-items-center" dir="rtl">
                        <i class="bi bi-caret-left-fill my-f-11 co-sa-1 mx-1"></i>
                        <span class="my-font-IYB-i co-sa-1 my-f-11-i bg-sa-4 p-1 rounded-1 my-2">{{$request->title}}</span>
                        <i class="bi bi-arrow-down-up bg-sa-4 p-2 rounded-1 my-f-12  co-sa-1 position-relative mr-auto"></i>
                    </div>
                    <div dir="rtl" class="w-100 bg-sa-3 bo-sa-1 border-bottom-0 border-top-0 box-cost cost-request-admin" style="display: none" id="box_cost_{{$request->id}}">


                            <div class="p-2 bo-sa-1 rounded-2" style="width: 98%;margin-right:1%">
                                <span class="my-font-IYM my-f-11 co-sa-1 bg-sa-4 bo-sa-1 m-2 p-1 rounded-2">موضوع هزینه : </span>
                                <span class="my-font-IYL my-f-11 co-sa-1 text-js text-ju text-end" dir="rtl" style="    overflow-wrap: break-word;line-height: 25px">{{$request->title}}</span>
                            </div>

                            <div class="p-2 bo-sa-1 rounded-2 mt-4" style="width: 98%;margin-right:1%">
                                <span class="my-font-IYM my-f-11 co-sa-1 bg-sa-4 bo-sa-1 m-2 p-1 rounded-2">علت هزینه : </span>
                                <span class="my-font-IYL my-f-11 co-sa-1 text-js text-ju text-end" dir="rtl" style="    overflow-wrap: break-word;line-height: 25px">{{$request->elt}}</span>
                            </div>
                            <div class="p-2 bo-sa-1 rounded-2 mt-4" style="width: 98%;margin-right:1%">
                                <span class="my-font-IYM my-f-11 co-sa-1 bg-sa-4 bo-sa-1 m-2 p-1 rounded-2">درخواست کننده  : </span>
                                <span class="my-font-IYL my-f-11 co-sa-1 text-js text-ju text-end" dir="rtl" style="    overflow-wrap: break-word;line-height: 25px">{{$request->user->name}}</span>
                            </div>
                            <div class="p-2 bo-sa-1 rounded-2 mt-4" style="width: 98%;margin-right:1%">
                                <p class="my-font-IYM my-f-11 co-sa-1 bg-sa-4 bo-sa-1 m-2 p-1 rounded-2" >توضیحات هزینه : </p>
                                <p class="my-font-IYL my-f-11 co-sa-2 text-js text-ju m-0 my-2 p-0 text-end" dir="rtl" style="    overflow-wrap: break-word;line-height: 25px">{{$request->desc}}</p>
                            </div>
                        <div class="p-2 my-1 bo-sa-1 bg-sa-6 shadow mt-4 rounded-2" style="width: 98%;margin-right:1%">
                            <span class="p-2 d-flex justify-content-center align-items-center">
                                <span class="my-font-IYM my-f-13 text-center co-sa-1 ml-auto"> برسی درخواست </span>
                                <a href="{{route('panel.admin.cost.request.edit', ['id' => $request->id, 'mode' => 'pass'])}}" class="btn-sa-h mx-2 text-decoration-none"> <i class="bi bi-check2 my-f-13-i" style="position: relative;top:2px"></i> تایید شده</a>
                                <a href="{{route('panel.admin.cost.request.edit', ['id' => $request->id, 'mode' => 'error'])}}" class="btn-sa-vl mx-2 text-decoration-none co-sa-1"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> رد شده</a>
                            </span>
                        </div>
                        <div class="p-2 mt-4 bo-sa-1 shadow bg-sa-6 rounded-2" style="width: 98%;margin-right:1%">
                            <span class="p-2 d-flex justify-content-center align-items-center" >
                                <div class="my-font-IYM my-f-13 text-center co-sa-1 ml-auto"> هدایت درخواست </div>
                                <a href="{{route('panel.admin.cost.request.edit.follow', ['id' => $request->id, 'mode' => 'vote'])}}" class="text-center btn-sa-h mx-2 text-decoration-none"  > <i class="bi bi-1-circle  my-f-13-i" style="position: relative;top:2px"></i>  سمت رایگیری </a>
                                <a href="{{route('panel.admin.cost.request.edit.follow', ['id' => $request->id, 'mode' => 'acco'])}}" class="text-center btn-sa-vl mx-2 text-decoration-none co-sa-1"> <i class="bi bi-cash-stack my-f-13-i" style="position: relative;top:2px"></i>  سمت حسابداری </a>
                            </span>
                        </div>



                    </div>

                    <div class="w-100 p-2 bg-sa-3 bo-sa-1 d-flex justify-content-between flex-column align-items-end border-bottom-0 border-top-0 ">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 my-2 co-sa-1">  جمع کل هزینه :<span class="my-f-11 my-font-IYL bg-sa-6 p-1 rounded-1" >{{number_price(intval($request->price))}}</span></span>
                        <span dir="rtl" class=" mx-1 text-center my-font-IYM my-f-11 my-2 co-sa-1"> زمان اجرای : <span class="my-f-11 my-font-IYL bg-sa-6 p-1 rounded-1" >{{$request->time}} </span></span>
                    </div>
                    <div class="w-100 p-2 bg-sa-3 bo-sa-1 border-top-0 d-flex justify-content-between flex-column flex-md-wrap  align-items-end rounded-bottom-2">
                        <span dir="rtl" class=" mx-1 text-center my-font-IYB my-f-12 co-sa-1 my-2">  نوع هزینه : <span class=" bg-sa-6 p-1 rounded-1">{{$request->category->name}}</span></span>
                        <span dir="rtl" class=" mx-1 text-center my-font-IYB my-f-12 co-sa-1 my-2">   سمت : <span class=" bg-sa-6 p-1 rounded-1">{{$request->follow}}</span></span>
                        <span dir="rtl" class=" mx-1 text-center my-font-IYB my-f-12 co-sa-1 my-2">   وضعیت : <span class=" bg-sa-6 p-1 rounded-1">{{$request->status}}</span></span>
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
</div>
@endsection

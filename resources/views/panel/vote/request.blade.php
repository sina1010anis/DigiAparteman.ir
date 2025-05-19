@extends('panel.page')

@section('index')


<x-base>

    <x-title-page url="https://www.aparat.com/v/ock4n4f?startTime=307" title="درخواست های رای گیری" desc="درخواست های ثبت شده کاربر برای رای گیری تغییر نقش" icon="bi-envelope-open"></x-title-page>

    <x-btn-page>
        <span  @click="open_new_request_vote" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-pen mx-2 co-sa-1  my-f-15"></i>
            <button class="text-decoration-none my-font-IYL my-f-13  co-sa-1" target="_block" >ثبت درخواست</button>
        </span>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>

        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
    </x-btn-page>

    <x-base-page-one>
        <x-slot:page>
            {{$requests->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <table dir="rtl" class="table table-hover mt-2">
            <thead style="background-color: rgb(165, 165, 165)">
              <tr >
                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYL my-f-12 co-sa-1">علت</th>
                <th class="my-font-IYL my-f-12 co-sa-1">توضیحات</th>
                <th class="my-font-IYL my-f-12 co-sa-1">کاندیدان</th>
                <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>
                <th class="my-font-IYL my-f-12 co-sa-1">وضعیت کلی</th>
                <th v-if="status_print" class="my-font-IYL my-f-12 co-sa-1">پرینت</th>
              </tr>
            </thead>
            <tbody>
                @forelse ($requests as $request)
                        <tr>
                            <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                            <td class="my-f-10 my-font-IYL co-sa-2">{{$request->elt}}</td>
                            <td class="my-f-10 my-font-IYL co-sa-2 text-end text-js text-ju" dir="rtl" style="overflow-wrap: break-word;max-width: 300px">{{$request->desc}}</td>
                            <td>
                                @forelse ($request->userVotes as $user)

                                    <span class="bg-sa-4 m-1 p-1 rounded-1 co-sa-1 bo-sa-1 my-font-IYM my-f-8">
                                        {{$user->user->name}}
                                    </span>

                                @empty
                                    <x-none-data></x-none-data>
                                @endforelse
                            </td>
                            <td class="my-f-10 my-font-IYL co-sa-2">{{jdate($request->created_at)->format('%d، %B  %Y')}}</td>
                            <td class="my-f-10 my-font-IYL co-sa-2">{!!StatusCostRequestForTabel($request->status)!!}</td>
                            <td v-if="status_print" class="my-f-10 my-font-IYL co-sa-2">

                                <span >
                                    <print-vue title=" درخواست رای گیری توسط کاربر :‌ {{auth()->user()->name}}، برای ساختمان {{myWorld()->name}}">
                                        <template #body>

                                            <p dir="rtl" class="my-font-IYM my-f-13 text-end">علت </p>
                                            <div dir="rtl" >
                                                <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                                    {{$request->elt}}
                                                </div>

                                            </div>

                                            <p dir="rtl" class="my-font-IYM my-f-13 text-end">توضیحات </p>
                                            <div dir="rtl" >
                                                <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                                    {{$request->desc}}
                                                </div>

                                            </div>

                                            <p dir="rtl" class="my-font-IYM my-f-13 text-end"> وضعیت </p>
                                            <div dir="rtl" >
                                                <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2 bo-sa-1 rounded-1" style="line-height: 25px">
                                                    {{$request->status}}
                                                </div>

                                            </div>


                                            <p dir="rtl" class="my-font-IYM my-f-13 text-end"> کاندید ها انتخابی </p>
                                            <div dir="rtl" >
                                                <div dir="rtl"  class="my-font-IYL my-2 my-f-12 p-2  rounded-1" style="line-height: 25px">
                                                    @forelse ($request->userVotes as $user)

                                                        <span class="bo-sa-1 p-1 rounded-2 m-2">
                                                            {{$user->user->name .' : '. $user->user->mobile}}
                                                        </span>
                                                    @empty

                                                        <x-none-data></x-none-data>

                                                    @endforelse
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

                            </td>
                        </tr>
                @empty
                    <tr>
                        <th>

                        </th>
                        <td></td>
                        <td>
                            <x-none-data></x-none-data>

                        </td>
                        <td></td>
                        <td></td>

                    </tr>
                @endforelse
            </tbody>

        </table>

    </x-base-page-one>
</x-base>

<x-page-alert>

    <div class="new-cost-public-page-6 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ثبت درخواست جدید</p>
        <hr>
        @if (App\Repo\Cost\CheckCountCostRequest::check(App\Models\BstVote::class))
            <form action="{{route('panel.vote.new.request')}}" method="POST" >
                @csrf
                    <div class="me-1">
                        <label for="elt_cost_public" class="label-sa"> علت</label>
                        <input type="text" name="elt" value="{{old('elt')}}" class="input-sa my-f-13-i" placeholder="عدم درست مدیریت حسابداری" id="elt_cost_public">
                        @error('elt')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <div class="ms-1">
                        <div class="form-check m-0 p-0">
                            <label class="label-sa" for="desc">
                                توضیحات
                            </label>
                            <textarea type="text" name="desc" value="{{old('desc')}}" class="input-sa textarea-sa my-f-13-i w-100 mb-0" placeholder="توضیحات راجب رای گیری" id="desc_request"></textarea>
                            @error('desc')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <div >
                        <label class="label-sa" for="user_id">
                            پیشنهاد های کاندید ها (اجباری)
                        </label>
                        <select class="select-sa" @click="send_id" v-model="user_vote_id" name="user_id" id="user_id" aria-label="Default select example">
                            @forelse (myUserWorld() as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                            @empty
                                <option>خطا در خواندن اطلعات</option>
                            @endforelse
                        </select>

                    </div>
                    <div v-if="user_voter_names.length == 0" dir="rtl">

                        <p class="my-font-IYM my-f-11 text-center co-sa-1 my-2">بدون کاندید</p>
                    </div>
                    <div v-else>
                        <div dir="rtl" class="d-flex flex-wrap" >
                            <span  v-for="(name, index) in user_voter_names" class="m-2">
                                <span  class="my-font-IYM my-f-11 co-sa-1 bg-sa-5 rounded-2 p-1 my-pointer user-vote" @click="delete_usr_vote(index)"> <i class="bi bi-trash3"></i> @{{name}}  </span>
                            </span>
                        </div>
                        @error('users')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL " style="color: red">{{$message}}</p>
                        @enderror
                        <div class="d-flex justify-content-end my-2">

                            <button @click="delete_all_user" type="button" class="btn-sa-h"> حذف همه کاندید ها <i class="bi bi-trash3"></i> </button>
                        </div>
                    </div>
                    <input type="hidden" name="users" :value="user_voter_ids">



                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>

        @else
            <div dir="rtl" class="w-100 h-100 d-flex justify-content-center align-items-center flex-column my-f-13 my-font-IYL co-sa-1">
                <span class="text-center my-4">
                    هر ساکن امکان ایجاد سه درخواست معلق دارد لطفا تا زمان برسی کامل درخواست صبر کنید.
                </span>
            </div>
        @endif



    </div>

    <div class="chart">

        <x-page-report >
            <x-slot:valAI>
                <input type="hidden" value="vote" id="model_ai_input">
                <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
            </x-slot:valAI>
            <x-slot:btn_chart>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all_user("App\\Models\\BstVote")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> علت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ شروع </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ پایان </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.elt}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.date_start) ? dateFa(data.date_start) : 'وارد نشده'}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.date_end) ? dateFa(data.date_end) : 'وارد نشده'}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش درخواست های رای گیری کاربر {auth()->user()->name} بر ساس تاریخ">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped table-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> علت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ شروع </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ پایان </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.elt}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.desc}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.date_start) ? dateFa(data.date_start) : 'وارد نشده'}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.date_end) ? dateFa(data.date_end) : 'وارد نشده'}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterBstVote'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

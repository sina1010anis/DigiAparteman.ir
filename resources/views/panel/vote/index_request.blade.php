@extends('panel.page')

@section('index')

<x-base>

    <x-base-bare>

        <a href="{{route('panel.vote.index')}}" class="my-f-15   co-sa-1  text-decoration-none  my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            درخواست هزینه ها
        </a>

        <a href="{{route('panel.vote.index_request')}}" class="my-f-15 co-sa-3 bg-sa-1 text-decoration-none my-font-IYM my-pointer my-hover py-1 px-3 bo-sa-1 rounded-3">
            رای گیری نقش ها
        </a>

    </x-base-bare>

    <x-title-page url="https://digiaparteman.ir/help/%D8%B1%D8%A7%DB%8C%E2%80%8C%DA%AF%DB%8C%D8%B1%DB%8C-%D9%86%D9%82%D8%B4%20%D9%87%D8%A7-%D9%88-%D8%B1%D8%A7%DB%8C%E2%80%8C%DA%AF%DB%8C%D8%B1%DB%8C-%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7" title=" بستر رای گیری ها" desc="بستر رای گیری تغییر نقش ها" icon="bi-check2-circle"></x-title-page>

    <x-base-search>
        <x-form-search name="search_global_1" placeholder=" علت رای گیری..." route="{{route('panel.vote.index_request')}}"></x-form-search>
    </x-base-search>

    <x-btn-page>
        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span class="my-font-IYL my-f-13  co-sa-1 mx-1"> گزارش درخواست ها </span>
        </span>
        <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
        </span>
    </x-btn-page>

    <x-base-page>
        <x-slot:page>
            {{$votes->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        @forelse ($votes as $vote)
        @if (CheckTimeVote($vote))
            <div class="p-2 bo-sa-1 my-hover rounded-2 my-2">
                <div dir="rtl" @click="open_list_vote('{{$vote->id}}')" class="d-flex justify-content-between align-items-center my-pointer">
                    <div class="d-flex">

                        <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-13"></i>
                        <div class="my-font-IYM my-f-12 co-sa-1 bg-sa-4 rounded-1 p-1 n-s">{{$vote->elt}}</div>
                    </div>
                    <i class="bi bi-arrow-down-up mx-1 p-1 bg-sa-4 rounded-1 my-f-12"></i>
                </div>
                <div style="display: none" class="menu-bst-vote" id="list_vote_{{$vote->id}}">
                    <div>
                        <p class="my-font-IYM my-f-13 text-end co-sa-1 mb-1" dir="rtl">علت :‌</p>
                        <p class="my-font-IYL my-f-12 text-end co-sa-1 mt-1" dir="rtl">{{$vote->elt}}</p>
                    </div>
                    <div>
                        <p class="my-font-IYM my-f-13 text-end co-sa-1 mb-1" dir="rtl">توضیحات :‌</p>
                        <p class="my-font-IYL my-f-12 text-end co-sa-1 mt-1 text-js" dir="rtl">{{$vote->desc}}</p>
                    </div>

                    <div class="my-2 shadow p-2 rounded-2">

                        <div class="text-end my-font-IYM my-f-12 co-sa-1 d-flex justify-content-between align-items-center" dir="rtl">
                            @if (HasVote($vote->votes))
                                <span>کاندید ها</span>
                                <span class="my-f-11 my-font-IYL co-sa-1 bg-sa-4 rounded-1 p-1">رای شما ثبت نشده</span>
                            @else
                                <span class="my-f-11 my-font-IYL co-sa-1 bg-sa-4 rounded-1 p-1">رای شما ثبت شده</span>
                            @endif
                        </div>
                        @forelse ($vote->userVotes as $user)
                            <div dir="rtl" class="d-flex justify-content-between align-items-center p-2 bo-sa-1 rounded-1 my-2">
                                <span class="my-font-IYM my-f-11 co-sa-1">{{$user->user->name}}</span>
                                @if (HasVote($vote->votes))
                                    <a class="text-decoration-none" href="{{route('panel.vote.voter', ['id' => $user->id])}}"><i class="bi bi-check2 btn-sa-h my-f-14 mx-1 my-pointer bo-sa-1">{{$user->count}}</i></a>
                                @else
                                    <i class="bi bi-check2 bg-sa-1 p-1 rounded-1 co-sa-3 my-f-14 mx-1 my-cu-none bo-sa-1">{{$user->count}}</i>
                                @endif
                            </div>
                        @empty
                            <x-none-data></x-none-data>
                        @endforelse



                    </div>
                    <span v-if="status_print">
                        <print-vue title=" رای گیری به دلیل :‌ {{$vote->elt}}، برای ساختمان {{myWorld()->name}}">
                            <template #body>
                                <div class="menu-bst-vote">
                                    <div>
                                        <p class="my-font-IYM my-f-13 text-end co-sa-1 mb-1" dir="rtl">علت :‌</p>
                                        <p class="my-font-IYL my-f-12 text-end co-sa-1 mt-1" dir="rtl">{{$vote->elt}}</p>
                                    </div>
                                    <div>
                                        <p class="my-font-IYM my-f-13 text-end co-sa-1 mb-1" dir="rtl">توضیحات :‌</p>
                                        <p class="my-font-IYL my-f-12 text-end co-sa-1 mt-1" dir="rtl">{{$vote->desc}}</p>
                                    </div>
                                </div>
                                @forelse ($vote->userVotes as $user)
                                    <div dir="rtl" class="d-flex justify-content-between align-items-center p-2 bo-sa-1 rounded-1 my-2">
                                        <span class="my-font-IYM my-f-11 co-sa-1">{{$user->user->name}}</span>
                                        <a class="text-decoration-none" ><i class="bi bi-check2 co-sa-1 my-font-IYB my-f-14 mx-1 my-pointer bo-sa-1">{{$user->count}}</i></a>
                                    </div>
                                @empty
                                    <x-none-data></x-none-data>
                                @endforelse
                            </template>
                            <template #date>
                                {{dateFaNormal(Carbon\Carbon::now())}}
                            </template>
                            <template #time>
                                {{timeFa(time())}}
                            </template>
                        </print-vue>
                    </span>

                    <div class="d-flex justify-content-between my-2 align-items-center p-2 bg-sa-6 rounded-2">

                        <div class="d-flex flex-column align-items-center">

                            <span class="my-font-IYM my-f-14 co-sa-1 my-2">تاریخ پایان</span>
                            <span dir="rtl" class="my-font-IYL my-f-13 co-sa-1">{{dateFa($vote->date_end)}}</span>

                        </div>
                        <div class="d-flex flex-column align-items-center">

                            <span class="my-font-IYM my-f-14 co-sa-1 my-2">تاریخ شروع</span>
                            <span dir="rtl" class="my-font-IYL my-f-13 co-sa-1">{{dateFa($vote->date_start)}}</span>

                        </div>


                    </div>
                </div>
            </div>



        @else
            <div class="p-2 my-hover bo-sa-1 bg-sa-3 rounded-2 my-2">
                <div @click="open_list_vote('{{$vote->id}}')" class="d-flex my-pointer flex-column">
                    <div class="my-2 d-flex justify-content-end">
                        <span dir="rtl" class="my-font-IYM my-f-11 co-sa-1 bg-sa-4 p-1 rounded-1 n-s">{{$vote->elt}}</span>
                        <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-13"></i>

                    </div>
                    <div class="my-2 d-flex justify-content-between align-items-center">
                        <i class="bi bi-arrow-down-up mx-1 p-1 bg-sa-4 rounded-1 my-f-12"></i>
                        <span class="bg-sa-1 co-sa-4 p-1 rounded-1 mx-1 my-font-IYM my-f-10 n-s">رای گیری بسته شده است</span>

                    </div>
                </div>
                <div style="display: none" class="menu-bst-vote" id="list_vote_{{$vote->id}}">
                    <div class="d-flex justify-content-between my-2 align-items-center shadow p-2 bg-sa-6 rounded-2">

                        <div class="d-flex flex-column align-items-center">

                            <span class="my-font-IYM my-f-14 co-sa-1 my-2">تاریخ پایان</span>
                            <span  dir="rtl" class="my-font-IYL my-f-13 co-sa-1">{{dateFa($vote->date_end)}}</span>

                        </div>
                        <div class="d-flex flex-column align-items-center">

                            <span class="my-font-IYM my-f-14 co-sa-1 my-2">تاریخ شروع</span>
                            <span dir="rtl"  class="my-font-IYL my-f-13 co-sa-1">{{dateFa($vote->date_start)}}</span>

                        </div>


                    </div>
                </div>
            </div>

        @endif

        @empty
            <x-none-data></x-none-data>
        @endforelse
    </x-base-page>

</x-base>




<x-page-alert>

    <div class="chart">

        <x-page-report >
            <x-slot:btn_chart>
            </x-slot:btn_chart>
            <x-slot:click>
                @click='report_data_all("App\\Models\\BstVote")'
            </x-slot:click>

            <x-slot:body>
                <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 tabel-def">
                    <thead style="background-color: rgb(165, 165, 165)">
                        <tr >
                            <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> علت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                            <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2 text-line" scope="row">@{{data.elt}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                            <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                        </tr>

                    </tbody>

                </table>
            </x-slot:body>

            <x-slot:btn_pdf>
                <print-vue title="گزارش درخواست هزینه های ثبت شده ساختمان بر اساس تاریخ ایجاد">
                    <template #body>
                        <table v-if="data_reports.length > 0" class="table table-bordered table-striped tabel-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <thead>
                                <tr>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> علت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت </th>
                                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- نمونه داده‌ها -->
                                <tr v-for="(data, index) in data_reports" :key="index">
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                    <th class="p-3 my-f-10 my-font-IYL co-sa-2 text-line" scope="row">@{{data.elt}}</th>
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
                {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterVote'])}}
            </x-slot:route_excel>

        </x-page-report>

    </div>
</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

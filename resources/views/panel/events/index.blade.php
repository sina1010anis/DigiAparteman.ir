@extends('panel.page')

@section('index')


<x-base>


    <x-title-page url="https://www.aparat.com/v/mwut63l?startTime=30" title="رویداد های ساختمان" desc="تمام رویداد های ساختمان شما" icon="bi-calendar-range"></x-title-page>

    <x-btn-page class="z-100">
        @if (is_event())
            <span @click="open_page_new_note" class="w-100 my-1 p-1 bo-sa-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-plus-lg mx-2 co-sa-1  my-f-15"></i>
                <span   class="my-font-IYL my-f-13  co-sa-1 ">ایجاد رویداد</span>
            </span>
        @endif

        <span @click="open_page_view_note" class="w-100 my-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-list mx-2 co-sa-1  my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 ">همه رویدادها</span>
        </span>

        <span @click="open_page_report" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
            <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
            <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
        </span>
    </x-btn-page>

    <x-base-page-one>
        <x-slot:page>
        </x-slot:page>

        <date-vue :events="{{$events}}"></date-vue>

    </x-base-page-one>


</x-base>

<x-page-alert>

        @if (is_event())

            <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4 pt-0">

                <p class="my-font-IYM my-f-13 my-2 pb-0 text-center co-sa-1">ایجاد رویداد عمومی جدید برای ساختمان

                    <x-play url="https://www.aparat.com/v/mwut63l?startTime=30"></x-play>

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

                        $('#date_cost_public_2').persianDatepicker({
                            observer: true,
                            format: 'YYYY-MM-DD',
                            calendar:{
                                persian: {
                                    locale: 'fa'
                                }
                            },

                        });
                        $('#date_cost_public_3').persianDatepicker({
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
                                    locale: 'en'
                                }
                            },

                        });
                        $('#time_cost_public_2').persianDatepicker({
                            onlyTimePicker: true,
                            format: '',
                            calendar:{
                                persian: {
                                    locale: 'en'
                                }
                            },

                        });
                    });

                </script>

                <form action="{{route('panel.events.admin.new')}}" method="POST">
                    @csrf
                    <div class="me-1">
                        <label for="title_cost_public" class="label-sa">موضوع رویداد</label>
                        <input type="text" name="title" value="{{old('title')}}" v-model="cost_request_title" class="input-sa my-f-13-i" placeholder="جلسه انتخاب مدیریت جدید" id="title_cost_public">
                        @error('title')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>


                    <div dir="rtl" class="d-flex justify-content-between align-content-center">
                        <div class="mb-3 me-1">
                            <label for="date_cost_public_3" class="label-sa"> تاریخ شروع </label>
                            <input type="text" name="date_s" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public_3">
                            @error('date_s')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3 me-1">
                            <label for="date_cost_public_2" class="label-sa"> تاریخ پایان </label>
                            <input type="text" name="date_e" class="input-sa my-f-13-i" placeholder="1403-07-08" id="date_cost_public_2">
                            @error('date_e')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">در صورتی که فقط یک روز برای رویداد است تاریخ شروع باید با تاریخ پایان یکسان باشد</p>

                    <div dir="rtl" class="d-flex justify-content-between align-content-center">
                        <div class="mb-3 me-1">
                            <label for="time_cost_public_1" class="label-sa"> ساعت شروع </label>
                            <input type="text" name="time_s" class="input-sa my-f-13-i" placeholder="1403-07-08" id="time_cost_public_1">
                            @error('time_s')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3 me-1">
                            <label for="time_cost_public_2" class="label-sa"> ساعت پایان </label>
                            <input type="text" name="time_e" class="input-sa my-f-13-i" placeholder="1403-07-08" id="time_cost_public_2">
                            @error('time_e')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <p dir="rtl" class="m-0 p-0 my-f-10 my-font-IYL co-sa-1">لطفا در ثبت تاریخ و ساعت دقت لازم را به عمل اورید در صورت وارد کردن اشتباه باید رویداد حذف و مجدد ایجاد شود</p>

                    <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                </form>

            </div>
        @endif

        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-13 mb-2 pb-0 text-center co-sa-1">همه رویداد های ساختمان من

                <x-play url="https://www.aparat.com/v/mwut63l?startTime=30"></x-play>

            </p>
            <hr>



            <section-search-event :zuns="{{myWorld()->events}}" :admin="{{is_admin_org()}}"></section-search-eve>


            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>

        <div class="chart">


            <x-page-report >
                @if (is_event())
                    <x-slot:valAI>
                        <input type="hidden" value="event" id="model_ai_input">
                        <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                    </x-slot:valAI>
                @endif
                <x-slot:btn_chart>
                </x-slot:btn_chart>
                <x-slot:click>
                    @click='report_data_all("App\\Models\\Event")'
                </x-slot:click>

                <x-slot:body>
                    <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2 tabel-def">
                        <thead style="background-color: rgb(165, 165, 165)">
                            <tr >
                                <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ شروع </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> ساعت شروع </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ پایان </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> ساعت پایان </th>
                                <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.date_s)}}  </th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.time_s)}}  </th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.date_e)}}  </th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.time_e)}}  </th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.created_at)}}  </th>
                            </tr>

                        </tbody>

                    </table>
                </x-slot:body>

                <x-slot:btn_pdf>
                    <print-vue title="گزارش قبوض بر اساس تاریخ ساخت">
                        <template #body>
                            <table v-if="data_reports.length > 0" class="table table-bordered table-striped tabel-def" style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                                <thead>
                                    <tr>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> موضوع </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ شروع </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> ساعت شروع </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ پایان </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> ساعت پایان </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- نمونه داده‌ها -->
                                    <tr v-for="(data, index) in data_reports" :key="index">
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.title}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.date_s)}}  </th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.time_s)}}  </th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{dateFa(data.date_e)}}  </th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.time_e)}}  </th>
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
                    {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterEvent'])}}
                </x-slot:route_excel>

            </x-page-report>

        </div>


    </x-page-alert>
<x-show-msg></x-show-msg>

@endsection

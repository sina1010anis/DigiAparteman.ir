@extends('panel.page')

@section('index')

<x-base>


    <x-title-page url="https://digiaparteman.ir/help/%D9%86%DA%AF%D9%87%D8%A8%D8%A7%D9%86%DB%8C-%D8%B3%D8%A7%D8%AE%D8%AA%D9%85%D8%A7%D9%86" title="ورودی خروجی ها" desc="نمایش تمامی ورودی خروجی های ساختمان من" icon="bi-aspect-ratio"></x-title-page>

    @if (is_guard())
        <x-btn-page>
            <span @click="open_new_guard" class="w-100 my-1 bo-sa-1 p-1 w-100 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-plus-lg mx-2 co-sa-1  my-f-15"></i>
                <button @click="open_new_guard" class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد داده</button>
            </span>
            <span @click="open_page_report" class="w-100 my-1 bo-sa-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-clipboard2-data mx-2 co-sa-1 mx-1 my-f-15"></i>
                <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">گزارش</span>
            </span>
        </x-btn-page>
    @endif

    <x-base-page-one>
        <x-slot:page>
            {{$guards->links('pagination::simple-bootstrap-5')}}
        </x-slot:page>
        <table dir="rtl" class="table table-hover mt-2">
        <thead style="background-color: rgb(165, 165, 165)">
            <tr >
                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نوع</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                <th class="my-font-IYL my-f-12 co-sa-1">مشخصات</th>
                <th class="my-font-IYL my-f-12 co-sa-1">وضعیت</th>
                <th class="my-font-IYL my-f-12 co-sa-1"> تاریخ ثبت</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($guards as $guard)
                <tr>
                    <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                    <th class="my-f-10 my-font-IYL co-sa-2" scope="row">
                        @if ($guard->type == 'user')
                            <span class="p-1 bg-sa-6 rounded-1 co-sa-1"><i class="bi bi-person my-f-15-i"></i></span>
                        @else
                            <span class="p-1 bg-sa-7 rounded-1 co-sa-1"><i class="bi bi-car-front my-f-15-i"></i></span>
                        @endif
                    </th>
                    <td class="my-f-11 my-font-IYL co-sa-2">{{($guard->name) ? $guard->name : 'وارد نشده'}}</td>
                    <td dir="rtl" class="my-f-11  my-font-IYL co-sa-2">{{$guard->det}}</td>
                    <td class=" my-font-IYL co-sa-2 my-f-12-i my-pointer">

                        @if (is_guard())

                            <a href="{{route('panel.guard.admin.edit', ['id' => $guard->id])}}">{!!StatusCostRequestForTabel($guard->status)!!}</a>

                        @else

                            {!!StatusCostRequestForTabel($guard->status)!!}

                        @endif

                    </td>
                    <td class="my-f-11 my-font-IYL co-sa-2">{{jdate($guard->created_at)->format('%d، %B  %Y')}}</td>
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
                    <td></td>

                </tr>
            @endforelse
        </tbody>


        </table>
    </x-base-page-one>


</x-base>

@if (is_guard())
    <x-page-alert>

        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-12 mb-3 pb-0 text-center co-sa-1">ثبت ورودی جدید مجموعه

                <x-play url="https://digiaparteman.ir/help/%D9%86%DA%AF%D9%87%D8%A8%D8%A7%D9%86%DB%8C-%D8%B3%D8%A7%D8%AE%D8%AA%D9%85%D8%A7%D9%86"></x-play>

            </p>
            <hr>


            <form action="{{route('panel.guard.admin.new')}}" method="POST">
                @csrf
                <div class="d-flex mb-1">
                    <div dir="rtl" class="d-flex w-100 ms-1 my-3 bg-sa-3 bo-sa-1-2 p-2 rounded-2 justify-content-between align-items-center">
                        <label class="label-sa-b" for="cut_cost_1">
                            عابر عادی
                        </label>
                        <input class="form-check-input bg-sa-1" type="radio" v-model='type_guard' name="type" id="cut_cost_1" value="user" checked>
                    </div>

                    <div dir="rtl" class="d-flex w-100 me-1 my-3 bg-sa-3 bo-sa-1-2 p-2 rounded-2 justify-content-between align-items-center">

                        <label class="label-sa-b" for="cut_cost_2">
                            خودرو شخصی
                        </label>
                        <input class="form-check-input bg-sa-1" type="radio" v-model='type_guard' name="type" id="cut_cost_2" value="car">
                    </div>
                </div>
                <div>
                    <div class="me-1">
                        <label for="title_cost_public" class="label-sa">نام فرد</label>
                        <input type="text" name="name" value="{{old('name')}}" class="input-sa my-f-13-i" placeholder="احمد یوسفی" id="title_cost_public">
                        @error('name')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <div v-if="type_guard == 'user'">
                    <div class="me-1">
                        <label for="title_cost_public" class="label-sa">مشخصات ورودی</label>
                        <input type="text" name="det" value="{{old('det')}}" class="input-sa my-f-13-i" dir="rtl" placeholder="*******0910" id="title_cost_public">
                        <div dir="rtl" class="my-f-10 my-font-IYL co-sa-1 text-end mb-1">برای ورودی های عابر میتوان از کد ملی یا شماره همراه استفاده کرد و برای ورودی خودرو میتوان از شماره پلاک استفاده کرد</div>
                        @error('det')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <div v-else class=" my-2 ">
                    <label for="title_cost_public" class="label-sa">مشخصات پلاک</label>
                    <div class="row bo-sa-1-2 bg-sa-7 rounded-2 shadow p-2" >
                        <div class="col-3">
                            <input v-model="inputs.input1" @input="checkAndMove('input1', 2, 'input2', null)" type="text" class="w-100 p-2 text-center input-sa my-f-13-i" maxlength="2" placeholder="26" id="input1">
                        </div>
                        <div class="col-2">
                            <input  v-model="inputs.input2" @input="checkAndMove('input2', 1, 'input3', 'input1')" type="text" class="w-100 p-2 text-center input-sa my-f-13-i" maxlength="1" placeholder="ب" id="input2">
                        </div>
                        <div class="col-4">
                            <input  v-model="inputs.input3" @input="checkAndMove('input3', 3, 'input4', 'input2')" type="text" class="w-100 p-2 text-center input-sa my-f-13-i" maxlength="3" placeholder="753" id="input3">
                        </div>
                        <div class="col-3">
                            <input v-model="inputs.input4" @input="checkAndMove('input4', 2, null, 'input3')"  type="text" class="w-100 p-2 text-center input-sa my-f-13-i bo-sa-1-2" maxlength="2" placeholder="10" id="input4">
                            <p for="title_cost_public" class="label-sa text-center m-0 p-0 my-f-10-i">ایران</p>
                        </div>
                        <input type="hidden" name="det" :value="pluck()">
                    </div>
                </div>


                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </form>

        </div>

        <div class="chart">

            <x-page-report >
            @if (is_guard())
                <x-slot:valAI>
                    <input type="hidden" value="guard" id="model_ai_input">
                    <input type="hidden" :value="JSON.stringify(data_reports)" id="data_ai_input">
                </x-slot:valAI>
            @endif
                <x-slot:btn_chart>
                </x-slot:btn_chart>
                <x-slot:click>
                    @click='report_data_all("App\\Models\\GuardCar")'
                </x-slot:click>

                <x-slot:body>
                    <table v-if="data_reports.length > 0" dir="rtl" class="table table-hover mt-2">
                        <thead style="background-color: rgb(165, 165, 165)">
                            <tr >
                                <th class="my-font-IYL my-f-12 co-sa-1"> ردیف </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> اطلاعات </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت حضور </th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> نوع </th>
                                <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>

                            </tr>
                        </thead>

                        <tbody>

                            <tr class="p-2" v-for="(data, index) in data_reports" :key="index">
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.name}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.det}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                                <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.type == 'car') ? 'خودرو' : 'عابر'}}</th>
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
                                        <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> اطلاعات </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> وضعیت حضور </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1"> نوع </th>
                                        <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- نمونه داده‌ها -->
                                    <tr v-for="(data, index) in data_reports" :key="index">
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{index+1}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.name}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.det}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{data.status}}</th>
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">@{{(data.type == 'car') ? 'خودرو' : 'عابر'}}</th>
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
                    {{route('panel.report.excel.all', ['filter' => 'App\\Repo\\FilterData\\FilterGuardCar'])}}
                </x-slot:route_excel>

            </x-page-report>

        </div>

    </x-page-alert>
@endif

<x-show-msg></x-show-msg>

@endsection

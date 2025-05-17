@extends('panel.page')

@section('index')


<x-base>

    <x-title-page url="https://digiaparteman.ir/help/%D8%A8%D8%AF%D9%87%DB%8C-%D9%87%D8%A7%DB%8C-%D8%AF%D8%B3%D8%AA%DB%8C" title="بدهی ساکنین" desc="بدهی های عمومی و خصوصی ثبت شده به توسط مدیریت ساختمان" icon="bi-cash"></x-title-page>
    @if(is_acco())

        <x-btn-page>
            <span @click="open_payment_page" class="w-100 my-1 p-1 w-100 bo-sa-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-credit-card mx-2 co-sa-1  my-f-15"></i>
                <span   class="my-font-IYL my-f-13  co-sa-1 ">پرداخت شده ها</span>
                <span class="count-data d-flex justify-content-center align-items-center my-f-10 rounded-1 bg-sa-7 co-sa-1">{{$payments->count()}}</span>
            </span>
            <span @click="status_print = true" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-printer mx-2 co-sa-1 mx-1 my-f-15"></i>
                <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">آماده سازی پرینت</span>
            </span>
            <span v-if="status_print" class="w-100 my-1 p-1 w-100 bo-sa-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-center  align-items-center">
                <print-vue title=" لیست افراد ساختمان :‌ {{myWorld()->name}} و میزان بدهی های ثبت شده">
                    <template #body>
                        <table dir="rtl" class="table table-hover mt-2 table-def">
                            <thead style="background-color: rgb(165, 165, 165)">
                            <tr >
                                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                                <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                                <th class="my-font-IYL my-f-12 co-sa-1">بدهی هزینه ها</th>
                                <th class="my-font-IYL my-f-12 co-sa-1">بدهی گذشته</th>
                            </tr>
                            </thead>

                            <tbody>

                                @forelse (myWorld()->users as $user)
                                @php
                                    $price = $user->costBreacks->where('status', '!=', 2)->sum('price');
                                @endphp
                                    <tr class="p-2">
                                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                                        <td class="p-3 my-f-10 my-font-IYM co-sa-2"><span class=" co-sa-1 rounded-1 px-2 py-1">{{$user->name}}</span></td>
                                        <td class="p-3 my-f-11 my-font-IYM co-sa-2 text-end" dir="rtl" style="overflow-wrap: break-word;max-width: 500px">{{number_price($price) }}</td>
                                        <td class="p-3 my-f-11 my-font-IYM co-sa-2 text-end" dir="rtl" style="overflow-wrap: break-word;max-width: 500px">{{number_price($user->total_debt) }}                                   </td>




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
                    </template>
                    <template #date>
                        {{dateFaNormal(Carbon\Carbon::now())}}
                    </template>
                    <template #time>
                        {{timeFa(time())}}
                    </template>
                </print-vue>
            </span>
        </x-btn-page>
    @endif
    <x-base-page-one>
        <table dir="rtl" class="table table-hover mt-2">
            <thead style="background-color: rgb(165, 165, 165)">
            <tr >
                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYL my-f-12 co-sa-1"> نام </th>
                <th class="my-font-IYL my-f-12 co-sa-1">بدهی هزینه ها</th>
                <th class="my-font-IYL my-f-12 co-sa-1">بدهی گذشته</th>
                @if (is_acco())
                    <th class="my-font-IYL my-f-12 co-sa-1">عملیات مدیریتی</th>
                @endif

            </tr>
            </thead>

            <tbody>

                @forelse (myWorld()->users as $user)
                @php
                    $price = $user->costBreacks->where('status', '!=', 2)->sum('price');
                @endphp
                    <tr class="p-2">
                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                        <td class="p-3 my-f-10 my-font-IYM co-sa-2"><span class=" co-sa-1 rounded-1 px-2 py-1">{{$user->name}}</span></td>
                        <td class="p-3 my-f-11 my-font-IYM co-sa-2 text-end" dir="rtl" style="overflow-wrap: break-word;max-width: 500px">{{number_price($price) }} <x-to></x-to>
                            <br>
                            <br>
                            @if ($user->id == auth()->user()->id)
                            @if (intval($price) > 0)
                                <button type="button" class="btn-sa-vl btn-lg mx-2" @click="open_page_pay_debt_cost('{{intval($price).'0'}}')"> <i class="bi bi-bank my-f-13-i" style="position: relative;top:2px"></i> پرداخت  </button>


                            @else
                                <span class="p-1 n-s bg-sa-4 rounded-1 mt-3 bo-sa-1 text-decoration-none"> <i class="bi bi-check"></i> بدون بدهی </span>

                            @endif
                        @else
                            <span class="p-1 n-s rounded-1 mt-3 bo-sa-1 text-decoration-none"> <i class="bi bi-x"></i>  غیر فعال </span>
                        @endif

                        </td>
                        <td class="p-3 my-f-11 my-font-IYM co-sa-2 text-end" dir="rtl" style="overflow-wrap: break-word;max-width: 500px">{{number_price($user->total_debt) }} <x-to></x-to>
                            <br>
                            <br>

                            @if (myWorld()->link_pay != null)

                                @if ($user->id == auth()->user()->id)
                                    @if (intval($user->total_debt) > 0)

                                        @if (isLink(myWorld()->link_pay))
                                            <button type="button" class=" mt-3 btn-sa-vl btn-lg mx-2" @click="open_page_pay_debt('{{intval($user->total_debt)}}')"> <i class="bi bi-bank my-f-13-i" style="position: relative;top:2px"></i> پرداخت  </button>
                                        @else

                                            <button type="button" class="btn-sa-h btn-lg mx-2" @click="open_page_pay_bill('{{intval($user->total_debt)}}', `بدهی های گذشته یا دستی`, '{{myWorld()->link_pay}}')"> <i class="bi bi-receipt my-f-13-i" style="position: relative;top:2px"></i> قبض پرداخت  </button>
                                        @endif
                                        <button type="button" class="btn-sa-l btn-lg mx-2" @click="open_page_pk_pay()"> <i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i>پرداخت کردم</button>


                                    @else
                                        <span class="p-1 n-s bg-sa-4 mt-3  rounded-1 bo-sa-1 text-decoration-none"> <i class="bi bi-check"></i> بدون بدهی </span>

                                    @endif
                                @else
                                    <span class="p-1 n-s rounded-1 mt-3  bo-sa-1 text-decoration-none"> <i class="bi bi-x"></i>  غیر فعال </span>
                                @endif

                            @else

                                <span class="my-font-IYL my-f-10 bg-sa-1 p-1 rounded-1 shadow co-sa-3"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> عدم وجود لینک  </span>


                            @endif

                            <br> <br>


                        </td>
                        @if (is_acco())
                            <td>

                                @if ($user->total_debt > 0)

                                <a href="{{route('panel.debt.admin.clear', ['id' => $user->id])}}" class="btn-sa-vl m-1"> <i class="bi bi-0-circle"></i>  صفر کردن </a>
                                <button @click="open_clear_debt('{{$user->id}}')" class="btn-sa-vvl m-1"> <i class="bi bi-dash-lg"></i>  کسر کردن بدهی </button>
                                @endif
                                <button @click="open_up_debt('{{$user->id}}')" class="btn-sa-h m-1"> <i class="bi bi-plus-lg"></i>  اضافه کردن بدهی </button>

                            </td>
                        @endif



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
                        @if(is_acco())
                            <td></td>
                        @endif

                    </tr>
                @endforelse
            </tbody>

        </table>
    </x-base-page-one>
</x-base>


<x-page-alert>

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
    @if (is_acco())
        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-12 mb-0 pb-0 mb-2 text-center co-sa-1">اضافه کردن بدهی</p>
            <hr>

                <div>
                    <div class="me-1">
                        <label for="title_cost_public" class="label-sa">میزان بدهی</label>
                        <input  type="text" onkeyup="separateNum(this.value,this);"   class="input-sa my-f-13-i" v-model="p_debt" placeholder="500.000" id="title_cost_public">
                    </div>
                </div>


                <button type="button" @click="edit_debt('up')" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>
        <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-4">

            <p class="my-font-IYM my-f-12 mb-0 pb-0 mb-2 text-center co-sa-1">کسر بدهی</p>
            <hr>

                <div>
                    <div class="me-1">
                        <label for="title_cost_public" class="label-sa">میزان پرداختی</label>
                        <input type="text" onkeyup="separateNum(this.value,this);" v-model="c_debt" class="input-sa my-f-13-i" placeholder="500.000" id="title_cost_public">
                    </div>
                </div>


                <button type="submit" @click="edit_debt('down')" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>
    @endif
        <div class="new-cost-public-page-3 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اخطار


                <x-play url="https://www.aparat.com/v/eyux2sr?startTime=222"></x-play>

            </p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYM my-f-12" style="color: rgb(255, 0, 0)" dir="rtl" ><i class="bi bi-exclamation-circle mx-1 my-f-15-i"></i>لطفا موارد زیر را با دقت بخوانید سپس اقدام به پرداخت کنید</p>
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>بعد از وارد وارد کردن نام و شماره خود حتما در بخش توضیحات بنوسید "بابت هزینه بدهی دسته جمعی بوده است"</p>
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>نام خود را حتما همان نام وارد شده در دیجیتال آپارتمان وارد کنید</p>
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>شماره خود را حتما همان شماره وارد شده در دیجیتال آپارتمان وارد کنید</p>
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>درصورت پرداخت موفق و پیام کسر از حساب ارسال شده لطفا روی دکمه پرداخت شد هزینه مربوطه کلیک کنید تا مدیریت حسابداری یا مدیریت اصلی پرداخت شما را برسی و سپس تایید کند</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                <a target="_block" :href="'{{myWorld()->link_pay}}?amount='+price_debt+0" class="btn-sa-vvl text-decoration-none"> <i class="bi bi-cash"></i>  پرداخت </a>         </div>

        </div>
        <div class="new-cost-public-page-13 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>درصورت موفق بودن پرداخت فقط این پیفام را تایید کنید در غیر این صورت مدیریت پرداختی شما را رد خواهد کرد پس از پرداخت موفق اطمینان حاصل نمایید</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vl btn-lg mx-2" @click="op_pay_request">مطعنم پرداخت  شده<i class="bi bi-check-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </div>

        </div>
        <div class="new-cost-public-page-4 shadow bo-sa-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
            <hr>
            <div class=" p-1" style="max-height: 350px;">
                <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>برای پرداخت هزینه های باید به بخش هزینه ها بروید و از همان بخش پرداخت ها را انجام دهید</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </div>

        </div>

    @if (is_acco())
        <div class="new-cost-public-page-5 page-open bg-white rounded-2 p-2 z-3">

            <p class="my-font-IYM my-f-13 py-2 mb-0 text-center co-sa-1">نمایش درخواست برسی پرداختی های ساختمان

                <x-play url="https://digiaparteman.ir/help/%D8%A8%D8%AF%D9%87%DB%8C-%D9%87%D8%A7%DB%8C-%D8%AF%D8%B3%D8%AA%DB%8C"></x-play>


            </p>
            <hr>
            <div  class=" p-1 overflow-y-scroll" style="max-height: 100%;height: 350px;min-height: auto">
                @forelse ($payments as $pay)
                <div class="w-100 p-2 my-2 bo-sa-1 rounded-1">
                    <div @click="open_bill_desc('{{$pay->id}}')" class="d-flex justify-content-between align-items-center my-pointer">
                        <div>

                            <i class="bi bi-arrow-down-up p-1 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                        </div>
                        <div>

                            <span class="p-1 bg-sa-6 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 ">{{$pay->user->name}}</span>
                            <span class="p-1 bg-sa-4 rounded-1 my-font-IYM my-f-9 co-sa-1 mx-1 ">{{dateFa($pay->created_at)}}</span>
                            <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
                        </div>
                    </div>
                    <div dir="rtl" style="display: none" id="bill_desc_menu_{{$pay->id}}">
                        <div class="mt-3 d-flex">
                            <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                                توضیحات:
                            </p>
                            <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                                {{$pay->desc}}
                            </p>
                        </div>
                        <p class="my-font-IYM my-f-12 co-sa-5" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>ابتدا میزان پرداختی را در پنل زرین پال خود برسی کنید سپس پس از اطمینان از پرداخت موفق میزان پرداختی را در همین  بدهی ها کسر کنید یا در صورت کامل پرداخت شده میزان بدهی دستی را صفر یا هزینه کاربر مورد نظر را تغییر دهید </p>
                        <a class="btn-sa-vl" href="{{route('panel.debt.admin.check', ['id' => $pay->id])}}"> <i class="bi bi-check2-all my-f-13-i" style="position: relative;top:2px"></i> برسی شد</a>
                    </div>
                </div>
                    @empty
                            <x-none-data></x-none-data>
                    @endforelse



            </div>

            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

        </div>
    @endif
    <div class="new-cost-public-page-22 shadow bo-sa-1 page-open page-open-sm bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">قبض پرداخت شما</p>
        <hr>
        <div class=" p-1">
            <div class="d-flex justify-content-center align-items-center ">
                <div class="bg-sa-4 rounded-2 shadow my-2 p-3 ">

                    <i class="bi bi-receipt co-sa-1" style="font-size: 35px"></i>
                </div>
            </div>
            <div>

                @if (checkNumberCart(myWorld()->link_pay))
                    <div class="d-flex justify-content-between align-items-center p-2 my-3 bg-sa-6 rounded-1">

                        <span class="my-f-11 co-sa-1 my-font-IYL">@{{price_cart}}</span>
                        <span class="my-f-12 co-sa-1 my-font-IYM">اطلاعات کارت</span>

                    </div>

                @else
                    <div class="d-flex justify-content-end align-items-center p-2 my-3 bg-sa-6 rounded-1" dir="rtl">

                        <span class="my-f-11 co-sa-1 my-font-IYM">لینک و شماره کارت وارد نشده درصورت نداشتن اطلاعات پرداخت با حسابدار یا مدیر اصلی در ارتباط باشید.</span>

                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center p-2 my-3 bg-sa-6 rounded-1">

                    <span class="my-f-11 co-sa-1 my-font-IYL">@{{title_pay}}</span>
                    <span class="my-f-12 co-sa-1 my-font-IYM">عنوان هزینه</span>

                </div>

                <div class="d-flex justify-content-between align-items-center p-2 my-3 bg-sa-6 rounded-1">

                    <span class="my-f-11 co-sa-1 my-font-IYL"> <x-to></x-to> @{{number_price(price_pay)}}</span>
                    <span class="my-f-12 co-sa-1 my-font-IYM">میزان هزینه</span>

                </div>

            </div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_one_to_private">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

</x-page-alert>

<x-show-msg></x-show-msg>

@endsection




@extends('panel.page')

@section('index')

<x-base>

        <x-title-page url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D9%BE%D8%B4%D8%AA%DB%8C%D8%A8%D8%A7%D9%86%DB%8C-%D8%AF%D8%A7%D8%AE%D9%84-%D9%BE%D9%86%D9%84-%D9%88-%D8%A8%D8%AE%D8%B4-%D8%A2%D9%85%D9%88%D8%B2%D8%B4-%D9%87%D8%A7" title="بستر های پشتیبانی" desc="نمایش تمامی بستر های پشتیبانی من" icon="bi-headset"></x-title-page>
        <x-btn-page>
            <span @click="open_new_tiket" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-plus-lg mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >ایجاد بستر</button>
            </span>
            @if (is_acco())
                @if (!checkRequestZarin())

                    <span @click="open_new_link_pay" class="w-100 my-1 w-100 bo-sa-1 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                        <i class="bi bi-credit-card-2-front mx-2 co-sa-1  my-f-15"></i>
                        <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >درخواست دریافت لینک پرداخت</button>
                    </span>

                @else

                    <span @click="open_new_link_pay" class="w-100 my-1 w-100 bo-sa-1 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                        <i class="bi bi-eye mx-2 co-sa-1  my-f-15"></i>
                        <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >نمایش درخواست لینک</button>
                    </span>

                @endif
            @endif
            <span @click="open_chat_ai_help" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
                <i class="bi bi-robot mx-2 co-sa-1  my-f-15"></i>
                <button  class="text-decoration-none my-font-IYL my-f-13  co-sa-1" >هوش مصنوعی پشتیبان</button>
            </span>
        </x-btn-page>
        <x-base-search>
            <x-form-search name="search_global" placeholder=" موضوع پشتیبانی..." route="{{route('panel.help.index')}}"></x-form-search>
        </x-base-search>
        <x-base-page>
            <x-slot:page>
                {{$tikets->links('pagination::simple-bootstrap-5')}}
            </x-slot:page>
            <table dir="rtl" class="table table-hover mt-2">
            <thead style="background-color: rgb(165, 165, 165)">
                <tr >
                    <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                    <th class="my-font-IYL my-f-12 co-sa-1">موضوع</th>
                    <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
                    <th class="my-font-IYL my-f-12 co-sa-1">وضعیت</th>
                    <th class="my-font-IYL my-f-12 co-sa-1">اخرین پیام</th>
                    <th class="my-font-IYL my-f-12 co-sa-1">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tikets as $tiket)
                    <tr>
                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                        <th class="my-f-10 my-font-IYL co-sa-2" scope="row">{{$tiket->title}}</th>
                        <td class="my-f-11 my-font-IYL co-sa-2">{{dateFa($tiket->created_at)}}</td>
                        <td dir="rtl" class="my-f-11  my-font-IYL co-sa-2">{!!($tiket->status == 'فعال') ? '<span class="bg-sa-6 p-1 rounded-1 my-f-10 my-font-IYL">فعال</span>' : '<span class="bg-sa-7 p-1 rounded-1 my-f-10 my-font-IYL">غیر فعال</span>'!!}</td>
                        @if (App\Models\CommentTiket::where('tiket_id', $tiket->id)->latest('id')->count() == 0)

                            <td class=" my-font-IYL co-sa-2 my-f-12-i my-pointer">بدون پیام</td>

                        @elseif ((App\Models\CommentTiket::where('tiket_id', $tiket->id)->latest('id')->first())->from == 'admin')

                            <td class=" my-font-IYL co-sa-2 my-f-12-i my-pointer">پیام کارشناس</td>

                        @else

                            <td class=" my-font-IYL co-sa-2 my-f-12-i my-pointer">پیام کاربر</td>

                        @endif
                        <td class="my-f-11 my-font-IYL co-sa-2">
                            @if ($tiket->status == 'فعال')
                                <button @click="open_page_close('{{$tiket->id}}')" class="btn-sa-h"> <i class="bi bi-x-lg"></i> بستن بستر</button>
                            @else
                                <span class="my-f-11 my-font-IYL co-sa-1 bo-sa-1 bg-sa-7 p-1 rounded-1">بسته شده</span>
                            @endif
                            <a class="btn-sa-vl mx-2 n-s text-decoration-none" href="{{route('panel.help.chat', ['id' => $tiket->id])}}"> <i class="bi bi-chat-dots"></i> صفحه گفتوگو</a>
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
                        <td></td>

                    </tr>
                @endforelse
            </tbody>


            </table>
        </x-base-page>



    </x-base>
<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-12 mb-3 pb-0 text-center co-sa-1">ایجاد بستر جدید
            <x-play url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D9%BE%D8%B4%D8%AA%DB%8C%D8%A8%D8%A7%D9%86%DB%8C-%D8%AF%D8%A7%D8%AE%D9%84-%D9%BE%D9%86%D9%84-%D9%88-%D8%A8%D8%AE%D8%B4-%D8%A2%D9%85%D9%88%D8%B2%D8%B4-%D9%87%D8%A7"></x-play>

        </p>
        <hr>


        <form action="{{route('panel.help.new.tiket')}}" method="POST">
            @csrf
            <div>
                <div class="me-1">
                    <label for="title_cost_public" class="label-sa">موضوع درخواست پشتیبانی</label>
                    <input type="text" name="title" value="{{old('title')}}" class="input-sa my-f-13-i" placeholder="مشکل در بخش..." id="title_cost_public">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>
        </form>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">بستن بستر پشتیبانی</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> ایا از بستن این بستر اطمینان دارید؟</p>
            <form action="{{route('panel.help.close')}}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="id_comment">
                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    @if (is_acco())
        @if (!checkRequestZarin())

            <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-4">

                <p class="my-font-IYM my-f-12 mb-3 pb-0 text-center co-sa-1">درخواست لینک پرداختی شخصی زرین پال</p>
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

                <br>
                <div @click="open_user_list" class="p-1 bg-sa-1 rounded-1 mb-1 d-flex my-pointer justify-content-between align-items-center">
                    <span class="bg-sa-4 p-1 rounded-1 co-sa-1 my-f-9 "><i class="bi bi-arrow-down-up"></i></span>
                    <span class="my-f-11 my-font-IYM co-sa-3 n-s">راهنمای ارسال مدارک</span>
                </div>
                <div id="list_user" style=";height: 150px!important;max-height: 150px!important" class="w-100  list-profile overflow-y-scroll bo-sa-1 rounded-2" >
                    <div dir="rtl" class="mb-3 p-2">
                        <div class="my-f-10 my-font-IYL co-sa-1"> نمونه تصویر قابل قبول زرین پال <a href="{{route('panel.sample.excel', ['name' => 'sampel_zarinpal.jpg'])}}" class="btn-sa-vvl">  <i class="bi bi-file-earmark-image"></i> دانلود نمونه فایل   </a></div>
                        <div class="my-f-10 my-font-IYL co-sa-1 mt-3"> نمونه فایل برای ارسال زرین پال <a href="{{route('panel.sample.excel', ['name' => 'form.pdf'])}}" class="btn-sa-vvl">  <i class="bi bi-file-earmark-pdf"></i> دانلود نمونه فایل   </a></div>
                    </div>
                    <div dir="rtl" class="my-f-10 p-2 mt-2 my-font-IYL co-sa-1">1 - در بخش اول تصویر کارت ملی که قصد ساخت اکانت را دارد آپلود کنید</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">2 - در بخش دوم فایل برای ارسال زرین پال را دانلود کنید یا کاملا مشابه فایل روی برگه A4 دستی بنویسید و دقیقا مانند تصویر قابل قبول زرین پال که نمونه تصویر هم در همین بخش موجود است ارسال نمایید</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">3 -در بخش سوم باید کد شبای که قصد تسویه حساب و ارسال داخل ان را دارید وارد کنید و باید حتما به نام کارت ملی ارسال شده باشد</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">4 - پس از ثبت درخواست در اولین فرصت در زمان ساعت کاری همکاران ما با شما تماس خواهند گرفت برای هماهنگی های ساخت اکانت زرین پال</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">5 - تمامی مدارک باید به نام شماره باشد که با ان وارد شده اید در غیر این صورت مدارک شما از طرف زرین پال رد خواهد شد</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">6 - اگر تمامی مدارک بدون مشکل باشد و زرین پال کمتر از 48 ساعت کاری لینک پرداختی شخصی شما آماده می شود</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">7 - آدرس محل سکونت باید با شماره تلفن و کد پستی کاملا مطابقت داشته باشد در غیر این صورت توسط زرین پال رد خواهد شد</div>
                    <div dir="rtl" class="my-f-10 p-2 text-js text-ju mt-2 my-font-IYL co-sa-1">7 - با استفاده از <a href="https://gnaf2.post.ir/#5/31.77/54.82" class="p-1 bg-sa-4 rounded-1" target="_block">سایت رسمی پست</a> میتواند با وارد کردن مقادیر به راحتی کد پستی محل دقیق خود را پیدا کنید</div>
                </div>

                <form class="upload-form" action="{{route('panel.help.new.zarin')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="d-flex justify-content-center align-items-center">
                        <div class="mx-2">
                            <x-file-input name="img_cart" class="mx-2" title="برای آپلود کارت ملی کلیک کنید یا تصویر را در این قسمت رها کنید"></x-file-input>
                            @error('img_cart')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>

                        <div class="mx-2">
                            <x-file-input name="img_form" class="mx-2" title="برای آپلود فورم زرین پال کلیک کنید یا تصویر را در این قسمت رها کنید"></x-file-input>
                            @error('img_form')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="me-1">
                            <label for="title_cost_public" class="label-sa">کد شبا کارت بانکی</label>
                            <input type="text" name="shaba" value="{{old('shaba')}}" class="input-sa my-f-13-i" placeholder="مشکل در بخش..." id="title_cost_public">
                            @error('shaba')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="me-1">
                                <label for="title_cost_public" class="label-sa">شماره ثابت با کد شهر</label>
                                <input type="text" name="phone" value="{{old('phone')}}" class="input-sa my-f-13-i" placeholder="021*******" id="title_cost_public">
                                @error('phone')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                            <div class="me-1">
                                <label for="title_cost_public" class="label-sa">کد پستی</label>
                                <input type="text" name="post" value="{{old('post')}}" class="input-sa my-f-13-i" placeholder="مشکل در بخش..." id="title_cost_public">
                                @error('post')
                                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="me-1">
                            <label for="title_cost_public" class="label-sa">آدرس محل سکونت</label>
                            <input type="text" name="home" value="{{old('home')}}" class="input-sa my-f-13-i" placeholder="مشکل در بخش..." id="title_cost_public">
                            @error('home')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </div>
                </form>

            </div>

        @else


            <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

                <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">جزئیات درخواست

                    <x-play url="https://www.aparat.com/dashboard/videostat/ywdg664"></x-play>

                </p>
                <hr>
                <div class=" p-1" style="max-height: 350px;">
                    <p class="my-font-IYM my-f-13 co-sa-1 mt-2" dir="rtl" >توضیحات درخواست:</p>
                    <p class="my-font-IYL my-f-11 co-sa-1" dir="rtl" >
                        @if ($user->body)

                            {{$user->body}}

                        @else

                            <x-none-data></x-none-data>

                        @endif
                    </p>
                    <div class="p-3 bo-sa-1 rounded-1 mt-2">
                        <p class="my-font-IYM my-f-11 co-sa-1" dir="rtl" >وضعیت درخواست: <span class="p-1 rounded-1 co-sa-1 my-font-IYL bg-sa-4">{{$user->status}}</span></p>

                        <div class="progress mt-3 mb-3">
                            @if ($user->status == 'برسی دیجیتال آپارتمان')
                                <div class="progress-bar"  role="progressbar" style="width: 20%;background-color: #E38E49" aria-valuemax="100"></div>
                            @elseif ($user->status == 'برسی زرین پال')
                                <div class="progress-bar"  role="progressbar" style="width: 40%;background-color: #E38E49" aria-valuemax="100"></div>
                            @elseif ($user->status == 'رد شده توسط دیجیتال آپارتمان')
                                <div class="progress-bar"  role="progressbar" style="width: 60%;background-color: #E38E49" aria-valuemax="100"></div>
                            @elseif ($user->status == 'رد شدن توسط زرین پال')
                                <div class="progress-bar"  role="progressbar" style="width: 70%;background-color: #E38E49" aria-valuemax="100"></div>
                            @elseif ($user->status == 'تایید شدن اطلاعات')
                                <div class="progress-bar"  role="progressbar" style="width: 80%;background-color: #E38E49" aria-valuemax="100"></div>
                            @elseif ($user->status == 'دریافت لینک پرداخت')
                                <div class="progress-bar"  role="progressbar" style="width: 100%;background-color: #E38E49" aria-valuemax="100"></div>
                            @endif
                        </div>
                        @if ($user->status == 'رد شده توسط دیجیتال آپارتمان' || $user->status == 'رد شدن توسط زرین پال')
                            <a href="{{route('panel.help.zarin.reload')}}" type="button" class="btn-sa-h btn-lg mx-2" @click="cls_pages">درخواست مجدد <i class="bi bi-arrow-clockwise my-f-13-i" style="position: relative;top:2px"></i> </a>
                        @endif
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center my-3 p-1 rounded-1 bg-sa-4">
                            <p class="my-font-IYM  my-f-10 opacity-75 co-sa-1" dir="rtl">{{$user->shaba}}</p>
                            <p class="my-font-IYM my-f-13 co-sa-1" dir="rtl">شبا حساب بانکی</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center my-3 p-1 rounded-1 bg-sa-4">
                            <p class="my-font-IYM  my-f-10 opacity-75 co-sa-1" dir="rtl">{{$user->home}}</p>
                            <p class="my-font-IYB my-f-13 co-sa-1" dir="rtl">آدرس</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center my-3 p-1 rounded-1 bg-sa-4">
                            <p class="my-font-IYM  my-f-10 co-sa-1 opacity-75" dir="rtl">{{$user->phone}}</p>
                            <p class="my-font-IYB my-f-13 co-sa-1" dir="rtl">تلفن ثابت</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center my-3 p-1 rounded-1 bg-sa-4">
                            <p class="my-font-IYM opacity-75 my-f-10 co-sa-1" dir="rtl">{{$user->post}}</p>
                            <p class="my-font-IYB  my-f-13 co-sa-1" dir="rtl">کد پستی</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

                </div>
            </div>

        @endif
    @endif

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">چت با هوش مصنوعی دیجیتال آپارتمان برای پشتیبانی
            <x-play url="https://digiaparteman.ir/help/%D8%A2%D9%BE%D8%AF%DB%8C%D8%AA-%D9%86%D8%B3%D8%AE%D9%87-0.2.5-%D9%86%D8%B1%D9%85-%D8%A7%D9%81%D8%B2%D8%A7%D8%B1-%D8%AF%DB%8C%D8%AC%DB%8C%D8%AA%D8%A7%D9%84-%D8%A2%D9%BE%D8%A7%D8%B1%D8%AA%D9%85%D8%A7%D9%86"></x-play>
        </p>
        <hr>
        <div class=" p-1" >
            <div>

                <div class="chat-msg-ai overflow-y-scroll p-2" style="max-height: 350px;height: 350px;">

                    <div class="d-flex justify-content-start">
                        <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2">
                            <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">
                                سلام من کارشناس پشتیبان هوش مصنوعی دیجیتال آپارتمان هستم هر سوال در رابطه با پشتیبانی پنل خودتون دارید من آماده پاسخ گویی هستم.
                            </p>
                        </div>
                    </div>


                </div>
                <div class=" p-2 send-msg-ai d-flex justify-content-between align-items-center" v-if="status_ai">
                    <span class="mx-1" ><i @click="send_new_chat_ai_help" class="bi bi-send co-sa-1 my-f-20 w-100 my-pointer"></i></span>
                    <span class="flex-grow-1 mx-1">
                        <input type="text" class="input-sa" v-model="msg_ai" placeholder="هر سوالی راجب نرم افزار دیجیتال آپارتمان دارید بپرسید...">
                    </span>

                </div>

                <div class=" p-2 send-msg-ai " v-else>
                    <div class="typing-indicator d-flex justify-content-center align-items-center">
                        <div class="dots">
                          <div class="dot"></div>
                          <div class="dot"></div>
                          <div class="dot"></div>
                        </div>
                        <div class="my-f-10 co-sa-1 my-font-IYL">

                            در حال پاسخ هوش مصنوعی (لطفا صفحه را مجدد بارگذاری نکنید)
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</x-page-alert>

<x-show-msg></x-show-msg>

@endsection

<div class="page-report shadow page-open bg-white rounded-2 p-2">
    <p class="my-font-IYM my-f-13 my-3 mt-0 pb-0 text-center co-sa-1">گزارش گیری بین دو تاریخ

                    <x-play url="https://digiaparteman.ir/help/%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7%DB%8C-%D8%B9%D9%85%D9%88%D9%85%DB%8C-%D9%88-%D8%AE%D8%B5%D9%88%D8%B5%DB%8C-%D9%88-%D9%BE%D8%B1%D8%AF%D8%A7%D8%AE%D8%AA%DB%8C-%D9%87%D8%A7"></x-play>


    </p>
    <hr>
    <div dir="rtl" class="d-flex justify-content-between align-content-center">
        <div class="mb-3 mx-1">
            <label for="date_report_s" class="label-sa">شروع تاریخ گزارش</label>
            <input type="text" class="input-sa my-f-13-i" id="date_report_s">
        </div>
        <div class="mb-3 mx-1">
            <label for="date_report_e" class="label-sa"> پایان تاریخ گزارش</label>
            <input type="text" class="input-sa my-f-13-i" id="date_report_e">
        </div>
    </div>
    <div class=" p-1" style="max-height: 350px;">
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vl btn-lg mx-2" {{$click}}> برسی <i class="bi bi-binoculars my-f-13-i" style="position: relative;top:2px"></i> </button>
    </div>
</div>

<div class="page-report-show shadow page-open bg-white rounded-2 p-2">
    <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اطلاعات دریافت شده
        <x-play url="https://digiaparteman.ir/help/%D9%87%D8%B2%DB%8C%D9%86%D9%87-%D9%87%D8%A7%DB%8C-%D8%B9%D9%85%D9%88%D9%85%DB%8C-%D9%88-%D8%AE%D8%B5%D9%88%D8%B5%DB%8C-%D9%88-%D9%BE%D8%B1%D8%AF%D8%A7%D8%AE%D8%AA%DB%8C-%D9%87%D8%A7"></x-play>

    </p>
    <hr>
    @if (isset($valAI))
        <div class="d-flex justify-content-end align-items-center">
            <button type="button" title="تحلیل و پرسش و پاسخ هزینه های گزارش گرفته شده با هوش مصنوعی" class="btn-sa-h btn-lg mx-1 mt-2" @click="open_page_ai">هوش‌یار <i class="bi bi-stars my-f-15-i" style="position: relative;top:2px"></i> </button>
        </div>
    @endif

    <div style="max-height: 250px;" class="overflow-y-scroll">
        {{$body}}
    </div>

    <div class=" p-1" style="max-height: 350px;" class="d-flex flex-warp">
        <button type="button" class="btn-sa-vvl btn-lg mx-1" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        {{$btn_chart}}
        <form action="{{$route_excel}}" class="d-inline-block" method="post">
            @csrf
            <input type="hidden" name="data" :value="JSON.stringify(data_reports)">
            <button type="submit" class="btn-sa-l btn-lg mx-1"> Excel خروجی  <i class="bi bi-file-earmark-excel my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>
        {{$btn_pdf}}
        {{-- <button type="button" class="btn-sa-h btn-lg mx-1" @click="cls_pages"> PDF خروجی  <i class="bi bi-file-earmark-pdf my-f-13-i" style="position: relative;top:2px"></i> </button> --}}
    </div>
</div>

<div class="page-error-report shadow bo-sa-1 page-open bg-white rounded-2 p-2">

    <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اخطار</p>
    <hr>
    <div class=" p-1" style="max-height: 350px;">
        <p class="my-font-IYM my-f-12" style="color: rgb(238, 0, 0)" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>برای گزارش اماری فقط مجاز به انتخاب یک ماه هستید بیتشر از سی روز امکان برسی به صورت نموداری نمی باشد.</p>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

</div>

<div class="excel-ok shadow bo-sa-1 page-open bg-white rounded-2 p-2">

    <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">خروجی اکسل</p>
    <hr>
    <div class=" p-1" style="max-height: 350px;">
        <p class="my-font-IYM my-f-12" style="color: rgb(0, 153, 8)" dir="rtl" ><i class="bi bi-exclamation-circle mt-2 mx-1 my-f-15-i"></i>فایل اکسل شما با نام report.xlsx آماده است، لطفا برای برسی به پوشه دنلود های دستگاه خود مراجعه کنید</p>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن<i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

</div>

@if(isset($valAI))
    <div class="page-ai-for-report page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">تحلیل داده های گزارش شده
            <x-play url="https://digiaparteman.ir/help/%D8%A2%D9%BE%D8%AF%DB%8C%D8%AA-%D9%86%D8%B3%D8%AE%D9%87-0.3.3-%D9%86%D8%B1%D9%85-%D8%A7%D9%81%D8%B2%D8%A7%D8%B1-%D8%AF%DB%8C%D8%AC%DB%8C%D8%AA%D8%A7%D9%84-%D8%A2%D9%BE%D8%A7%D8%B1%D8%AA%D9%85%D8%A7%D9%86"></x-play>
        </p>
        <hr>
        <div class=" p-1" >
            <div>

                <div class="chat-msg-ai overflow-y-scroll p-2" style="max-height: 350px;height: 350px;">

                    <div class="d-flex justify-content-start">
                        <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2">
                            <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">
                                با توجه به داده های گزارش گرفته شده هر سوالی که دارید میتواند بپرسید و پاسخ آن را دریافت کنید. هر مدیر ساختمان در روز فقط 5 سوال در روز میتواند بپرسید
                            </p>
                        </div>
                    </div>

                </div>



                <div class=" p-2 send-msg-ai d-flex justify-content-between align-items-center" v-if="status_ai">
                    <span class="mx-1" ><i @click="send_new_chat_ai_help_for_panel" class="bi bi-send co-sa-1 my-f-20 w-100 my-pointer"></i></span>
                    <span class="flex-grow-1 mx-1">
                        <input type="text" class="input-sa" v-model="msg_ai" placeholder="هر سوالی راجب داده های گزارش گرفته شده دارید بپرسید...">
                        {{$valAI}}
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
@endif

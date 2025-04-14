<div class="page-report shadow page-open bg-white rounded-2 p-2">
    <p class="my-font-IYM my-f-13 my-3 mt-0 pb-0 text-center co-sa-1">گزارش گیری بین دو تاریخ</p>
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
    <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اطلاعات دریافت شده</p>
    <hr>

    <div style="max-height: 400px;" class="overflow-y-scroll">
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



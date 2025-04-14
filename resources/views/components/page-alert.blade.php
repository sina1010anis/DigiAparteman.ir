<div class="w-100 h-100 box-hiden" @click="cls_pages"></div>
<div class="new-cost-public">
    <div class="page-get-load page-open page-open-sm bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال دریافت اطلاعات</div>
            <div class="loader my-4"></div>
        </div>
    </div>

    <div class="page-load-pro page-open bg-white page-open-sm rounded-2 p-2 " style="z-index: 25">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال انجام عملیات</div>
            <div class="loader my-4"></div>
        </div>
    </div>

    <div class="page-error page-open bg-white rounded-2 p-2  page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1" >خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> عملیات با خطا مواجه شده است</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="page-none-data page-open bg-white rounded-2 p-2  page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">خطا در دریافت اطلاعات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <div class="d-flex justify-content-center align-items-center">
                <x-none-data></x-none-data>
            </div>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="page-error-price page-open bg-white rounded-2 p-2 page-open-sm shadow-error">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i>میران وارد شده برای کسر کردن از میزان بدهی کاربر بیشتر است </p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div class="page-ok page-open bg-white rounded-2 p-2 page-open-sm shadow-ok">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">عملیات موفقیت امیز </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: green"><i class="bi bi-check2-circle mx-1 my-f-15-i"></i> عملیات حذف داده با موفقیت انجام شد</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
    <div class="page-ok-edit page-open bg-white rounded-2 p-2 page-open-sm shadow-ok">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">عملیات موفقیت امیز </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: green"><i class="bi bi-check2-circle mx-1 my-f-15-i"></i> عملیات ویرایش داده با موفقیت انجام شد</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
    <div class="page-ok-new page-open bg-white rounded-2 p-2 page-open-sm shadow-ok">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">عملیات موفقیت امیز </p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: green"><i class="bi bi-check2-circle mx-1 my-f-15-i"></i> عملیات ایجاد داده با موفقیت انجام شد.</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
    {{$slot}}
</div>

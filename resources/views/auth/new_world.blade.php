@extends('new_world.page')

@section('index')


<div class=" d-flex justify-content-center align-items-center" style="position: fixed;width: 100%;">

    <img src="/lct.png"style="height: 60px;" alt="Logo">
</div>
<div style="height: 100vh;width: 100wh" class="d-flex justify-content-center flex-column align-items-center " style="z-index: 2!important">

    <div style="max-height: 100%;max-width: 97%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="page-install-1 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/hello.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h4 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center">به نرم افزار دیجیتال آپارتمان خوش آمدید.</h4>
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">مدیریت ساختمان آسان‌تر از همیشه برای همه نیاز های شما با طعم بروز و مدرن</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                برای شروع فراید ثبت ساختمان خود لطفا دکمه زیر را کلیک کنید
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div class=" z-10">
            <button @click="page_install('2', '1')"  class="btn-sa-vl my-pointer"> <i class="bi bi-arrow-left"></i> شروع فرایند  </button>
        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 10%;background-color: #E38E49" aria-valuenow="10" aria-valuemin="10" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : خوش آمد گویی
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-2 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/name.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">انتخاب نام برای ساختمان شما</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                لطفا از انتخاب نام های طولانی بپرهیزیذ و بهترین نام، همان نام ساختمان فعلی می باشد
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div>
            <div class="mb-3">
                <label for="name_world"  class="label-sa">تایپ نام ساختمان</label>
                <input type="text" style="background-color: rgba(0,0,0,0)" v-model="new_name_world" placeholder="ساختمان آریا" class="input-sa my-f-13-i" id="name_world">
                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">@{{error_name_world}}</p>
            </div>

        </div>

        <div class=" z-10">
            <button @click="page_install_2('3', '2')" class="btn-sa-vl mx-1 my-pointer"> <i class="bi bi-arrow-left"></i> مرحله بعدی  </button>
            <button @click="page_install('1', '2')"  class="btn-sa-h mx-1 my-pointer"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>
        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 20%;background-color: #E38E49" aria-valuenow="20" aria-valuemin="20" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : انتخاب نام ساختمان
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-3 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/pay.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">توضیحات پرداختی های ساکنین</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                پرداخت ها از طریق لینک پرداخت زیرن پال انجام می شود و تمام پرداختی ها از طریق پنل زرین پال قابل پیگیری است در صورتی که برای ساختمان خود مدیر حسبابدار ندارید در این نرم افزار میتواند یک حسابدار برای ساختمان خودتان انتخاب کنید و یا لینک پرداخت زرین پال خود را قرار دهید تا تمامی پرداختی ها به حساب زرین پال واریز خواهد شد
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div class=" z-10">
            <button @click="page_install('4', '3')" class="btn-sa-vl mx-1 my-pointer"> <i class="bi bi-arrow-left"></i> مرحله بعدی  </button>
            <button @click="page_install('2', '3')"  class="btn-sa-h mx-1 my-pointer"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>
        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 30%;background-color: #E38E49" aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : نکته پرداخت
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-4 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/user.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">ایجاد ساکنین</h6>
        </div>
        <hr>

        <div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    برای ثبت نام شماره همراه کاربران کافی است و درصورت وارد کردن اطلاعات بیشتر زمان وارد شدن به پنل امکان وارد کرد اطلاعات بیشتر وجود دارد
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    درصورتی که کاربران شما زیاد هستند میتوانید این مرحله را نادید بگیرید و بعد از وارد شدن به پلن در بخش 'ساختمان من>نرم افزار/ساکنین/ساختمان' کاربران را با فایل اکسل به راحتی اضافه کنید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    رمز عبور کاربران همان شماره همراه است لطفا بعد از ثبت کردن حتما به ساکنین جهت تعویض رمز عبور اطلاع دهید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    بعد از ایجاد کاربر چه در همین بخش چه در پنل امکان وارد کردن اطلاعات با فایل اکسل وجود دارد برای راحتی شما.
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    نیاز به وارد کردن شماره همراه خود نیست شماره شما قبلا ثبت شده است
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    با دکمه <span  class="btn-sa-vvl mx-1 my-pointer  my-1" >   شماره جدید <i class="bi bi-plus-lg"></i> </span> میتوان شماره جدید ثبت کرد

                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    با دکمه             <span  class="btn-sa-vvl mx-1 my-pointer  my-1" >  کم کردن شماره <i class="bi bi-dash-lg"></i> </span>
                    ها را از آخر یکی یک کم کرد

                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    با دکمه                                 <span class="btn-sa-vvl mx-1 align-self-center"><i class="bi bi-trash3"></i></span>
                    میتوان هر یک از شماره ها را به طور دلخواه حذف کرد
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
        </div>

        <div v-if="user_mobiles.length > 0" class="bo-sa-1 p-2 rounded-2 overflow-y-scroll" style="max-height: 150px">

            <div class="">
                <div v-for="(user, index) in user_mobiles" :key="index" class="mb-3 d-flex align-items-center">
                    <button class="btn-sa-vvl mx-1 align-self-center" @click="delete_mobile_index(index)"><i class="bi bi-trash3"></i></button>
                    <span class="flex-grow-1">
                        <label :for="'mobile_world_'+index"  class="label-sa">شماره همراه</label>
                        <input type="text" style="background-color: rgba(0,0,0,0)" v-model="user_mobiles[index][0]" placeholder="وارد کردن شماره همراه" class="input-sa my-f-13-i" :id="'mobile_world_'+index">
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">@{{user_mobiles[index][1]}}</p>
                    </span>
                </div>
            </div>

        </div>
        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">@{{error_all_mobile}}</p>

        <div class=" z-10 mt-3">
            <button @click="page_install_3_null()" class="btn-sa-vl mx-1 my-pointer my-1"> <i class="bi bi-arrow-left"></i> مرحله بعدی  </button>
            <button @click="page_install('3', '4')"  class="btn-sa-h mx-1 my-pointer my-1"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>
            <button  class="btn-sa-vvl mx-1 my-pointer  my-1" @click="new_mobile_user">   شماره جدید <i class="bi bi-plus-lg"></i> </button>
            <button  class="btn-sa-vvl mx-1 my-pointer  my-1" @click="delete_mobile_user">  کم کردن شماره <i class="bi bi-dash-lg"></i> </button>
        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 50%;background-color: #E38E49" aria-valuenow="50" aria-valuemin="50" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : وارد کردن ساکنین
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-5 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/gift.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">هدیه ما به شما (پلن آزمایشی)</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                بابت قدر دانی از شما پلن را به طور آزمایشی برای 5 روز برای شما فعال خواهم کرد (اگر با شماره کاملا جدید وارد شوید پلن هدیه شما 20 روزه می شود)
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div class=" z-10">
            <button @click="page_install('6', '5')" class="btn-sa-vl mx-1 my-pointer"> <i class="bi bi-arrow-left"></i> مرحله بعدی  </button>
            <button @click="page_install('4', '5')"  class="btn-sa-h mx-1 my-pointer"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>
        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 70%;background-color: #E38E49" aria-valuenow="70" aria-valuemin="70" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : هدیه ما به شما
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-6 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/ft.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">ویژگی ها نرم افزار</h6>
        </div>
        <hr>

        <div class="overflow-y-scroll" style="max-height: 300px">
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                در کنار زیبای و مدرن بودن امکانات بسیار حرفه ای و کاملی برای شما قرار داده ایم تا از مصرف بی رویه کاغذ و حتی استفاده از نرم افزار های مختفلف دور بمانید و در یک نرم افزار یکپارچه همه کارهای رزومره خود را انجام دهید حتی امور خارج از ساختمان
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                نمایش بدهی های هزینه ها توسط ساکنین به صورت نموداری
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                تقسیم بندی بدهی دستی وارد شده و بدهی های هزینه برای مدیریت بهتر
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                نمایش یکپارچه بدهی ها برای هر کاربر
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                در هر زمان بخش های مختلفی وجود دارند که میتواند گزارش های کاملی بگیرید و به صورت نموداری انها را برسی کنید و به راحتی PDF و به صورت Execl خروجی بگیرید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                بخش های مانند قوانین و اطلاعیه ها را به راحتی میتواند چاپ کنید و به صورت سنتی اطلاع رسانی را انجام دهید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>

            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                اطلاع رسانی های با توجه به پلن انتخابی شما متفاوت است و میتواند با توجه به نیاز خود یک مورد را انتخاب کند و از طلاع رسانی استفاده کنید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                چاپ بدهی ها و هزینه های توسط همه کاربران
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                ساخت قانون شخصی برای ساختمان توسط مدیریت اصلی و چاپ ان به صورت PDF
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                مدیریت قبوض ساختمان با امکان آپلود تصویر قبض و رسید پرداختی قبض برای اطلاع رسانی به ساکنین
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                سیستم رای گیری پیشرفته برای درخواست ها، تغییر نقش ها، رزرو مشاعات و رویدادها مدیریت رای گیری توسط مدیریت اصلی یا مدیر رای گیری امکان پذیر است
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                اطلاعیه دو حالته داخل نرم افزار،  اطلاعیه فرایند ها یعنی هر کاربر هر عملی انجام دهد در بخش اطلاعیه فرایند ها ثبت می شود و در اختیار تمامی کاربران قرار میگیرد  برای جلو گیری از مسائل آینده می شود. اطلاعیه خصوصی ساختمان برای عموم دقیقا شبیه سازی شده اطلاعیه سنتی ساختمان است که در صورت ثبت هزینه یا ثبت رویداد یک اطلاعیه به کل کاربران نمایش داده خواهد شد و همچنین مدیریت اصلی میتواند اطلاعیه شخصی خود را هم ثبت کند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                بخش نظافت دارای دو بخش کلی می باشد یک بخش درخواست های متصدی یعنی فردی که متصدی نظافت است یا مدیریت نظافت است یا مدیریت اصلی است ممکن است درخواست های داشته باشد مه باید به ساکنین اطلاع بدهد مثل چه ساعتی زباله های خود را بیرون بگذارند یا ماشین های خود را داخل پارکینگ نشورند و... بخش دیگر درخواست های نظافتی است که قرار است در آینده انجام شود و به عنوان یک هزینه لحاظ شود و فقط جهت اطلاع رسانی ساکنین است
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                گفتوگو ساکنین، که ساکنین را دور میکند از پیام رسان ها و خیلی ساده داخل دیجیتال آپارتمان میتواند با بقیه ساکنین در ارتباط باشند و همچمین ارسال عکس برای هر پیام محیا شده است
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                پیام های مدیریت پیام های هستند که مدیریت باید حتما به همه ساکنین یا افراد خاصی پیام ارسال کند، و همچنین این امکان وجود دارد که مدیریت پیام های آماده بسازد و از آنها استفاده کند برای راحتی مدیریت محترم
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                بخش درخواست ها بخش های متفاوتی دارد مانند درخواست های هزینه، که ساکنین درخواست یک نوع هزینه دارد که میتواند از نوع عمومی یا خصوصی باشد
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                درخواست رای گیری نقش کاربران، این امکان وجود دارد که در صورتی که مدیریت بخشی مناسب نباشد درخواست رای گیری مجدد بدهند و مدیریت بعد از برسی تایید برای رای گیری ارسال کند یا رد کند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                درخواست رویداد برای ساختمان های که مشاعات خاصی مانند استخر. پارگینگ و... دارند مناسب است و ساکنین یک روز را مشخص میکنند و مدیریت پس از برسی یک رویداد ثبت خواهد کرد
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                با توجه به شعار نرم افزار یعنی برای همه نیاز های شما ما به این توجه کردیم که در صورتی که کاربرانی یادداشت های برای خود نیاز دارند یا قبوض خود را میخواهد در بستری ایمن قرار دهند میتواند از این بخش نرم افزار استفاده کنند یعنی بخش شخیص و کاملا شخصی و خصوصی نزد خود نگه دارند و حتی پس از اتمام اشتراک نرم افزار امکان دسترسی به این داده وجود دارد پس به راحتی میتواند از این بستر استفاده کنند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                بخش نگهبانی برای ساختمان های تجاری و ساختمان های که ورودی و خروجی مهم است بسیار کاربردی است و البته گفتی است این بخش فقط توسط مدیریت نگهبانی یا مدیریت اصلی قابل ویرایش است و مدیریت اصلی میتواند تصمیم بگیرد آیا این بخش برای کاربران عادی قابل نمایش باشد یا مخفی بماند که این بخش را میتوان در بخش منو مدیریت اصلی و مدیریت منو ها ویرایش ها لازم را انجام دهد
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                برای راحتی کاربران با استفاده از تاریخ شمسی میتواند کارهای خود را مدیریت کنند و حتی مدیریت اصلی روی تقوبم ممیتواند رویداد ها یا رزرو ساختمان خود را ثبت کند و خیلی دقیق نمایش دهد و کاربران میتواند از این تقویم به راحتی استفاده کنند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                در بخش نرم افزار/ساختمان/کاربران میتواند به راحتی پلن خود را ارتقا یا کاهش دهید و یا میتوانید کاربر جدید اضافه یا کم کنید در هر زمان از شبانه روز
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                نرم افزار دیجیتال آپارتمان برای راحتی کاربران و جلوگیری از مصرف بی رویه کاغذ به این فکر کرده است که بخشی برای اسناد ساختمان قرار دهد و دقیقا شبیه سازی شده زونکن های مختلف است و قابلیت جستوجو سریع و آپلود عکس را فراهم کرده است و حتی مدیریت اصلی میتواند تصمیم بگیرد آیا سند مورد نظر قابل نمایش برای کاربران عادی باشد یا مخفی بماند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                در هر زمان از شبانه روز شما میتواند از بخش ارتباط با ما و بخش پشتبانی با ما در ارتباط باشید و مشکلات خود را یا بگویید تا ما در سریعترین زمان ممکن پاسخ دهیم حتی درخواست ویژگی شخصی، انتقاد یا پیشنهادات خود را با ما در میان بگذارید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                در هر زمانی میتواند از محتوا آموزشی رایگان که در اختیار تمامی کاربران قرار دادیم استفاده کنید تا بهتر از نرم افزار دیجیتال آپارتمان استفاده کنید
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                به طور کلی نرم افزار دیجیتال آپارتمان برای بهود وظایف ساختمان به این فکر کرده است که اگر فشار کاری روی مدیریت اصلی بسیار بالا یاشد میتواند نقش های مختلفی بین ساکنین انتخاب کنید تا فشار کار کاسته شود که هم مدیریت دقیقتری و هم بهتری در ساختمان جاری باشد مدیریت های مثل مدیر حسابداری، مدیر رای گیری، مدیر قبوض، مدیر نگهبانی و مدریت نظافتی از این نوع نقش های هستند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    در هر زمان مدیریت اصلی میتواند منو های که مورد استفاده ساختمان خود قرار نمیگیرید را غیر فعال کند و از دید همه عموم و حتی مدیریت اصلی مخفی بماند و یک نرم افزار شخصی سازی شده را در اختبار ساکنین بگذارد
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    پس از برسی مشکلات مدیریت ساختمان و ساخت نرم افزاری یکپارچه به این فرایند کمک بسیاری شده است و در کنار امکانات بینظیر و جامع، ظاهر بسیار زیبا و مدرن در اختیار کاربران عزیز قرار داده ایم تا از ظاهر های خسته کنند دوری کنند و با ظاهر مدرن و زیبا به کار های خود ادامه دهند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    نرم افزار دیجتال آپارتمان به دلیل پیاده شده در وب سایت امکان این وجود دارد با هر دستگاهی که به اینترنت متصل می شود و دارای یک مرورگر ساده است به راحتی و در هر زمانی به دیجیتال آپارتمان دسترسی داشته باشند
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
            <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span dir="rtl" class="mx-1 my-font-IYL my-f-12 co-sa-1">
                    و در نهایت با تشکر از شما که این وقت را در اختیار ما گذاشتید امید است که در ادامه فرایند های ساختمان بتواند کمک شایانی به شما کنیم.
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>
        </div>

        <div class=" z-10">
            <button @click="page_install('7', '6')" class="btn-sa-vl mx-1 my-pointer"> <i class="bi bi-arrow-left"></i> مرحله بعدی  </button>
            <button @click="page_install('5', '6')"  class="btn-sa-h mx-1 my-pointer"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>
        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 80%;background-color: #E38E49" aria-valuenow="80" aria-valuemin="80" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : ویژگی های نرم افزار
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 850px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-7 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/factor.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">پایان پروسه ایجاد</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                با تشکر از وقتی که برای آماده سازی نرم افزار خود در اختیار ما گذاشتید
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div class=" z-10">
            <button @click="page_install('8', '7')" class="btn-sa-vl mx-1 my-pointer"> <i class="bi bi-arrow-left"></i> ساخت پنل </button>
            <button @click="page_install('6', '7')"  class="btn-sa-h mx-1 my-pointer"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>

        </div>

        <div class="p-1 bo-sa-1 rounded-1 mt-3">
            <div class="my-f-11 my-1 co-sa-1 my-font-IYL text-end">
                نوار وضعیت
            </div>
            <div class="progress my-1">
                <div class="progress-bar"  role="progressbar" style="width: 100%;background-color: #E38E49" aria-valuenow="100" aria-valuemin="100" aria-valuemax="100"></div>
            </div>
            <div class="my-f-11 my-1 co-sa-1 my-font-IYM text-center">
                وضعیت فعلی : پایان پروسه
            </div>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 450px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-8 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/test.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">برسی صحت اطلاعات</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                لطفا اطلاعات را کاملا برسی کنید و در صورت تایید گزینه ساخت پنل را بزند و درصورت درست نبودن هر یک از داده ها لطفا به صفحه مورد نظر برگردید و مجدد برسی کنید
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div class="" dir="rtl">
            <div class="d-flex justify-content-between align-items-center">
                <p class="my-f-11 my-font-IYM co-sa-1">نام ساختمان:</p>
                <p class="my-f-10 my-font-IYL co-sa-1">@{{new_name_world}}</p>
            </div>

            <div class="my-f-11 my-font-IYM co-sa-1 text-center">شماره ثبت شده</div>
            <div class="overflow-y-scroll p-2" style="max-height: 300px;">
                <div v-for="(mobile, index) in user_mobiles" :key="index" class="text-center my-2 co-sa-1 my-font-IYL my-f-11">

                    @{{mobile[0]}}

                </div>
            </div>
        </div>

        <div class=" z-10">
            <button @click="create_panel_null" class="btn-sa-vl mx-1 my-pointer"> <i class="bi bi-arrow-left"></i> ساخت پنل </button>
            <button @click="page_install('7', '8')"  class="btn-sa-h mx-1 my-pointer"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>

        </div>

    </div>

    <div class="page-load-pro bo-sa-1 page-open bg-white rounded-2 p-2">

        <div class="d-flex flex-column align-items-center justify-content-center">
            <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">در حال انجام عملیات</div>
            <div class="loader my-4"></div>
        </div>
    </div>

    <div class="page-error page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> عملیات با خطا مواجه شده است</p>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 450px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-9 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/error.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">در ایجاد داده ها خطای رخ داده لطفا محتوا خطا را برسی  کنید و مجدد ارسال کنید</h6>
        </div>
        <hr>

        <div v-if="error_mobile.length > 0" >
            <div v-for="(mobile, index) in error_mobile" class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1" dir="rtl">
                    @{{mobile}}
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>

        </div>

        <div v-if="error_name.length > 0" >
            <div v-for="(name, index) in error_name" class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1" dir="rtl">
                    @{{name}}
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>

        </div>

        <div class=" z-10 d-flex ">
            <button @click="page_install('8', '9')"  class="btn-sa-h my-pointer mx-1"> مرحله قبلی <i class="bi bi-arrow-right"></i> </button>
            <button v-if="error_name.length > 0" @click="page_install('2', '9')" class="btn-sa-vl mx-1">برو به صفحه تغییر نام <i class="bi bi-fast-forward"></i> </button>
            <button v-if="error_mobile.length > 0" @click="page_install('4', '9')" class="btn-sa-vl">برو به صفحه ایجاد ساکنین <i class="bi bi-fast-forward"></i> </button>

        </div>

    </div>

    <div style="max-height: 100%;max-width: 100%;width: 450px;background-color: rgba(208, 208, 208, 0.5);z-index: 3;display: none" class="page-install-10 rounded-2 p-3">

        <div class="d-flex justify-content-center align-items-center z-10">
            <img src="/install/ok.png" style="width: 80px" alt="hello image">
        </div>
        <div class=" z-10">
            <h6 dir="rtl" class="my-font-IYB co-sa-1 my-3 text-center my-f-10">اطلاعات تایید شد</h6>
        </div>
        <hr>

        <div class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                در صورت وارد کردن شماره موبایل ها رمز عبور پیشفرض برای هر یک از شماره ها شمان شماره همراه وارد شده است به عنوان مثال برای شماره 09395555555 رمز عبور همان 09395555555 است
            </span>
            <span class="mx-1 my-font-IYL my-f-12 co-sa-1">
                تمامی اطلاعاتی که برای ما ارسال شده است مورد تایید است و با زدن دکمه برو به پنل نرم افزار شما آماده استفاده می شود
            </span>
            <span class="mx-1 my-f-9 co-sa-5">
                <i class="bi bi-circle-fill"></i>
            </span>
        </div>

        <div v-if="error_name.length > 0" >
            <div v-for="(name, index) in error_name" class="text-end d-flex align-items-center justify-content-end mb-3 z-10">
                <span class="mx-1 my-font-IYL my-f-12 co-sa-1" dir="rtl">
                    @{{name}}
                </span>
                <span class="mx-1 my-f-9 co-sa-5">
                    <i class="bi bi-circle-fill"></i>
                </span>
            </div>

        </div>

        <div class=" z-10 d-flex ">
            <a href="{{route('panel.index')}}"  class="btn-sa-vl my-pointer mx-1 text-decoration-none"> برو به پنل <i class="bi bi-emoji-smile"></i> </a>

        </div>

    </div>
</div>


<div class="background" style="z-index: 1!important">
    <div class="circle orange" style="filter: blur(20px);"></div>
    <div class="circle blue" style="filter: blur(20px);"></div>
</div>
@endsection

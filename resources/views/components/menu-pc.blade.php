<div class=""  style="position: relative">

    <div style="display: none" class="profile-user bo-sa-1 shadow bg-sa-3 p-2 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <div dir="rtl" class="col-12 bg-sa-3 d-flex mb-2 justify-content-between p-2 rounded-2 ">

                <div class="d-flex align-items-center ">
                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                        <i class="bi bi-person co-sa-1 " style="font-size: 25px"></i>
                    </span>
                    <div class="d-flex flex-column mx-2">
                        <span class="my-font-IYM my-f-11 co-sa-1">مشخصات کاربری</span>
                        <span class="my-font-IYL my-f-10 co-sa-1 mt-1">ویرایش مشخصات کاربری</span>
                    </div>
                </div>
                <div class="d-flex justify-content-center align-items-center">
                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                        <i class="bi bi-arrow-90deg-down co-sa-1" style="font-size: 17px"></i>
                    </span>
                </div>
            </div>

        </div>
        <div class="overflow-y-scroll p-2">


            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_login_pc()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">اطلاعات شخصی</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_login_pc" class="menu-profile-pc" style="display: none">
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.mobile')}}" method="post">
                    @csrf
                    <div>
                        <button type="submit" @click="edit_profile_mobile" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1">
                        <label for="mobile_profile" class="label-sa">شماره موبایل</label>
                        <input type="text" name="mobile" value="{{auth()->user()->mobile}}" class="input-sa my-f-13-i" placeholder="0910*******" id="mobile_profile">
                        <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">در صورت تغییر شماره همراه خود مجدد باید تایید شود پس لطفا دقت کنید</p>
                        @error('mobile')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>

                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'name'])}}" method="post">
                    @csrf
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1">
                        <label for="name_profile" class="label-sa">نام کاربری</label>
                        <input type="text" name="name" value="{{auth()->user()->name}}" class="input-sa my-f-13-i" placeholder="آقای/خانم..." id="name_profile">
                        @error('name')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'password'])}}" method="post">
                    @csrf
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1">
                        <label for="password_profile" class="label-sa">رمز عبور جدید</label>
                        <input type="password" name="password" class="input-sa my-f-13-i" placeholder="*******" id="password_profile">
                        <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">برای راحتی کاربران فقط یک بار پسورد تایپ شود کافی است پس دقت لازم را در تغییر پسورد به عمل آورید</p>
                        @error('password')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>
            </div>

            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_role_pc()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">نقش و موقعیت</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_role_pc" class="menu-profile-pc" style="display: none">
                <div class="">
                    <div class="mb-3 ms-1">
                        <label for="role_profile" class="label-sa">نقش نمایشی</label>
                        <input disabled type="text" name="role_profile" value="{{auth()->user()->role->name}}" class="input-sa my-f-13-i" placeholder="کاربر عادی" id="role_profile">
                    </div>
                </div>
                <div class="">
                    <div class="mb-3 ms-1">
                        <label for="role_profile" class="label-sa">بلوک</label>
                        @if (auth()->user()->block != null)
                            <input disabled type="text" name="role_profile" value="{{auth()->user()->block->name}}" class="input-sa my-f-13-i" placeholder="" id="role_profile">
                        @else
                            <input disabled type="text" name="role_profile" value="بدون بلوک" class="input-sa my-f-13-i" placeholder="" id="role_profile">
                        @endif
                    </div>
                </div>
            </div>
            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_image_pc()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">آپلود تصویر</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_image_pc" class="menu-profile-pc" style="display: none">
                <form id="uploadForm" class="upload-form" action="{{route('panel.user.edit.image')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                                <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1 ">  <i class="bi bi-cloud-arrow-up my-f-13-i" style="position: relative;top:2px"></i> </button>
                        </div>
                        <div class="mx-1">
                            <x-file-input  name="image" fileId="fileInput"  class="mx-2" title="برای اپلود تصویر پروفابل در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید" prosId="progressContainer" lineId="progressCircle" textId="progressText"></x-file-input>
                            @error('image')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>

                </form>
            </div>
            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_home_list_pc()" dir="rtl">
                    <span class="my-font-IYM my-f-11 co-sa-4">اطلاعات واحد</span>
                    <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_home_pc" class="menu-profile-pc" style="display: none">
                <div class="d-flex justify-content-between align-items-center">
                    <form class="d-flex justify-content-between position-relative flex-column align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_size'])}}" method="post">
                        @csrf

                        <div class="mb-3 ms-1">
                            <label for="home_size_profile" class="label-sa">متراژ واحد</label>
                            <input type="text" name="home_size" value="{{auth()->user()->home_size}}" class="input-sa my-f-13-i" placeholder="130" id="home_size_profile">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا به متر مربع وارد کنید، مثال 130</p>
                            @error('home_size')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-sa-vl-hover position-absolute btn-edit-profile btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </form>
                    <form class="d-flex justify-content-between flex-column position-relative align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_family'])}}" method="post">
                        @csrf

                        <div class="mb-3 ms-1">
                            <label for="home_family_profile" class="label-sa">تعداد خانواده</label>
                            <input type="text" name="home_family" value="{{auth()->user()->home_family}}" class="input-sa my-f-13-i" placeholder="0910*******" id="home_family_profile">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا به صورت عددی وارد کنید، مثال 4</p>

                            @error('home_family')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-sa-vl-hover btn-edit-profile position-absolute btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </form>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <form class="d-flex justify-content-between align-items-center position-relative mt-1 w-50 mx-1" action="{{route('panel.user.edit.profile', ['name' => 'home_room'])}}" method="post">
                        @csrf

                        <div class="mb-3 ms-1">
                            <label for="home_room_profile" class="label-sa">تعداد اتاق</label>
                            <input type="text" name="home_room" value="{{auth()->user()->home_room}}" class="input-sa my-f-13-i" placeholder="2" id="home_room_profile">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا به صورت عددی وارد کنید، مثال 2</p>

                            @error('home_room')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-sa-vl-hover btn-edit-profile btn-lg my-f-9 mx-1 position-absolute ">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </form>
                    <form class="d-flex justify-content-between mt-0 align-items-center mb-0 position-relative w-50 mx-1" action="{{route('panel.user.edit.profile', ['name' => 'home_parking'])}}" method="post">
                        @csrf

                        <div  class="mb-3 ms-1">
                            <label class="label-sa mt-0 pt-0" for="home_parking_profile">
                                پارکینگ
                            </label>
                            <select class="select-sa mt-0 pt-0" name="home_parking" id="home_parking_profile" aria-label="Default select example">
                                <option value="دارد" @if (auth()->user()->home_parking == 'دارد')  selected @endif >پارکینگ دارم</option>
                                <option value="ندارد" @if (auth()->user()->home_parking == 'ندارد')  selected @endif >پارکینگ ندارم</option>
                            </select>
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا یک مورد را انتخاب کنید.</p>
                        </div>
                        <button type="submit" class="btn-sa-vl-hover btn-edit-profile position-absolute btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </form>
                </div>
                <div class="d-flex justify-content-between align-items-center">

                    <form class="d-flex justify-content-between w-50 position-relative align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_store'])}}" method="post">
                        @csrf
                        <div class="mb-3 ms-1 w-100">
                            <label class="label-sa" for="home_store_profile">
                                انباری
                            </label>
                            <select class="select-sa mt-0 pt-0" name="home_store" id="home_store_profile" aria-label="Default select example">
                                <option value="دارد" @if (auth()->user()->home_store == 'دارد')  selected @endif >انباری دارم</option>
                                <option value="ندارد" @if (auth()->user()->home_store == 'ندارد')  selected @endif >انباری ندارم</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-sa-vl-hover btn-edit-profile position-absolute btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </form>

                    <form class="d-flex justify-content-between w-50 position-relative align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_type'])}}" method="post">
                        @csrf
                        <div class="mb-3 ms-1">
                            <label class="label-sa" for="home_type_profile">
                                نوع مالکیت
                            </label>
                            <select class="select-sa mt-0 pt-0" name="home_type" id="home_type_profile" aria-label="Default select example">
                                <option value="مالک" @if (auth()->user()->home_type == 'مالک')  selected @endif >مالک هستم</option>
                                <option value="اجاره" @if (auth()->user()->home_type == 'اجاره')  selected @endif >اجاره</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-sa-vl-hover btn-edit-profile position-absolute btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </form>
                </div>
            </div>

            @if (is_admin_org() and plane('PRO'))
                <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                    <span class="d-flex justify-content-between align-items-center" @click="open_list_bale_pc()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">مشخصات اطلاع رسانی</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                    </span>
                </div>
                <div id="menu_list_bale_pc" class="menu-profile-pc" style="display: none">
                    <form class="d-flex justify-content-between align-items-center" action="{{route('panel.admin.edit.bale', ['name' => 'token'])}}" method="post">
                        @csrf
                        <div>
                            <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                        </div>
                        <div class="mb-3 ms-1">
                            <label for="token_bale" class="label-sa">توکن ربات بله</label>
                            <input type="text" name="token" value="{{myWorld()->token}}" class="input-sa my-f-13-i" placeholder="***********..." id="token_bale">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">برای دریافت توکن ابتدا طبق اموزش نرم افزار بخش اطلاع رسانی ها بخش پیان رسان بله را مشاهده کنید سپس اغدام به تغییر کیند
                            </p>
                            @error('token')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </form>
                    <div class="mb-3 ms-1">
                        <label for="id_bot_bale" class="label-sa">ایدی ربات بله</label>
                        <input type="text" disabled name="id_bot" value="{{myWorld()->id_bot}}" class="input-sa my-f-13-i" placeholder="********" id="id_bot_bale">
                        <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">پس از تایید توکن ایدی به صورت خودکار سیو می شود و نیازی به به انجام کار اضافی نمی باشد و در صورت ثبت موفقیت آمیز نرم ازفرا به بله در ربات ساخته شده پیام 'تبریک ربات شما با موفقیت به نرم افزار دیجیتال آپارتمان شما متصل شد...' ارسال خواهد و فقط در این صورت ربات شما شروع به کار میکند</p>
                    </div>

                </div>
            @endif

        </div>
    </div>
    <div style="display: none" class="profile-user-mobile bo-sa-1 shadow bg-sa-3 p-2 rounded-2" style="height: 100vh">
        <div class="d-flex justify-content-between align-items-center" style="height: 10%">
            <div dir="rtl" class="col-12 bg-sa-3 d-flex mb-2 justify-content-between p-2 rounded-2 ">

                <div class="d-flex align-items-center ">
                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                        <i class="bi bi-person co-sa-1" style="font-size: 25px"></i>
                    </span>
                    <div class="d-flex flex-column mx-2">
                        <span class="my-font-IYM my-f-11 co-sa-1">مشخصات کاربری</span>
                        <span class="my-font-IYL my-f-10 co-sa-1 mt-1">ویرایش مشخصات کاربری</span>
                    </div>
                </div>
                <div @click="open_profile_user_mobile" class="d-flex justify-content-center align-items-center">
                    <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                        <i class="bi bi-x-lg co-sa-1" style="font-size: 17px" ></i>
                    </span>
                </div>
            </div>

        </div>
        <div class="overflow-y-scroll p-2" style="height: 90%">

            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_login()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">اطلاعات شخصی</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_login" class="menu-profile" style="display: none">
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.mobile')}}" method="post">

                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1 w-100">
                        <label for="mobile_profile" class="label-sa">شماره موبایل</label>
                        <input type="text" name="mobile_profile" value="{{auth()->user()->mobile}}" class="input-sa my-f-13-i" placeholder="0910*******" id="mobile_profile">
                        <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">در صورت تغییر شماره همراه خود مجدد باید تایید شود پس لطفا دقت کنید</p>
                        @error('mobile_profile')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'password'])}}" method="post">

                    @csrf
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1 w-100">
                        <label for="password_profile" class="label-sa">رمز عبور جدید</label>
                        <input type="password" name="password" class="input-sa my-f-13-i" placeholder="*******" id="password_profile">
                        @error('password')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'name'])}}" method="post">
                    @csrf
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1 w-100">
                        <label for="name_profile" class="label-sa">نام کاربری</label>
                        <input type="text" name="name" value="{{auth()->user()->name}}" class="input-sa my-f-13-i" placeholder="آقای/خانم..." id="name_profile">
                        @error('name')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>
            </div>

            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_role()" dir="rtl">
                    <span class="my-font-IYM my-f-11 co-sa-4">نقش و موقعیت</span>
                    <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_role" class="menu-profile" style="display: none">
                <div class="">
                    <div class="mb-3 ms-1">
                        <label for="role_profile" class="label-sa">نقش نمایشی</label>
                        <input disabled type="text" name="role_profile" value="{{auth()->user()->role->name}}" class="input-sa my-f-13-i" placeholder="کاربر عادی" id="role_profile">
                    </div>
                </div>
                <div class="">
                    <div class="mb-3 ms-1">
                        <label for="role_profile" class="label-sa">بلوک</label>
                        @if (auth()->user()->block != null)
                            <input disabled type="text" name="role_profile" value="{{auth()->user()->block->name}}" class="input-sa my-f-13-i" placeholder="" id="role_profile">
                        @else
                            <input disabled type="text" name="role_profile" value="بدون بلوک" class="input-sa my-f-13-i" placeholder="" id="role_profile">
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_image_mobile()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">آپلود تصویر</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_image_mobile" class="menu-profile" style="display: none">
            <form id="uploadFormMobile" class="upload-form" action="{{route('panel.user.edit.image')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                                <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1 mx-1">  <i class="bi bi-cloud-arrow-up my-f-13-i" style="position: relative;top:2px"></i> </button>
                        </div>
                        <div>
                            <x-file-input  name="image_2" fileId="fileInputMobile"  class="mx-2" title="برای اپلود تصویر پروفابل در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید" ></x-file-input>
                            @error('image_2')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </div>

                </form>
            </div>
            <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                <span class="d-flex justify-content-between align-items-center" @click="open_list_home_list()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">اطلاعات واحد</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                </span>
            </div>
            <div id="menu_list_edit_profile_home" class="menu-profile" style="display: none">

                    <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_size'])}}" method="post">
                        @csrf
                        <div>
                            <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                        </div>
                        <div class="mb-3 ms-1 w-100">
                            <label for="home_size_profile" class="label-sa">متراژ واحد</label>
                            <input type="text" name="home_size" value="{{auth()->user()->home_size}}" class="input-sa my-f-13-i" placeholder="130" id="home_size_profile">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا به متر مربع وارد کنید به عنوان مثال 130</p>
                            @error('home_size')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </form>
                    <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_family'])}}" method="post">
                        @csrf
                        <div>
                            <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                        </div>
                        <div class="mb-3 ms-1 w-100">
                            <label for="home_family_profile" class="label-sa">تعداد خانواده</label>
                            <input type="text" name="home_family" value="{{auth()->user()->home_family}}" class="input-sa my-f-13-i" placeholder="2" id="home_family_profile">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا به صورت عددی وارد کنید به عنوان مثال 4</p>

                            @error('home_family')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </form>
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_room'])}}" method="post">
                    @csrf

                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mb-3 ms-1 w-100">
                        <label for="home_room_profile" class="label-sa">تعداد اتاق</label>
                        <input type="text" name="home_room" value="{{auth()->user()->home_room}}" class="input-sa my-f-13-i" placeholder="3" id="home_room_profile">
                        <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">لطفا به صورت عددی وارد کنید به عنوان مثال 2</p>

                        @error('home_room')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                </form>
                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_parking'])}}" method="post">
                    @csrf

                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mt-1 w-100">
                        <label class="label-sa" for="home_parking_profile">
                            پارکینگ
                        </label>
                        <select class="select-sa" name="home_parking" id="home_parking_profile" aria-label="Default select example">
                            <option value="دارد" @if (auth()->user()->home_parking == 'دارد')  selected @endif >پارکینگ دارم</option>
                            <option value="ندارد" @if (auth()->user()->home_parking == 'ندارد')  selected @endif >پارکینگ ندارم</option>
                        </select>
                    </div>
                </form>

                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_store'])}}" method="post">
                    @csrf
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mt-1 w-100">
                        <label class="label-sa" for="home_store_profile">
                            انباری
                        </label>
                        <select class="select-sa" name="home_store" id="home_store_profile" aria-label="Default select example">
                            <option value="دارد" @if (auth()->user()->home_store == 'دارد')  selected @endif >انباری دارم</option>
                            <option value="ندارد" @if (auth()->user()->home_store == 'ندارد')  selected @endif >انباری ندارم</option>
                        </select>
                    </div>
                </form>

                <form class="d-flex justify-content-between align-items-center" action="{{route('panel.user.edit.profile', ['name' => 'home_type'])}}" method="post">
                    @csrf
                    <div>
                        <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                    </div>
                    <div class="mt-1 w-100">
                        <label class="label-sa" for="home_type_profile">
                            نوع مالکیت
                        </label>
                        <select class="select-sa" name="home_type" id="home_type_profile" aria-label="Default select example">
                            <option value="مالک" @if (auth()->user()->home_type == 'مالک')  selected @endif >مالک هستم</option>
                            <option value="اجاره" @if (auth()->user()->home_type == 'اجاره')  selected @endif >اجاره</option>
                        </select>
                    </div>
                </form>
            </div>
            @if (is_admin_org() and plane('PRO'))
                <div class="bg-sa-1 n-s text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" >
                    <span class="d-flex justify-content-between align-items-center" @click="open_list_bale_mobile()" dir="rtl">
                        <span class="my-font-IYM my-f-11 co-sa-4">مشخصات اطلاع رسانی</span>
                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                    </span>
                </div>
                <div id="menu_list_bale_mobile" class="menu-profile-pc" style="display: none">
                    <form class="d-flex justify-content-between align-items-center" action="{{route('panel.admin.edit.bale', ['name' => 'token'])}}" method="post">
                        @csrf
                        <div>
                            <button type="submit" class="btn-sa-vl btn-lg my-f-9 mx-1">  <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>

                        </div>
                        <div class="mb-3 ms-1">
                            <label for="token_bale" class="label-sa">توکن ربات بله</label>
                            <input type="text" name="token" value="{{myWorld()->token}}" class="input-sa my-f-13-i" placeholder="***********..." id="token_bale">
                            <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">برای دریافت توکن ابتدا طبق اموزش نرم افزار بخش اطلاع رسانی ها بخش پیان رسان بله را مشاهده کنید سپس اغدام به تغییر کیند
                            </p>
                            @error('token')
                                <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                            @enderror
                        </div>
                    </form>
                    <div class="mb-3 ms-1">
                        <label for="id_bot_bale" class="label-sa">ایدی ربات بله</label>
                        <input type="text" disabled name="id_bot" value="{{myWorld()->id_bot}}" class="input-sa my-f-13-i" placeholder="********" id="id_bot_bale">
                        <p class="co-sa-1 my-font-IYM my-f-8 m-0 p-0 text-end">پس از تایید توکن ایدی به صورت خودکار سیو می شود و نیازی به به انجام کار اضافی نمی باشد و در صورت ثبت موفقیت آمیز نرم ازفرا به بله در ربات ساخته شده پیام 'تبریک ربات شما با موفقیت به نرم افزار دیجیتال آپارتمان شما متصل شد...' ارسال خواهد و فقط در این صورت ربات شما شروع به کار میکند</p>
                    </div>

                </div>
            @endif

        </div>
    </div>
    <div class="row" >
            <div class="col-12 col-md-9 col-lg-10 row p-0 m-0 " >


                <div class="col-md-9 col-lg-10 d-none d-md-grid  bg-sa-3 bo-sa-1 border-top-0 border-start-0 border-end-0 m-0 p-0 " style="position: fixed;top:0;left:0;z-index: 2;height: 50px;">
                    <div class=" h-100  d-flex align-items-center justify-content-between">

                        <span dir="rtl" class="d-flex align-items-center text-decoration-none p-1 mr-auto">
                            <div @click="open_page_versions" title="تغییرات نرم افزار" class="mx-2 my-pointer btn-new-version bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                                <i class="bi co-sa-1 bi-stack"></i>
                            </div>
                            <div @click="open_profile_user" class="box-image-user bg-sa-3 my-hover my-pointer mx-2 rounded-full bo-sa-1-2  overflow-hidden shadow">
                                <img src="{{(auth()->user()->image) ? '/storage/'.auth()->user()->image : '/profile_none.png'}}" class="w-100 h-100" alt="{{auth()->user()->name}}">
                            </div>

                        </span>

                        <span class="d-flex  mx-1">
                            <span  class="my-f-10-i mx-2 my-font-IYM bg-sa-4 p-1 rounded-1 n-s  shadow co-sa-1 ">
                                تاریخ :‌ {{now_date()}}
                            </span>
                            <span  class="my-f-10-i mx-2 my-font-IYM bg-sa-4 p-1 rounded-1 n-s  shadow co-sa-1 ">
                                <span>{{myWorld()->name}}</span>
                            </span>
                        </span>
                    </div>
                </div>



                <div class="w-100 mt-0 p-2 d-inline-block d-md-none " style="height: 10vh;" style="position: fixed;bottom: 0;left:0;">
                    <div class="w-100 h-100 shadow p-1 d-flex bg-sa-1 co-sa-4 rounded-1 my-font-IYM my-f-14 shadow justify-content-between align-items-center">
                        <a href="{{route('panel.index')}}" class="w-100 h-100 d-flex justify-content-end mx-1 align-items-center">
                            <img src="/lwt.png" style="height: 80%" alt="logo">
                        </a>
                        <span @click="open_menu_mobile" style="width: 40px!important;height: 40px!important" class="icon-menu-mobile  mx-1  d-inline d-md-none p-2 rounded-2 co-sa-3 bg-sa-1">
                            <i class="bi bi-list my-f-18-i" style="position: absolute;top:50%;right:50%;transform: translate(50%,-50%)"></i>
                        </span>
                    </div>
                </div>


                <div class="w-100 p-1 bg-as overflow-y-scroll m-0 p-0 box-item-menu-base" style="position: relative;background-color: rgb(238, 238, 242)">
                    {{-- <div class="w-100 box-mdp row m-0 p-0 rounded-2 overflow-y-scroll"> --}}
                        @yield('index')
                    {{-- </div> --}}
                </div>

            </div>
            <div class="d-none d-md-inline-block shadow col-md-3 col-lg-2 menu-pc p-0 m-0 rounded-0  bg-sa-3" style="height: 100vh;position: fixed;right: 0">
                <div class="w-100 p-1 co-sa-4 d-flex justify-content-center" style="height: 7%">
                        <a class="d-flex justify-content-center w-100 h-100" href="{{route('panel.index')}}">
                            <img src="/lct.png" style="height: 100%"  alt="لگو">
                        </a>
                </div>
                <div class="w-100 p-2 overflow-y-scroll none-sc" style="height: 86%">

                    @foreach ($public_menus as $menu)
                        @if ($menu->id == 21)
                            @if (is_guard_global())
                                <div class="p-1 rounded-2 my-2">
                                    <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                        <div @click="open_menu_item('{{$menu->id}}')" class="box-menu item-menu-pc-hover" >
                                            <span class=" bg-sa-4 p-1 rounded-1 "><i class="bi rounded-1 p-1 {!!$menu->icon!!} bg-sa-4 co-sa-1"></i></span> <span class="my-f-11 my-font-IYM co-sa-1 me-3 name-menu-pc " > {{$menu->name}}</span>
                                        </div>
                                        <div>
                                            <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                        </div>
                                    </div>
                                    <div class="menu-items bg-sa-6 rounded-2 shadow" id="menu_{{$menu->id}}">
                                        <ul class=" w-100 p-0 m-0" dir="rtl">
                                            @foreach ($menu->sub_menus as $sub_menu)
                                                <li class=" menu-item  me-3 py-3 my-font-IYM my-f-9 w-100 d-flex justify-content-between align-items-center co-sa-1 p-1 my-pointer">

                                                    <a class="text-decoration-none co-sa-1 my-font-IYL my-f-10 text-line" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>
                                                    {{-- <i class="bi bi-circle-fill"></i>  is Active --}}

                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        @else
                            @if (myWorld()->menu_hidden != null)
                                @if (!in_array($menu->id, getJsonDB(myWorld()->menu_hidden)))
                                    <div class="p-1 rounded-2 my-2">
                                        <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                            <div @click="open_menu_item('{{$menu->id}}')" class="box-menu item-menu-pc-hover" >
                                                <span class=" bg-sa-4 p-1 rounded-1"><i class="rounded-1 p-1 bi {!!$menu->icon!!} bg-sa-4 co-sa-1"></i></span> <span class="my-f-11 my-font-IYM co-sa-1 me-3 name-menu-pc" > {{$menu->name}}</span>
                                            </div>
                                            <div>
                                                <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                            </div>
                                        </div>
                                        <div class="menu-items bg-sa-6 rounded-2 shadow" id="menu_{{$menu->id}}">
                                            <ul class=" w-100 p-0 m-0" dir="rtl">
                                                @foreach ($menu->sub_menus as $sub_menu)
                                                    <li class=" menu-item  me-3 py-3 my-font-IYM my-f-9 w-100 d-flex justify-content-between align-items-center co-sa-1 p-1 my-pointer">

                                                        <a class="text-decoration-none co-sa-1 my-font-IYL my-f-10 text-line" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>
                                                        {{-- <i class="bi bi-circle-fill"></i>  is Active --}}

                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            @else

                                <div class="p-1 rounded-2 my-2">
                                    <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                        <div @click="open_menu_item('{{$menu->id}}')" class="box-menu item-menu-pc-hover" >
                                            <i class="rounded-1 p-1 bi {!!$menu->icon!!} bg-sa-4 co-sa-1"></i> <span class="my-f-11 my-font-IYM co-sa-1 me-3 name-menu-pc" > {{$menu->name}}</span>
                                        </div>
                                        <div>
                                            <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                        </div>
                                    </div>
                                    <div class="menu-items bg-sa-6 rounded-2 shadow" id="menu_{{$menu->id}}">
                                        <ul class=" w-100 p-0 m-0" dir="rtl">
                                            @foreach ($menu->sub_menus as $sub_menu)
                                                <li class=" menu-item  me-3 py-3 my-font-IYM my-f-9 w-100 d-flex justify-content-between align-items-center co-sa-1 p-1 my-pointer">

                                                    <a class="text-decoration-none co-sa-1 my-font-IYL my-f-10 text-line" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>
                                                    {{-- <i class="bi bi-circle-fill"></i>  is Active --}}

                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                            @endif
                        @endif
                    @endforeach
                    <a href="{{route('logout')}}" dir="rtl" style="background-color: #ffeeee" class="d-flex p-1 rounded-1 text-decoration-none justify-content-between align-items-center my-pointer py-1">
                        <div class="box-menu item-menu-pc-hover" >
                            <i class="bi bi-box-arrow-right " style="color: #ff2626!important"></i> <span class="my-f-11 my-font-IYM me-3 name-menu-pc" style="color: #ff2626" >خروج از پنل</span>
                        </div>
                    </a>

                    @if (auth()->user()->isAdmin())

                        @foreach ($private_menus as $menu)
                                <div class=" bo-sa-1 p-2 rounded-2 my-3">
                                    <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                        <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                            <span class=" bg-sa-6 p-1 rounded-1"><i class="bi {!!$menu->icon!!} co-sa-1"></i></span> <span class="my-f-12 my-font-IYM co-sa-1 me-2" > {{$menu->name}}</span>
                                        </div>
                                        <div>
                                            <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                        </div>
                                    </div>
                                    <div class="menu-items" id="menu_{{$menu->id}}">
                                        <ul class=" w-100 p-0 m-0" dir="rtl">
                                            @foreach ($menu->sub_menus as $sub_menu)
                                                <li dir="rtl" class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 py-2 me-4 my-pointer">

                                                    <a class="text-decoration-none co-sa-1 my-font-IYL-i my-f-11-i co-sa-1 mt-2" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                        @endforeach

                    @else
                        @foreach ($private_menus as $menu)
                            @foreach (get_permmistion() as $per)
                                @if ($per == $menu->role_id)
                                    <div class="bg-sa-3 bo-sa-1 p-2 rounded-2 my-2">
                                        <div dir="rtl" class=" d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                            <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                                <i class="bi {!!$menu->icon!!} co-sa-1 bg-sa-6 p-1 rounded-1"></i> <span class="my-f-10 my-font-IYB co-sa-1" > {{$menu->name}}</span>
                                            </div>
                                            <div>
                                                <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                            </div>
                                        </div>
                                        <div class="menu-items" id="menu_{{$menu->id}}">
                                            <ul class="border-top w-100 p-0 m-0" dir="rtl">
                                                @foreach ($menu->sub_menus as $sub_menu)
                                                <li dir="rtl" class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 py-2 me-4 my-2 my-pointer">

                                                    <a class="text-decoration-none co-sa-1 my-font-IYL-i my-f-11-i " href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endforeach

                    @endif
                </div>

                <div class="w-100 p-1 co-sa-4" style="height: 7%">
                    <div class="h-100 p-1 shadow bg-sa-1 rounded-2 mx-2 d-flex rounded-1 my-font-IYM my-f-14 justify-content-between align-items-center">

                        <span class="my-font-IYM my-f-7 text-center">نسخه {{env('APP_VERSION')}}</span>
                        <span class="my-font-IYM my-f-7 text-center">نرم افزار {{env('APP_PANEL_NAME')}}</span>
                        <img src="/lw.png" class="mx-2" width="25" alt="logo">
                    </div>
                </div>
            </div>


            <div class=" col-md-2 p-1 bg-sa-3 menu-mobile" style="height: 100vh;position: fixed">
                <span @click="cls_menu_mobile" style="width: 40px!important;height: 40px!important" class="icon-menu-mobile   d-inline d-md-none p-2 rounded-2 co-sa-5 bg-sa-3">
                    <i class="bi bi-x-lg my-f-18-i co-sa-1" style="position: absolute;top:50%;right:50%;transform: translate(50%,-50%)"></i>
                </span>
                <div class="my-2 p-1 rounded-2" style="height: 10%">
                    <a href="{{route('panel.index')}}" class="d-block d-flex w-100 h-100 justify-content-center align-items-center">
                        <img src="/lct.png" style="height: 100%" alt="لگو">
                    </a>
                </div>
                <div class="w-100 rounded-3 p-2 overflow-y-scroll" style="height: 77%">

                    @foreach ($public_menus as $menu)
                    @if ($menu->id == 21)
                        @if (is_guard_global())
                            <div class=" p-1 rounded-2 my-3">
                                <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                    <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                        <i class="bi {!!$menu->icon!!} co-sa-1 bg-sa-6 rounded-1 p-1"></i> <span class="my-f-12 me-3 my-font-IYM co-sa-1" > {{$menu->name}}</span>
                                    </div>
                                    <div>
                                        <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                    </div>
                                </div>
                                <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                                    <ul class=" w-100 bg-sa-6 rounded-1 p-0 m-0" dir="rtl">
                                        @foreach ($menu->sub_menus as $sub_menu)

                                            <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 p-1 py-2 my-pointer mt-2">

                                                <a class="text-decoration-none co-sa-1  my-font-IYL my-f-11 me-3" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    @else
                        @if (myWorld()->menu_hidden != null)

                            @if (!in_array($menu->id, getJsonDB(myWorld()->menu_hidden)))

                                <div class=" p-1 rounded-2 my-3">
                                    <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                        <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                            <i class="bi {!!$menu->icon!!} co-sa-1 bg-sa-6 rounded-1 p-1"></i> <span class="my-f-12 me-3 my-font-IYM co-sa-1" > {{$menu->name}}</span>
                                        </div>
                                        <div>
                                            <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                        </div>
                                    </div>
                                    <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                                        <ul class=" w-100 bg-sa-6 rounded-1 p-0 m-0" dir="rtl">
                                            @foreach ($menu->sub_menus as $sub_menu)

                                                <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 p-1 py-2 my-pointer mt-2">

                                                    <a class="text-decoration-none co-sa-1  my-font-IYL my-f-11 me-3" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        @else

                            <div class=" p-1 rounded-2 my-3">
                                <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                    <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                        <i class="bi {!!$menu->icon!!} co-sa-1 bg-sa-7 rounded-1 p-1"></i> <span class="my-f-12 me-3 my-font-IYM co-sa-1" > {{$menu->name}}</span>
                                    </div>
                                    <div>
                                        <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                    </div>
                                </div>
                                <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                                    <ul class=" w-100 bg-sa-6 rounded-1 p-0 m-0" dir="rtl">
                                        @foreach ($menu->sub_menus as $sub_menu)

                                            <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 p-1 py-2 my-pointer mt-2">

                                                <a class="text-decoration-none co-sa-1  my-font-IYL my-f-11 me-3" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                        @endif
                    @endif
                @endforeach

                <a href="{{route('logout')}}" dir="rtl" style="background-color: #ffd0d0" class="d-flex p-1 rounded-1 text-decoration-none justify-content-between align-items-center my-pointer py-1">
                    <div class="box-menu item-menu-pc-hover" >
                        <i class="bi bi-box-arrow-right " style="color: #ff2626!important"></i> <span class="my-f-11 my-font-IYM me-3 name-menu-pc" style="color: #ff2626" >خروج از پنل</span>
                    </div>
                </a>

                @if (auth()->user()->isAdmin())
                    @foreach ($private_menus as $menu)
                        <div class="bg-sa-3 bo-sa-1-2 p-1 rounded-2 my-3">
                            <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                    <i class="bi {!!$menu->icon!!} co-sa-1"></i> <span class="my-f-12 my-font-IYM co-sa-1 me-3" > {{$menu->name}}</span>
                                </div>
                                <div>
                                    <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                </div>
                            </div>
                            <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                                <ul class="border-top w-100 p-0 m-0" dir="rtl">
                                    @foreach ($menu->sub_menus as $sub_menu)
                                        <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 p-1 py-2 my-pointer my-3">

                                            <a class="text-decoration-none co-sa-1  my-font-IYL my-f-11 me-3" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                @else
                    @foreach ($private_menus as $menu)
                        @foreach (get_permmistion() as $per)
                            @if ($per == $menu->role_id)
                                <div class="bg-sa-3 bo-sa-1-2 p-1 rounded-2 my-2">
                                    <div dir="rtl" class="d-flex n-s justify-content-between align-items-center my-pointer py-1">
                                        <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                            <i class="bi {!!$menu->icon!!} co-sa-1"></i> <span class="my-f-10 my-font-IYB co-sa-1" > {{$menu->name}}</span>
                                        </div>
                                        <div>
                                            <i class="bi bi-arrow-down-up my-f-12 co-sa-1 position-relative" id="box_menu_1"></i>
                                        </div>
                                    </div>
                                    <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                                        <ul class="border-top w-100 p-0 m-0" dir="rtl">
                                            @foreach ($menu->sub_menus as $sub_menu)
                                            <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-1 p-1 py-2 my-pointer my-3">

                                                <a class="text-decoration-none co-sa-1  my-font-IYL my-f-11 me-3" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                @endif
                </div>
                <div dir="rtl" class="my-2  d-flex bg-sa-2 p-1 rounded-2 justify-content-between align-items-center" style="height: 8%">
                    <a dir="rtl" class="d-flex text-decoration-none">
                        <div @click="open_profile_user_mobile" class="box-image-user bg-sa-3 rounded-full bo-sa-1 overflow-hidden shadow">
                            <img src="{{(auth()->user()->image) ? '/storage/'.auth()->user()->image : '/profile_none.png'}}" class="w-100 h-100" alt="{{auth()->user()->name}}">
                        </div>
                        <div class="mx-2">
                            <p class="co-sa-3 m-0 p-0 my-f-11 my-font-IYM">{{auth()->user()->name}}</p>
                            <p class="co-sa-3 m-0 mt-1 p-0 my-f-9 my-font-IYL">{{auth()->user()->mobile}}</p>
                        </div>
                    </a>
                    <div class="d-flex">
                        <span class="my-f-10 my-font-IYB co-sa-2 btn-sa-vvl">
                            نقش کاربری : {{auth()->user()->role->name}}
                        </span>
                        <div @click="open_page_versions()" title="تغییرات نرم افزار" class="mx-2 my-pointer btn-new-version bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
                            <i class="bi co-sa-1 bi-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</div>


<x-page-alert>

    <div class="new-cost-public-page-new-version page-open bg-white rounded-2 p-2 z-2">

        <p class="my-font-IYM my-f-13 py-2 mb-0 text-center co-sa-1">تغییرات نرم افزار دیجیتال آپارتمان</p>
        <hr>
        <div v-if="data_veriosn != null"   dir="rtl" class=" p-2 overflow-y-scroll" style="max-height: 100%;height: 350px;min-height: auto">

            <div class="bo-sa-1 rounded-2 p-2 mb-3" v-for="(version, index) in data_veriosn" :key="index">
                <span class="bg-sa-6 p-1 rounded-1 my-font-IYM my-f-9 co-sa-1">@{{version.title}}</span>
                <div v-html="version.desc"></div>
                <div class="d-flex justify-content-end">
                    <span class="bg-sa-4 p-1 rounded-1 my-font-IYM my-f-9 co-sa-1" dir="rtl">تاریخ ثبت: @{{dateFa(version.created_at)}}</span>
                </div>
            </div>

        </div>

        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

</x-page-alert>

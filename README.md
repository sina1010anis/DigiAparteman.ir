
<p align="center"><a href="" target="_blank"><img src="./public/lct.png" width="400" alt=" Logo"></a></p>



## About Digital apartment

The developed software is a building management software for office, commercial, and residential buildings. This software has been developed using the latest cutting-edge features.

- A software with a new and visually appealing user interface: This emphasizes the software's modern and attractive design.
- Task assignment capabilities: This highlights the software's ability to distribute tasks among users.
- Voting capabilities for requests: This indicates that users can vote on various requests or proposals within the software.
- Ability to run on all internet-connected devices: This emphasizes the software's cross-platform compatibility.


## Tools used

- PHP 8.3
- Laravel 11
- Vuejs 3
- javascript
- Bootstrap
- Mysql
- Redis


## Technical documentation 
```bash
- HasUserWorld() has(user_id): boll [static] 
#برسی می کند ایا ایدی برای کاربری طعلق دارد یا خیر و سپس به  برسی این می پردازد که ایا این کاربر همسایه کاربر مورد نظر است یا خیر
```

```bash
- GetUserWorld() get(): array [static] => (Helper myUserWorld())
#تمامی همسایه های ساختمان فعلی را می دهد
```

```bash
- GetDataWorld() get(): array [static] => (Helper myWorld())
#تمام مشخصات ساختمان فعلی را می دهد
```

```bash
- GetDataWorld() update([array] data): array [static] => (Helper myWorld())
# با سافاده از داده که به به صورت ارایه داده شده میاد ساختمان رو اپدیت میکنه مه ارایه دقیقا صل اپدیت های عادی است
```

```bash
- Permmistions() (getAccountable(): int [static] - getUserNormal(): int [static] - getVoter(): int [static] - getNotife(): int [static] - getCleaner(): int [static] - getWarning(): int [static] - getAdminOrginal(): int [static] - getHasRolue(): int [static] - getBill(): int [static]) => (Helper)
#ایدی هر دسترسی رو میده
```

```bash
- CheckWorldInCost() check(id) [static] => (Helper)
#چک میکنه ایا ایدی ارسالی برای هزینه دقیقا برای همین ساختمان فعلی است
```

```bash
- CheckWorldInCost() checkBreack(id) [static] => (Helper)
#چک میکنه ایا ایدی ارسالی برای زیر هزینه دقیقا برای همین ساختمان فعلی است
```

```bash
- CheckWorldInCost() checkRequest(id) [static] => (Helper)
#چک میکنه ایا ایدی ارسالی برای درخواست هزینه دقیقا برای همین ساختمان فعلی است
```

```bash
- EditStatus() edit(id, code, model = CostBreack::class) [static] => (Helper)
#ویرایش میکنه وضعیت داده را بر اساس مدلی ارسالی میاد ایدی رو میگیره و طبق کد ارسال شده ویرایش میکنه فیلد status را
```

```bash
- EditStatus() editFollow(id, code, model = CostBreack::class) [static] => (Helper)
#ویرایش میکنه وضعیت داده را بر اساس مدلی ارسالی میاد ایدی رو میگیره و طبق کد ارسال شده ویرایش میکنه فیلد follow را
```

```bash
-HasCost check(id, model = CostRequest::class, array): bool [static] => (Helper)
#چک میکند ایا ایدی ارسال شده در مدل موجود هست یا نه
# اگر مقدار ارای ههم بدیم میشه چندتا مقدار رو باهم جستو کرد و اگر یکی از اون ها همشکل داشته باشه تا همنجا که پیش رفته کار رو تمام میشکنه فقط اینو در نظر رگیر که مقدار کلید id است و مقدار ولیو همان model است
```

```bash
-HasCost checkCustomeName(data, model = CostRequest::class, array, name): bool [static] => (Helper)
# مثل تابع check عمل میکنه با این فرق که فقط برای ایدی نیست و با مقدار name میشه بگیم توی کدوم فیلد بیا دنبالش بگرد
# اگر مقدار ارای ههم بدیم میشه چندتا مقدار رو باهم جستو کرد و اگر یکی از اون ها همشکل داشته باشه تا همنجا که پیش رفته کار رو تمام میشکنه فقط اینو در نظر رگیر که مقدار کلید data است و مقدار ولیو همان model است
```

```bash
- CheckWorldInBill() check(id): bool [static] => (Helper)
#چک میکند ایا ایدی قبض ارسال شده ساختمان اون با ساختمان فعلی یکی است یا خیر
```

```bash
- CheckCountCostRequest check(model = CostRequest::class): bool [static] => (Helper CheckCountCostRequest())
#چک میکند ایا ماربر فعلی بیشتر از سه درخواست هزینه در حال برسی بالای سه عدد دارد یا نه
```

```bash
- StatusCostRequestForTabel show(code) [static] => (Helper StatusCostRequestForTabel(code))
#با توجه به وضعیت ارسال شده برای درخواست هزینه با یک استایل زیبا نمایش میدهد
```

```bash
- CheckValidDataCategory check(id): bool [static] => (Helper)
#برسی میکنه ایا ادرس ارسالی از دسته بندی معتبر است یا خیر
```

```bash
- GetCostWorld getPublic() [static] => (Helper)
#تمامی هزینه های عمومی ساختمان فعلی رو میده
```

```bash
- GetCostWorld getPrivate() [static] => (Helper)
#تمامی هزینه های خصوصی ساختمان فعلی رو میده
```

```bash
- GetCostWorld getMyRequest() [static] => (Helper getMyRequest())
#تمامی هزینه های درخواست شده کاربر فعلی ساختمان فعلی رو میده
```

```bash
- GetCostWorld getAllRequest() [static] => (Helper)
#تمامی درخواست های هزینه ساختمان فعلی را میدهد
```

```bash
- GetCostWorld getAllRequest() [static] => (Helper)
#تمامی درخواست های هزینه ساختمان فعلی را میدهد
```

```bash
- GetCostWorld getAllRequest() [static] => (Helper getAllReques())
#تمامی هزینه های درخواست شده کاربران ساختمان فعلی رو میده
```

```bash
- GetCostWorld getAllRequestActive() [static] => ()
#تمام هزینه های درخواست شده و بعد از رای گیری را نشان می دهد
```

```bash
- GetCostWorld getAllRequestUnavtive() [static] => ()
#تمام هزینه های درخواست شده و سمت رای گیری را نشان می دهد
```

```bash
- GetCostWorld getAllRequestForVote() [static] => ()
#تمام درخواست هزینه های که برای رای گیری اماده شده انند ران نشان می دهد
```

```bash
- BildeUsers bilde(user) [static] => (Helper)
#کاربرانی که ایدی یکی یکی داده شده از vue رو میاد تبدیل به ارایه میکنه
```

```bash
- GetBstVoteWorld getAll() [static] => (Helper)
#دریافت همه رای گیری های ساختمان
```

```bash
- DeleteForId delete(model, id) => (Helper)
#حذف یک داده از دیتابیس  از مدل مورد نظر با ایدی مورد نظر
```

```bash
- DeleteForId deleteFile(patch) => (Helper)
#حذف یک فایل با ادرس مورد نظر
```

```bash
- DeleteForId deleteWhere(model, /array/ where) => (Helper)
#حذف داده از دیتابیس با مدل مورد نظر یا یک شرط خاص
```

```bash
- CreateVoteRequest create(id, date_end) [static] => (Helper)
#بستر رایگیری رو اماده میکنه برای ایدی مورد نظر و بر اساس تاریخ پایان
```

```bash
- HasVote has(votes) [static] => (Helper HasVote(votes))
#برسی میکنه ایا رای داده یا نه اگر رای نداده باشه درسته اگر داده باشه غلطه
```

```bash
- CheckTimeVote check(costRequest) [static] => (Helper CheckTimeVote(costRequest))
#چک میکنه ایا زمان ای گیری رد شده یا نرسیده
```

```bash
- CheckVoteInWorld check(id) [static] => (Helper)
#برسی میکنه ایا ایدی بستر رای گیری برای همین ساختمان فعلی است یا خیر
```

```bash
- GetRuleWorld get() [static] => (Helper)
#تمام قوانین ساختمان فعلی را می دهد
```

```bash
- CheckWorldIdRule check(id) [static] => (Helper)
#چک میکنه ایدی قانون ارسال شده برای همین ساختمان فعلی است یا نه
```

```bash
- CheckWorldIdRule checkSubRule(id) [static] => (Helper)
#چک میکنه ایدی زیر قانون ارسال شده برای همین ساختمان فعلی است یا نه
```

```bash
- UploadFile upload(request, name_file /name input file/, forder = '') [static] => (Helper)
#فایل مورد نظر رو اپلود میکنه با نام مشخص شده و در فلدر مشخص شده
```

```bash
- GetNotifeInWorld get() [static] => (Helper)
#تمام اطلاعیه ای ساختمان فعلی را می دهد
```

```bash
- CreateNotife create(StatusMessages|string|null $body, FromMessages|string|null  $from = null, ModelMessages|string|null $model = null, string $is_role = null): void [static] => (Helper)
#طبق وردی های داده شده میاد یک اطلاعیه جدید ثبت میکند
```

```bash
- FromMessages *(): string [static] => (Helper)
#متن برای اطلاعیه برای بخش از طرف رو در خودش داره یک دارای توابع زیادی است و هر کدوم از نام ان ها مشخص است
```

```bash
- StatusMessages *(): string [static] => (Helper)
#متن برای اطلاعیه برای بخش از نوع پیام رو در خودش داره یک دارای توابع زیادی است و هر کدوم از نام ان ها مشخص است
```

```bash
- ModelMessages *(): string [static] => (Helper)
#متن برای اطلاعیه برای بخش از نوع فرایند رو در خودش داره یک دارای توابع زیادی است و هر کدوم از نام ان ها مشخص است
```

```bash
- GetWarningInWorld get() [static] => (Helper)
#دریافت همه اخطار های ساختمان
```

```bash
- CheckWorldInWarning check(id) [static] => (Helper)
#چک میکنه که ایا ایدی ارسال شده برای اخطار ساختمان فعلی است 
```

```bash
- CheckWorldInWarning checkUser(id) [static] => (Helper =>CheckWorldInWarningcheckUser(id))
#چک میکنه که ایا ایدی ارسال شده برای کاربر فعلی است یا خیر 
```

```bash
- CheckUserInWarning check(id) [static] => (Helper =>CheckUserInWarningcheck(id))
#چک میکنه که ایدی ارسال شده در اخطار های هست بعد میاد چک میکنه برای همین ساختمان فعلی است و چک میکنه ایا ایدی کاربر فعلی در اخطار ها هست یا نه برای این که ببینه این اخطار برای کاربر فعلی است یا نه
```

```bash
- GetCleanRequestWorld get(id) [static] => (Helper)
# تمام داده های درخواست های نظافتچی رو میده مه مال ساختمان فعلی هستش
```
```bash
- OffCounter make() [object] => (Helper => off())
# محاسبه میکنه چند درصد تخفیف برای ساختمان فعلی تعلق میگیره
```

```bash
- CheckYouAdminClean check(): bool [static] => (Helper => CheckYouAdminClean)
# چک میکنه ایا فرد فعلی مدیر تطافت هست یا نه
```

```bash
- CheckWorldInClean check(id): bool [static] => (Helper)
# چک میکنه ایا ایدی داددهشده درخواست نظافت برای ساختمان فعلی کاربر درخواست داده شده است یا خیر
```

```bash
- CheckWorldInClean checkRequest(id): bool [static] => (Helper)
# چک میکنه ایا ایدی داددهشده  نظافت برای ساختمان فعلی کاربر درخواست داده شده است یا خیر
```

```bash
- GetDataWorld\Geter get(model) [static] => (Helper)
# تمام داده های کربوط به ساختمان هست رو بر اساس همان مدل میده 
```
```bash
- GetDataWorld\Geter getWhere(model,[array] where) [static] => (Helper)
# تمام داده های کربوط به ساختمان هست رو بر اساس همان مدل میده با این فرق یک یکم ارایه از شرط هم میگیره در where
```

```bash
- GetDataWorld\Geter getWhereWith(model,[array] where, with) [static] => (Helper)
# تمام داده های کربوط به ساختمان هست رو بر اساس همان مدل میده با این فرق یک یکم ارایه از شرط هم میگیره در where با داده های که ارتباط داده
```

```bash
- GetDataWorld\Geter getWith(model,[array] where, with) [static] => (Helper)
# تمام داده های کربوط به ساختمان هست رو بر اساس همان مدل میده با داده های که ارتباط داده
```

```bash
- CheckInWorld\Has check(id, model): bool [static] => (Helper)
# برسی میکنه ایادی داده شده با مدل داده شده مطلق به همین ساختمان کاربر است یا خیر
```

```bash
- CheckIDInModel check(id, model): bool [static] => (Helper)
# برسی میکنه ایا ادی ارسال شده در مدل ارسال شده ایدی کاربر با ایدی ماربر ثبا نامی یکی هست یا نه در واقع مقل برسی این که این یادداشت برای این کاربر هست یا نه
```

```bash
- PrivateNotife createAlert(title, desc): void [static] => (Helper)
# لیجاد یک نوتیف عمومی کامل با نمایش در اول وب سایت با دو ورودی موضوع و توضیحات
```

```bash
- GetRoleWorld get(mode_get_id [bool]): ?array [static] => (Helper getRoleWorld)
# تماما دسترسی های ساختتمان رو میده و مقدار mode_get_id اگر true باشد تمام فیلد های فقط ایدی دسترسی ها رو یا نقش ها رو میده ولی اگر false باشد تمام مشخصات دسترسی رو میده
```


```bash
- (Helper getRoleWorldNot(mode_get_id [bool]))
# تماما دسترسی های ساختتمان رو میده و مقدار mode_get_id اگر true باشد تمام فیلد های فقط ایدی دسترسی ها رو یا نقش ها رو میده ولی اگر false باشد تمام مشخصات دسترسی رو میده بعد میاد میبینه چه دسترسی های نداره
```


```bash
- GetRoleWorld getUserAdmin(mode_get_id [bool]): ?array [static] => (Helper getRoleWorldUser)
# تمام کاربر های که در ساختمان من نقش دارن رو میده اگر mode_get_id true باشد فقط ایدی کاربران رو میده اگر false باشد تمام مشخصات رو میده
```

```bash
- PriceDayPlane price(): int [static] => (Helper)
# میاد قیمت این که اگر یک کاربری وسط پلن جدید اضافه بشه رو محاسبه میکنه و اگر کاربر اضافه بهش باید چقدر پرداخت بشه
```

```bash
- PriceDayPlane newPlanePrice(): int [static] => (Helper)
# محاسبه میکنه که پلن جدید برای روز های باقی مانده و تعداد کاربران حال حاضر چ مقدار باید پرداخت بشه
```


```bash
- GetDataDB get(model) [static] => (Helper)
# میاد بر اساس اون اون مدلیب که میده همه اده های همان ساخحتمان رو میده با اسفتاده از تابع search که قبل این صدا زده بشه میشه search کرد
```

```bash
- GetDataDB search(name, data)->get(model) [static] => (Helper)
# میاد اول با تابع search برسی میکنه ایا نیاز به مستوجو هست یا نه وقتی search بزرای استفاده میشه و بعد میا داز get استفاده میکنه و همون داده های خود همان ساتمان رو میده حالت های مختلفی هم داره برای get  مثل getWhere و getWith و getWhereWith به ترتیب بر اساس یک شرجی که ارای ه هست میاد میگره مقدار های whit هم داره که با ارتباط میده داده های را 
```


```bash
- <x-file-input  name="image" id="fileInput"  class="mx-2" title="برای اپلود تصویر پروفابل در این بخش تصویر را درگ کنید یا در این بخش کلیک کنید" prosId="progressContainer" lineId="progressCircle" textId="progressText"></x-file-input>

# تمونه تگ برای اپلود فایل با درصد
```


```bash
- ReportDataDB 

# برای گزارش کرفتن داده های است
# __constract داره که سه مقدار به ترتیت میگیره اول تاریخ شروع گزارش و تاریخ پایان گزارش و در نهایت مدل مورد نظر برای گزارش
# متتد getAll اول باید بیاد و اون داده ها رو میگیره طبق اون تاریخ های که دادی
# متتد getWorld اول باید بیاد و اون داده ها رو میگیره طبق اون تاریخ های که دادی طبق داده اهی همان ساختمان
# متتد getUser اول باید بیاد و اون داده ها رو میگیره طبق اون تاریخ های که دادی طبق داده اهی همان کاربر
# بعد میشه از دو حالت where استفاده کرد یک whereArray که ارایه یک شرط میگیره و حالت دوم whereSingel(filde, oprator, value) که میاد شرط خاص میگره میشه پشت سرم هم همه رو نوشت و تعداد شرط های زیادی گذاشت
# و در نهایت با تابع getOutput میشه خروجی رو نشون داد و استفاده کرد
```

```bash
-Valid run(mobile, name) [static] => (Helper)
# علاوه بر برسی کردن وافعی بودن شماره این رو هم برسی میکنه که داخل کل دیتابیس شماره ازش نباشه و این که عنوان های خطا و شماره های رد شده و شماره تایید شده رو هم میده
```

```bash
-Valid runBool(mobile, name) [static] => (Helper)
# دقیقا مثل بالای با این فرق که خطا ها و بقیه مقدار ها رو برنمیگردونه و فقط تایید یا رد شدن شماره رو با true و false میده
```


```bash
-Valid runWorld(mobile, name) [static] => (Helper)
# مثل run با این فرث گه داخل خود دیتابیس ساختمان برسی میکنه و خطا ها رو هم نشون میده
```

```bash
-Valid runBoolWorld(mobile, name) [static] => (Helper)
# مثل run با این فرث گه داخل خود دیتابیس ساختمان برسی میکنه و خطا ها رو هم نشون نمیده
```

```bash
-FirstFactor get() [static] => (Helper)
# اخرین فاکتور همان ساخحتمان رو نشون میده ولی اگر فاکتوری نباشه null میده
```

```bash
-OpenUser check(mobile) : bool [static] => (Helper)
# چک میکنه ایا میتونه این کاربر اضافه بشه ساختمان به اطتلاح امانتش باز هست برای جابه حای
```

```bash
-Len String (title) => min:5 max:32
-Len String (elt) => min:5 max:32
-Len String (desc) => min:5 max:1024
```

```bash
-CreateCostUserForIfMode make(array data) : array [static] => (Helper)
# میاد برای حالت if mode هزینه ها رو بر اساس if mode کاربر ها رو مچینه 
```

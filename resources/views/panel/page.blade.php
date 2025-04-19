<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="shortcut icon" href="/lc.png" type="image/x-icon">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>دیجیتال آپارتمان | Digital apartment</title>
        <x-load-page></x-load-page>
        <script src="/pkg/js/jquery.js"></script>
        <link rel="stylesheet" href="/pkg/css/persian-datepicker.min.css"/>
        <script src="/pkg/js/persian-date.min.js"></script>
        <script src="/pkg/js/persian-datepicker.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#date_report_s').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
                $('#date_report_e').persianDatepicker({
                    observer: true,
                    format: 'YYYY-MM-DD',
                    calendar:{
                        persian: {
                            locale: 'fa'
                        }
                    },

                });
            });
        </script>
@if (env('G_A'))
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GKMNYNWHD9"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());

gtag('config', 'G-GKMNYNWHD9');
</script>
@endif
        @vite('resources/css/app.css')
    </head>
    <body>


        <div id="app">
            <div style="display: none" id='page_wifi'>
                <div style="width: 100vw;height: 100vh;z-index: 10000; position: fixed;" class="d-flex justify-content-center align-items-center" >
                    <div style="width: 95%;height: 95%;" class="bg-sa-3 rounded-4 shadow p-3 d-flex justify-content-center align-items-center flex-column bo-sa-1">

                        <img src="/index/wifi.png" style="width: 100px" alt="Error Wifi">

                        <p class="my-font-IYB my-f-18 co-sa-1 my-5 text-center" dir="rtl"><b>به نظر می‌رسد اینترنت شما در دسترس نیست. لطفاً اتصال خود را بررسی کرده و دوباره تلاش کنید.</b></p>
                    </div>
                </div>
            </div>
            <div class="container-fluid">

                <x-menu-pc></x-menu-pc>

            </div>

            @if (hasAlertInWorld() != null)

                <div class="w-100 h-100 box-hiden" style="display: block" @click="view_alert('{{hasAlertInWorld()->id}}')"></div>
                    <div class="new-cost-public" >

                        <div class="page-view-alert page-open bg-white rounded-2 p-2" style="display: block">

                            <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">اطلاعیه جدید برای ساختمان شما</p>
                            <hr>
                            <div class="menu-list-all ">

                                <div>
                                    <p dir="rtl" class="my-font-IYM my-f-12 co-sa-1 mb-1 pb-1 mt-3 text-end">موضوع :‌</p>
                                    <p dir="rtl" class="my-font-IYL my-f-12 co-sa-1 mt-1 pt-1 text-end" style="line-height: 23px">
                                        {{hasAlertInWorld()->title}}
                                    </p>
                                </div>

                                <div>
                                    <p dir="rtl" class="my-font-IYM my-f-12 co-sa-1 mb-1 pb-1 mt-3 text-end">توضیحات :‌</p>
                                    <p dir="rtl" class="my-font-IYL my-f-12 co-sa-1 mt-1 pt-1 text-end" style="line-height: 23px">
                                        {{hasAlertInWorld()->desc}}
                                    </p>
                                </div>
                            </div>
                            <div class="bg-sa-1 text-center co-sa-3 rounded-2 my-2 p-2 my-pointer" @click="cls_img_bill">
                                <span class="d-flex justify-content-between align-items-center" dir="rtl">
                                        <span class="my-font-IYM my-f-11 co-sa-4">تصویر اطلاعیه </span>
                                        <i class="bi bi-arrow-down-up my-f-11 co-sa-4"></i>
                                </span>
                            </div>
                            <div class="view-img-bill">
                                @if (hasAlertInWorld()->image != null)

                                    <div class="d-flex justify-content-center align-items-center">
                                        <img src="/storage/{{hasAlertInWorld()->image}}" style="max-height: 250px" alt="{{hasAlertInWorld()->title}}">
                                    </div>

                                @else
                                    <div>
                                        <div class="text-center my-font-IYM my-1 my-f-12 co-sa-1">تصویر اپلود نشده است</div>
                                    </div>

                                @endif
                            </div>

                            <button type="button" class="btn-sa-vl btn-lg mx-2" @click="view_alert('{{hasAlertInWorld()->id}}')">برسی شد <i class="bi bi-eye my-f-13-i" style="position: relative;top:2px"></i> </button>


                        </div>

                    </div>
                </div>
            @endif

            <div class="w-100 h-100  box-hiden-one z-3" @click="cls_pages"></div>
            <div class="new-cost-public">

                <div class="bo-sa-1 page-open-sm page-error-one-format page-open bg-white rounded-2 p-2" style="z-index: 100;box-shadow: #ff7a7a 0px 0px 5px;">

                    <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
                    <hr>
                    <div class=" p-1" style="max-height: 350px;">
                        <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> امکان آپلود غیر از تصویر وجود ندارد، فرمت های مجاز jpg - png - jpeg </p>
                            <button type="button" class="btn-sa-vvl btn-lg mx-2" id="cls_page_file">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </div>

                </div>

                <div class="bo-sa-1  page-open-sm z-100 page-error-one-size page-open bg-white rounded-2 p-2" style="z-index: 100;box-shadow: #ff7a7a 0px 0px 5px;display: none">

                    <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">خطا در انجام عملیات</p>
                    <hr>
                    <div class=" p-1" style="max-height: 350px;">
                        <p class="my-font-IYL my-f-12" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> امکان آپلود تصویر با حجم بالاتر از 5 مگابایت ممکن نسیت، درصورت نیاز به کم کردن حجم عکس میتواند از این بخش استفاده کنید <a href="https://www.eboo.ir/compress-image" style="color: rgb(196, 127, 0)" target="_block">کم کردن حجم تصویر</a> </p>
                            <button type="button" class="btn-sa-vvl btn-lg mx-2" id="cls_page_file_2">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </div>

                </div>


        </div>

        <x-show-msg></x-show-msg>
    </body>

    <script>


document.addEventListener("DOMContentLoaded", function () {
    function setupUploadProgress(formSelector) {
        document.querySelectorAll(formSelector).forEach(form => {
            let activeUploads = 0;

            const fileInputs = form.querySelectorAll("input[type='file']");
            const submitBtn = form.querySelector("button[type='submit']");
            let originalSubmitHTML = submitBtn ? submitBtn.innerHTML : "";

            fileInputs.forEach((fileInput, index) => {
                const progressContainer = form.querySelectorAll(".progress-container")[index];
                const progressCircle = progressContainer.querySelector(".progress-circle");
                const progressText = progressContainer.querySelector(".progress-text");

                fileInput.addEventListener("change", function () {
                    const file = fileInput.files[0];
                    if (!file) return;

                    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
                    const maxSize = 5 * 1024 * 1024;

                    if (!allowedTypes.includes(file.type)) {
                        $(".page-error-one-format").fadeIn();
                        fileInput.value = "";
                        return;
                    }

                    if (file.size > maxSize) {
                        $(".page-error-one-size").fadeIn();
                        fileInput.value = "";
                        return;
                    }

                    progressContainer.style.display = "flex";
                    activeUploads++;

                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> آپلود...`;
                    }

                    uploadFileWithProgress(file, fileInput.name, progressCircle, progressText, form, () => {
                        activeUploads--;

                        if (activeUploads === 0 && submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalSubmitHTML;
                        }
                    });
                });
            });

            form.addEventListener("submit", function (e) {
                if (activeUploads > 0) {
                    e.preventDefault();
                    alert("لطفا صبر کنید تا فایل‌ها آپلود شوند.");
                }
            });
        });
    }

    function uploadFileWithProgress(file, inputName, progressCircle, progressText, form, onFinish) {
        const formData = new FormData();
        formData.append("file", file);
        formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute("content"));

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "/upload-temp", true);

        xhr.upload.addEventListener("progress", function (e) {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                progressCircle.style.strokeDasharray = `${percent} 100`;
                progressText.textContent = percent + "%";
            }
        });

        xhr.onload = function () {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                const uploadedFileName = response.fileName;

                const hiddenInputName = inputName + "_uploaded_name";
                const hiddenInput = form.querySelector(`input[name="${hiddenInputName}"]`);
                if (hiddenInput) {
                    hiddenInput.value = uploadedFileName;
                }

                progressText.innerHTML = '<i class="bi bi-cloud-check-fill co-sa-5 my-f-18"></i>';
                form.querySelectorAll("input[type='file']").forEach(input => {
                    input.value = "";
                });
            } else {
                alert("خطا در آپلود فایل.");
            }

            if (onFinish) onFinish();
        };

        xhr.onerror = function () {
            alert("خطای شبکه در آپلود.");
            if (onFinish) onFinish();
        };

        xhr.send(formData);
    }

    setupUploadProgress(".upload-form");
});








        $(document).ready(function(){
            $("#cls_page_file").click(function(){
                $('.page-error-one-size').fadeOut()
                $('.page-error-one-format').fadeOut()
            });
            $("#cls_page_file_2").click(function(){
                $('.page-error-one-size').fadeOut()
                $('.page-error-one-format').fadeOut()
            });
            function updateOnlineStatus() {
                if (navigator.onLine) {
                    $('#page_wifi').fadeOut()
                } else {
                    $('#page_wifi').fadeIn()
                }
            }

            // بررسی اولیه هنگام بارگذاری صفحه
            updateOnlineStatus();

            // گوش دادن به تغییرات وضعیت اینترنت
            $(window).on("online offline", updateOnlineStatus);
        });




    </script>

    @vite('resources/js/app.js')
</html>

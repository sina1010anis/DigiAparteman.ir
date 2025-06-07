<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="shortcut icon" href="/lc.png" type="image/x-icon">
        <title>دیجیتال آپارتمان | Digital apartment</title>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        @vite('resources/css/app.css')
    </head>

    <style>
                /* From Uiverse.io by Rudra-M1 */
        .form-container {
        width: 320px;
        border-radius: 0.75rem;
        background-color: #f7f7f7; /* light gray background */
        padding: 2rem;
        color: #333; /* dark gray text */
        }

        .title {
        text-align: center;
        font-size: 1.5rem;
        line-height: 2rem;
        font-weight: 700;
        color: #00698f; /* blue title */
        }

        .form {
        margin-top: 1.5rem;
        }

        .input-group {
        margin-top: 0.25rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        }

        .input-group label {
        display: block;
        color: #666; /* dark gray label */
        margin-bottom: 4px;
        }

        .input-group input {
        width: 100%;
        border-radius: 0.375rem;
        border: 1px solid #ccc; /* light gray border */
        outline: 0;
        background-color: #f7f7f7; /* light gray background */
        padding: 0.75rem 1rem;
        color: #333; /* dark gray text */
        }

        .input-group input:focus {
        border-color: #00698f; /* blue border on focus */
        }

        .forgot {
        display: flex;
        justify-content: flex-end;
        font-size: 0.75rem;
        line-height: 1rem;
        color: #666; /* dark gray forgot password */
        margin: 8px 0 14px 0;
        }

        .forgot a,
        .signup a {
        color: #333; /* dark gray link */
        text-decoration: none;
        font-size: 14px;
        }

        .forgot a:hover,
        .signup a:hover {
        text-decoration: underline #00698f; /* blue underline on hover */
        }

        .sign {
        display: block;
        width: 100%;
        background-color: #00698f; /* blue button */
        padding: 0.75rem;
        text-align: center;
        color: #fff; /* white text */
        border: none;
        border-radius: 0.375rem;
        font-weight: 600;
        }

        .social-message {
        display: flex;
        align-items: center;
        padding-top: 1rem;
        }

        .line {
        height: 1px;
        flex: 1 1 0%;
        background-color: #ccc; /* light gray line */
        }

        .social-message .message {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        color: #666; /* dark gray social message */
        }

        .social-icons {
        display: flex;
        justify-content: center;
        }

        .social-icons .icon {
        border-radius: 0.125rem;
        padding: 0.75rem;
        border: none;
        background-color: transparent;
        margin-left: 8px;
        }

        .social-icons .icon svg {
        height: 1.25rem;
        width: 1.25rem;
        fill: #fff; /* white icon */
        }

        .signup {
        text-align: center;
        font-size: 0.75rem;
        line-height: 1rem;
        color: #666; /* dark gray signup */
        }

    </style>

    <body>

        <x-load-page></x-load-page>

        <div id="app">

            <span class="menu-panel shadow d-flex justify-content-center align-items-center bg-sa-4 my-pointer d-md-none z-3" @click="open_menu_mobile_admin">
                <i class="bi bi-list co-sa-1 my-f-15"></i>
            </span>

            <div class="menu-mobile w-100 bg-sa-4 overflow-y-scroll p-2 z-2" style="height: 100vh;display: none">


                <div class="w-100 h-100 overflow-y-scroll">

                    @foreach ($menus as $menu)

                        <a class="co-sa-1 my-f-10 d-block p-3 text-end my-font-IYM text-decoration-none" dir="rtl" href="{{route('admin.'.$menu->href, ['token' => myAdmin()->token])}}">{{$menu->name}}</a>

                    @endforeach
                                                <a class="co-sa-1 my-f-10 d-block p-3 text-end my-font-IYM text-decoration-none" dir="rtl" href="{{route('admin.file.show', ['token' => myAdmin()->token])}}">مدیریت فایل</a>

                </div>

            </div>

            <div class="container-fluid">

                <div class="row m-0 p-0">

                    <div class="col-12 col-md-10 bg-sa-3" style="height: 100vh">
                        <div class="w-100 h-100 overflow-y-scroll p-2">

                            @yield('index')

                        </div>
                    </div>

                    <div class="col-2 d-none d-md-grid bg-sa-4 overflow-y-scroll" style="height: 100vh">

                        <div class="w-100 h-100 overflow-y-scroll">

                            @foreach ($menus as $menu)

                                <a class="co-sa-1 my-f-10 d-block p-3 text-end my-font-IYM text-decoration-none" dir="rtl" href="{{route('admin.'.$menu->href, ['token' => myAdmin()->token])}}">{{$menu->name}}</a>

                            @endforeach
                                                <a class="co-sa-1 my-f-10 d-block p-3 text-end my-font-IYM text-decoration-none" dir="rtl" href="{{route('admin.file.show', ['token' => myAdmin()->token])}}">مدیریت فایل</a>

                        </div>

                    </div>
                </div>
            </div>


        </div>



        <x-show-msg></x-show-msg>

    </body>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function setupUploadProgress(formSelector) {
                document.querySelectorAll(formSelector).forEach(form => {
                    const fileInputs = form.querySelectorAll("input[type='file']");

                    fileInputs.forEach((fileInput, index) => {
                        const progressContainer = form.querySelectorAll(".progress-container")[index];
                        const progressCircle = progressContainer.querySelector(".progress-circle");
                        const progressText = progressContainer.querySelector(".progress-text");

                        if (!fileInput || !progressContainer || !progressCircle || !progressText) return;

                        fileInput.setAttribute('multiple', false); // جلوگیری از انتخاب چندین فایل

                        fileInput.addEventListener("change", function () {
                            const file = fileInput.files[0];
                            if (!file) return;

                            // چک کردن فرمت فایل
                            var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
                            if (!allowedTypes.includes(file.type)) {
                                $(".box-hiden-one").fadeIn();
                                $(".page-error-one-format").fadeIn();

                                // alert('فقط فایل‌های تصویری (PNG, JPG, JPEG, GIF) مجاز هستند.');
                                fileInput.value = "";
                                progressContainer.style.display = "none";
                                return;
                            }

                            // چک کردن حجم فایل (حداکثر 5 مگابایت)
                            var maxSize = 5 * 1024 * 1024; // 5MB
                            if (file.size > maxSize) {
                                $(".box-hiden-one").fadeIn();
                                $(".page-error-one-size").fadeIn();
                                fileInput.value = "";
                                progressContainer.style.display = "none";
                                return;
                            }

                            progressContainer.style.display = "flex"; // نمایش پروگرس بار
                        });

                        form.addEventListener("submit", function (event) {
                            event.preventDefault();

                            const file = fileInput.files[0];

                            if (!file) {
                                form.submit();
                                return;
                            }

                            const totalSize = file.size;
                            let uploaded = 0;

                            const interval = setInterval(() => {
                                uploaded += totalSize / 50;
                                let percentComplete = Math.min(Math.round((uploaded / totalSize) * 100), 100);
                                progressCircle.style.strokeDasharray = `${percentComplete} 100`;
                                progressText.textContent = percentComplete + "%";

                                if (percentComplete >= 100) {
                                    clearInterval(interval);
                                    setTimeout(() => form.submit(), 500);
                                }
                            }, 100);
                        });
                    });
                });
            }

            setupUploadProgress(".upload-form");
        });

        $(document).ready(function(){
            $("#cls_page_file").click(function(){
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

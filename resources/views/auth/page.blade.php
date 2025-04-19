<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عضویت | ورود</title>
    <link rel="shortcut icon" href="/lc.png" type="image/x-icon">
    @vite('resources/css/app.css')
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
    <style>

        body {
            margin: 0;
            padding: 0;
            /* background-color: #000000!important; */
            overflow: hidden;
            position: relative;
            height: 100vh;
        }



        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
            animation: moveOrange 6s infinite ease-in-out alternate;
        }

        .circle.orange {
            background-color: #ffa500;
            width: 500px;
            height: 500px;
            top: -50px;
            left: 10%;
            animation-name: moveOrange;
        }

        .circle.blue {
            background-color: #004aad;
            width: 600px;
            height: 600px;
            bottom: -100px;
            left: -15%;
            animation: moveBlue 15s infinite ease-in-out alternate;
        }

        @keyframes moveOrange {
            0% {
                top: -50px;
                left: 10%;
            }
            50% {
                top: 40%;
                left: 45%;
            }
            100% {
                top: -50px;
                left: 10%;
            }
        }

        @keyframes moveBlue {
            0% {
                bottom: -100px;
                left: -15%;
            }
            100% {
                bottom: 80%;
                left: 80%;
            }
        }

        .expired-page {
            position: relative;
            z-index: 1;
            background-color: rgba(137, 137, 137, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            width: 95%;
            height: 98%;
            margin: auto;
            height: 80%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #004aad;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: #333333;
        }

        button {
            background-color: #ffa500;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease!important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        button:hover {
            background-color: #e69600;
            transform: scale(1.1);
        }

    </style>

</head>
    <body>

        <x-load-page></x-load-page>
        <div id="app">
            @if (request()->path() == 'register' and !session()->has('has_admin_world'))
                <div class="page-alert-for-register"></div>
                <div class="new-cost-public-page-register-new page-open bg-white rounded-2 p-2" style="display: block">

                    <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">اخطار</p>
                    <hr>
                    <div class=" p-1" style="max-height: 100%;">
                        <p class="my-font-IYL my-f-12 text-js text-ju" dir="rtl" style="color: rgb(255, 0, 0)"><i class="bi bi-exclamation-diamond mx-1 my-f-15-i"></i> در صورتی که مدیر ساختمان هستید، لطفاً برای ثبت‌نام اقدام کنید. در غیر این صورت، مدیر ساختمان پس از ثبت مشخصات ساختمان، اطلاعات ساکنین را وارد خواهد کرد و شما می‌توانید با استفاده از شماره همراه خود از بخش «ورود» وارد سامانه شوید.</p>
                        <button type="button" class="btn-sa-vl btn-lg mx-2" @click="cls_pages_register">متوجه شدم <i class="bi bi-check my-f-13-i" style="position: relative;top:2px"></i> </button>
                    </div>

                </div>
            @endif
            <div class="background">
                <div class="circle orange" style="filter: blur(80px);"></div>
                <div class="circle blue" style="filter: blur(80px);"></div>
            </div>
            <div style="width: 100%;height: 100vh;" class="d-flex justify-content-center align-items-center">

                @yield('index')
            </div>
        </div>
    </body>

    @vite('resources/js/app.js')
</html>


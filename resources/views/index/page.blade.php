<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="دیجیتال آپارتمان - نرم‌افزار مدیریت شارژ و هزینه‌ها برای ساختمان‌ها">
    <meta name="keywords" content="نرم‌افزار, مدیریت, شارژ, هزینه‌ها, دیجیتال آپارتمان, ساختمان, مدیریت مالی">
    <meta name="author" content="دیجیتال آپارتمان">
    <title>دیجیتال آپارتمان | Digital apartment</title>
    <link rel="shortcut icon" href="/lc.png" type="image/x-icon">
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
            @vite('resources/css/app.css')

</head>
    <body style="background-color: #F6EFE9" class="overflow-x-hidden">

        <x-load-page></x-load-page>
        <div id="app" class="position-relative">
            <div class="container-xxl p-0 m-0 mx-auto">
                <div class="row p-0 m-0">
                    <x-header></x-header>
                        @yield('index')
                    <x-foter></x-foter>
                </div>
            </div>
            <x-btn-help></x-btn-help>
        </div>
    </body>

    @vite('resources/js/app.js')


<!-- Google tag (gtag.js) -->


</html>

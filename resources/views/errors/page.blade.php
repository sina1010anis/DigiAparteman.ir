<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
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
            background-color: #ff0000;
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
    <div class="background">
        <div class="circle orange" style="filter: blur(80px);"></div>
        <div class="circle blue" style="filter: blur(80px);"></div>
    </div>
    <div id="app">

        <div style="width: 100%;height: 100vh" class="d-flex justify-content-center align-items-center">

            <div style="width: 90%;height: 90%;background-color: rgba(208, 208, 208, 0.5);z-index: 3;" class="rounded-4 p-4 shadow d-flex justify-content-center align-items-center flex-column position-relative">

                <div class="d-flex justify-content-end align-items-end w-100 position-absolute" style="top: 20px;right: 20px;">
                    <img src="/lct.png" alt="Logo Error Page" style="height: 45px">
                </div>

                <div class="container-error">
                    <div class="circle-error my-font-IYB n-s">@yield('code')</div>
                    <div class="small-circle-error one-error"></div>
                    <div class="small-circle-error two-error"></div>
                    <div class="x-mark-error"></div>
                </div>

                <div class="error-text-error">@yield('body')</div>

            </div>

        </div>

    </div>
</body>
@vite('resources/js/app.js')

</html>
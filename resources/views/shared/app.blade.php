<!doctype html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title')</title>

        @vite(['resources/sass/app.scss', 'resources/js/app.js'])

        <style>

            body {
                direction: rtl;/
                font-family: 'Tajawal', sans-serif;
                margin: 0;
                background-image: url("{{asset('images/pattern.jpeg')}}");
                background-repeat: repeat;
                background-attachment: fixed;
            }

            .header {
                background-color: #324969;
                color: white;
                height: 90px;
                border-bottom: 5px solid #c5a059;
                padding: 0 40px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1)
            }

            .header-container {
                display: flex;
                flex-direction:row;
                justify-content: flex-start;
                align-items: center;
                height: 100%;
            }

            .right-section {
                display: flex;
                align-items: center;
                gap: 5px;

            }

            .logo-link {
                display: block;
            }

            .justice-logo {
                height: 85px;
                width: auto;
                background-color: white;
                padding: 5px;
                border-radius: 5px;
            }

            .user-info {
                font-size: 13px;
                color: #c5a059;
                font-weight: bold;
            }

            .middle-section {
                text-align: center;
            }

            .project-title h1 {
                font-size: 26px;
                margin: 0;
                color: #f1f1f1;
                text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
                font-weight: 900;
            }

            .left-section {
                display: flex;
                align-items: center;
            }

            .main-nav ul {
                list-style: none;
                margin: 0;
                padding: 0;
                display: flex;
                gap: 25px;
            }

            .main-nav ul li a {
                color: #c5a059;
                text-decoration: none;
                font-size: 16px;
                font-weight: bold;
                padding: 5px 10px;
                border-radius: 4px;
                transition: 0.3s all ease;
            }

            .main-nav ul li a:hover {
                color: #1a2a40;
                background-color: #c5a059;
            }

            .main-body {
                display: flex;
                min-height: calc(100vh - 170px);
            }

            .menu {
                width: 200px;
                background-image: url("{{asset('images/pattern.jpeg')}}");
                border-left: 3px solid #c5a059;
                padding: 20px 10px;
                display: block;
                box-shadow: 2px 0 5px rgba(0,0,0,0.05);
            }

            .content {
                flex: 1;
                padding: 30px;
            }

            .welcome-card {
                background-color: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                border-right: 5px solid #1a2a40;
            }

            .footer {
                background-color: #1a2a40;
                color: white;
                text-align: center;
                padding: 10px;
                border-top: 2px solid #c5a059;
            }
        </style>
    </head>
    <body>
        <div class='app'>
            <div class='header'>
                <div class='header-container'>
                    <div class='right-section'>
                        <a href="{{ route('dashboard') }}" class="logo-link">
                            <img src="{{ asset('images/justice_logo.jpeg') }}"  class="justice-logo">
                        </a>
                        <div class='left-section'>
                            <nav class="main-nav">

                            </nav>
                        </div>
                    </div>
                    <div class='middle-section'>
                        <div class="project-title">
                            <h1>نظام تدبير الاعتقالات وتخفيض العقوبات</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-body">
            <div class='menu'>
                @yield('menu')
            </div>
                <div class='content'>
                    @include('partial._messages')
                    @yield('content')
                </div>
            </div>

            <div class='footer'>المملكة المغربية - وزارة العدل © 2026</div>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Remos eCommerce admin Dashboard HTML Template' }}</title>
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/animate.min.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/animation.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-select.min.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">

        <!-- Font -->
        <link rel="stylesheet" href="{{asset('assets/font/fonts.css')}}">

        <!-- Icon -->
        <link rel="stylesheet" href="{{asset('assets/icon/style.css')}}">

        <!-- Favicon and Touch Icons  -->
        <link rel="shortcut icon" href="{{asset('clients/assets/images/logo-sukrani3.png')}}">
        <link rel="apple-touch-icon-precomposed" href="{{asset('assets/images/favicon.png')}}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <script src="https://cdn.tiny.cloud/1/3xwcpwxavpoajgu2hfs7qpnr7ml9wqoe9xgdtqoqtsowk771/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
        @livewireStyles
        @stack('styles')
    </head>
    <body>
        {{--{{ $slot }}--}}
        <!-- #wrapper -->
        <div id="wrapper">
            <!-- #page -->
            <div id="page" class="">
                <!-- layout-wrap -->
                <div class="layout-wrap">
                    <!-- preload -->
                    {{--<div id="preload" class="preload-container">
                        <div class="preloading">
                            <span></span>
                        </div>
                    </div>--}}
                    <!-- /preload -->
                    <!-- section-menu-left -->
                    <div class="section-menu-left">
                        @include('components.layouts.aside')
                    </div>
                    <!-- /section-menu-left -->
                    <!-- section-content-right -->
                    <div class="section-content-right">
                        <!-- header-dashboard -->
                        <div class="header-dashboard">
                            @include('components.layouts.header')
                        </div>
                        <div class="main-content">
                            <div class="main-content-inner">
                                {{ $slot }}
                            </div>
                            <div class="bottom-page">
                                <div class="body-text">Copyright © 2024 Shukrani. Réalisé  </div>
                                <i class="icon-heart"></i>
                                <div class="body-text">par <a href="https://themeforest.net/user/themesflat/portfolio">Raynis</a> Tout droit réservé.</div>
                            </div>
                            <!-- /bottom-page -->
                        </div>
                        <!-- /main-content -->
                    </div>
                    <!-- /section-content-right -->
                </div>
                <!-- /layout-wrap -->
            </div>
            <!-- /#page -->
        </div>
        <!-- /#wrapper -->

        <!-- Javascript -->
        <script src="{{asset('assets/js/jquery.min.js')}}"></script>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

        <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
        <script src="{{asset('assets/js/bootstrap-select.min.js')}}"></script>
        <script src="{{asset('assets/js/zoom.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/apexcharts.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/line-chart-1.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/line-chart-2.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/line-chart-3.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/line-chart-4.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/line-chart-5.js')}}"></script>
        <script src="{{asset('assets/js/apexcharts/line-chart-6.js')}}"></script>
        <!-- <script src="js/switcher.js"></script> -->
        <script src="{{asset('assets/js/theme-settings.js')}}"></script>
        <script src="{{asset('assets/js/main.js')}}"></script>

        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @stack('scripts')
    </body>
</html>

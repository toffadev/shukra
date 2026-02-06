<!doctype html>
<html class="no-js" lang="en" xmlns:livewire="http://www.w3.org/1999/html">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Shukrani</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('clients/assets/images/logo-sukrani3.png')}}">
    <!-- CSS
	============================================ -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('clients/assets/css/bootstrap.min.css')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Icon Font CSS -->
    <link rel="stylesheet" href="{{asset('clients/assets/css/icon-font.min.css')}}">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="{{asset('clients/assets/css/plugins.css')}}">

    <!-- Helper CSS -->
    <link rel="stylesheet" href="{{asset('clients/assets/css/helper.css')}}">

    <!-- Main Style CSS -->
    <link rel="stylesheet" href="{{asset('clients/assets/css/style.css')}}">

    <!-- Modernizer JS -->
    <script src="{{asset('clients/assets/js/vendor/modernizr-3.11.2.min.js')}}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>



    @livewireStyles
    @stack('styles')
</head>

<body>

<div class="main-wrapper">

    <!-- Header Section Start -->
    <div class="header-section section">
        <livewire:clients.header />
        {{--@livewire('clients.header')--}}
    </div><!-- Header Section End -->

       @yield('content')

    <!-- Brand Section Start -->
    <div class="brand-section section section-padding pt-0">
        @if(Route::currentRouteName() == "index")

         @include('composants.layouts.brand')

        @endif
    </div><!-- Brand Section End -->

    @include('composants.layouts.footer')

</div>

<!-- JS
============================================ -->

<!-- jQuery JS -->
<script src="{{asset('clients/assets/js/vendor/jquery-3.6.0.min.js')}}"></script>
<!-- Migrate JS -->
<script src="{{asset('clients/assets/js/vendor/jquery-migrate-3.3.2.min.js')}}"></script>
<!-- Bootstrap JS -->
<script src="{{asset('clients/assets/js/bootstrap.bundle.min.js')}}"></script>
<!-- Plugins JS -->
<script src="{{asset('clients/assets/js/plugins.js')}}"></script>
<!-- Main JS -->
<script src="{{asset('clients/assets/js/main.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>


@livewireScripts
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>

</html>

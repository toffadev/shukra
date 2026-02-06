<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Jadusona - eCommerce Baby shop Bootstrap5 Template</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('clients/assets/images/favicon.ico')}}">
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    @laravelTelInputStyles


    @livewireStyles
    @stack('styles')
</head>

<body>

<div class="main-wrapper">

    <!-- Header Section Start -->
    <div class="header-section section">
        {{--@livewire('clients.header')--}}
        <livewire:clients.header />

    </div><!-- Header Section End -->

    {{ $slot }}


    <!-- Brand Section Start -->
    {{--<div class="brand-section section section-padding pt-0">
        @include('composants.layouts.brand')
    </div>--}}
    <!-- Brand Section End -->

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
<script src="https://js.stripe.com/v3/"></script>

@laravelTelInputScripts

@livewireScripts
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>

</html>

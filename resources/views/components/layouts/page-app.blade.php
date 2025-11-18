<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">

<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'>
    <title>{{ $siteTitle ?? ($title ?? 'Page Title') }}</title>
    <meta name="description" content="{{ $siteDescription }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    @stack('meta_tags')
    <!-- Theme Style -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

    <!-- Favicon and Touch Icons  -->
    @if ($siteLogo)
        <link rel="shortcut icon" href="{{ asset('storage/' . $siteLogo) }}">
        <link rel="apple-touch-icon-precomposed" href="{{ asset('storage/' . $siteLogo) }}">
    @else
        <link rel="shortcut icon" href="assets/images/logo/favicon.png">
        <link rel="apple-touch-icon-precomposed" href="{{ asset('assets/images/logo/logo.svg') }}">
    @endif

    @stack('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/nice-select.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/rtl.css') }}">

    @livewireStyles
</head>

<body class="body counter-scroll">
    <!-- /#page -->
    <div id="wrapper">
        @include('livewire.front.page.page-header')

        {{ $slot }}
    </div>
    <!-- /#page -->

    <!-- Button Top -->
    <a id="scroll-top" class="button-go"></a>
    <!-- Button Top -->

    @include('components.layouts.footer')

    <!-- Modal Registration code kept as is -->
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" tabindex="-1">
        <!-- ... existing modal code ... -->
    </div>

    <!-- Javascript -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-countTo.js') }}"></script>
    <script src="{{ asset('assets/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/js/magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>

    @stack('footer_js')

    <script src="{{ asset('assets/js/main.js') }}"></script>

    @livewireScripts
</body>

</html>

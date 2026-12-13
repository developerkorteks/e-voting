<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        @include('landing.layouts.head')
    </head>

    <body>
        <!-- ========================= [ Loader Section Start ] ========================= -->
        <div class="preloader" id="preloader">
            <div class="loader">
                <img src="{{ asset('landing/images/header/loader.svg') }}" alt="loader">
            </div>
        </div>
        <!-- ========================= [ Loader Section Exit ] ========================= -->

        <!-- ========================= [ Header Section Start ] ========================= -->
        @include('landing.layouts.header')
        <!-- ========================= [ Header Section Exit ] ========================= -->

        <div class="js-scroll">
            @yield('content')

            <!-- ========================= [ Footer Section Start ] ========================= -->
            @include('landing.layouts.footer')
            <!-- ========================= [ Footer Section Exit ] ========================= -->
        </div>

        <div class="bottom-line-scotter"></div>
        <a href="#" id="scroll"><i class="ri-arrow-up-s-line"></i></a>

        <!-- ====================== [ Modals Container ] ========================= -->
        @stack('modals')

        <!-- ====================== [ Scripts File ] ========================= -->
        @include('landing.layouts.script')
    </body> 
</html>

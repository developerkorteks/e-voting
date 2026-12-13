<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        @include('admin.layouts.head')
    </head>

    <body id="body" class="auth-page" style="background-image: url('{{ asset('admin-assets/images/p-1.png') }}'); background-size: cover; background-position: center center;">
        <div class="container-md">
            @yield('content')
        </div>

        @include('admin.layouts.script')
    </body>

</html>

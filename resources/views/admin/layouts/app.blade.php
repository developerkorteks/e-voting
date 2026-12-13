<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        @include('admin.layouts.head')
    </head>

    <body id="body" class="dark-sidebar">
        @include('admin.layouts.sidebar')

        @include('admin.layouts.topbar')

        <div class="page-wrapper">
            <div class="page-content-tab">
                <div class="container-fluid">
                    @yield('content')
                </div>

                @include('admin.layouts.footer')
            </div>
        </div>

        @stack('modals')

        @include('admin.layouts.script')
    </body>

</html>

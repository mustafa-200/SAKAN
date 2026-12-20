<!DOCTYPE html>
<html lang="ar" dir="rtl">
@include('Dashboard.layout.head')

<body class="hold-transition sidebar-mini layout-fixed sakani-admin">
    <div class="wrapper">
        @include('Dashboard.layout.nav')
        @include('Dashboard.layout.sidpar')
        @include('Dashboard.layout.header')

        @yield('content')

        @include('Dashboard.layout.footer')
        @include('Dashboard.layout.control-sidebar')
    </div>
    @include('Dashboard.layout.scripts')
</body>

</html>

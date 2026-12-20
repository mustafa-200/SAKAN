<!DOCTYPE html>
<html lang="ar" dir="rtl">
    @include('theme.layout.head')
<body class="sk-body @yield('body-class')">
    <a class="sk-skip" href="#main">تخطي إلى المحتوى</a>
    @include('theme.layout.nav')
    <main id="main">
        @yield('content')
    </main>
    @include('theme.layout.footer')
    @include('theme.partials.assistant')
    @include('theme.layout.scrpits')
    @stack('scripts')
</body>
</html>

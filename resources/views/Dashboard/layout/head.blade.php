<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'لوحة التحكم') | سكني</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/sakani-favicon.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('dash-assets') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style (AdminLTE 3 + Bootstrap 4) -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('dash-assets') }}/plugins/summernote/summernote-bs4.css">
    <!-- Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    {{-- كان هنا شرط يحمّل Bootstrap 4.2.1 من CDN مرة ثانية فوق AdminLTE إذا
         صارت اللغة عربية، فيكسر تنسيق القالب. قلب RTL والهوية في ملف سكني
         التالي، ويُحمَّل أخيرًا عمدًا. --}}

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    {{-- تنسيقات صفحة بعينها (الخريطة مثلًا)، قبل ملف سكني عشان قواعده تكسب --}}
    @yield('styles')
    <!-- سكني: الهوية و RTL فوق AdminLTE -->
    <link rel="stylesheet" href="{{ asset('css/sakani-dashboard.css') }}">
</head>

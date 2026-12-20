<!-- jQuery -->
    <script src="{{ asset('dash-assets') }}/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('dash-assets') }}/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    {{-- حُذفت نسخة Bootstrap 4.2.1 من CDN: كانت تُحمَّل فوق نسخة المشروع
         المحلية التالية، فتتضارب النوافذ والقوائم بين نسختين. --}}
    <!-- Bootstrap 4 -->
    <script src="{{ asset('dash-assets') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="{{ asset('dash-assets') }}/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="{{ asset('dash-assets') }}/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="{{ asset('dash-assets') }}/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="{{ asset('dash-assets') }}/plugins/jqvmap/maps/jquery.vmap.world.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('dash-assets') }}/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="{{ asset('dash-assets') }}/plugins/moment/moment.min.js"></script>
    <script src="{{ asset('dash-assets') }}/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('dash-assets') }}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js">
    </script>
    <!-- Summernote -->
    <script src="{{ asset('dash-assets') }}/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('dash-assets') }}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dash-assets') }}/dist/js/adminlte.js"></script>
    {{-- حُذف dist/js/pages/dashboard.js و dist/js/demo.js: ملفا ديمو من القالب،
         الأول يرمي خطأ في كل صفحة لأنه يبحث عن رسوم غير موجودة
         (revenue-chart-canvas) وبأرقام وهمية، والثاني إعدادات عرض القالب. --}}

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @yield('script')
    <!-- سكني: بحث الجداول، معاينة الصور، كلمة السر، تأكيد الحذف، منع الإرسال المزدوج -->
    <script src="{{ asset('js/sakani-dashboard.js') }}"></script>

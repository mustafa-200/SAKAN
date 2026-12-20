<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="sk-page-head">
                <h1>@yield('headName')</h1>
                <nav aria-label="مسار التنقّل">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">@yield('pageName', 'لوحة التحكم')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@yield('headName')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    {{-- رسائل النجاح والخطأ في مكان واحد لكل الصفحات، بدل تكرار النجاح فقط
         في بعض الصفحات وضياع رسالة الخطأ (مثل فشل حذف صورة عقار). --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible sk-flash" role="status">
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق الرسالة"><span aria-hidden="true">×</span></button>
            <i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible sk-flash" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق الرسالة"><span aria-hidden="true">×</span></button>
            <i class="fas fa-exclamation-circle" aria-hidden="true"></i> {{ session('error') }}
        </div>
    @endif

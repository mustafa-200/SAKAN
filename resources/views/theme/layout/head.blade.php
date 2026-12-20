<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="سكني — سكن طلاب في بني سويف من المالك مباشرة، وخدمات المدينة القريبة منك.">
    <title>@yield('title', 'سكن طلاب بني سويف') | سكني</title>
    <link rel="stylesheet" href="{{ asset('assets') }}/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/sakani-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    {{-- بعد CSS القالب القديم حتى تكسب تحسينات الواجهة --}}
    <link rel="stylesheet" href="{{ asset('css/sakani-site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sakani-student.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakani-assistant.css') }}">
    @stack('styles')
</head>

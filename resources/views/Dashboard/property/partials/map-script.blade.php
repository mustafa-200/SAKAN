{{-- خريطة اختيار الموقع. لو مكتبة الخريطة أو ملفنا ما حمّلش لأي سبب
     (نت مقطوع مثلًا)، النموذج يفضل شغال وحقلا الإحداثيات قابلين للكتابة. --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="{{ asset('assets/map.js') }}"></script>
<script>
    (function () {
        'use strict';

        var el = document.getElementById('property-map');
        var latInput = document.getElementById('latitude');
        var lngInput = document.getElementById('longitude');
        var fallback = document.getElementById('property-map-fallback');
        if (!el || !latInput || !lngInput) return;

        function showFallback() {
            el.hidden = true;
            if (fallback) fallback.hidden = false;
        }

        if (!window.L || !window.SakaniMap || typeof window.SakaniMap.picker !== 'function') {
            showFallback();
            return;
        }

        // القيمة الأولية من الحقل نفسه، فتغطي المحفوظة وold() بعد خطأ تحقق
        var lat = parseFloat(latInput.value);
        var lng = parseFloat(lngInput.value);

        try {
            // العناصر نفسها، ولو الخريطة ما اشتغلتش بترجع قيمة فاضية
            var picker = window.SakaniMap.picker(el, {
                latInput: latInput,
                lngInput: lngInput,
                lat: isFinite(lat) ? lat : null,
                lng: isFinite(lng) ? lng : null
            });
            if (!picker) showFallback();
        } catch (error) {
            showFallback();
        }
    })();
</script>

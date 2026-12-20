/*
 * خريطة سكني المشتركة للموقع ولوحة التحكم.
 * الصفحة اللي تستخدمها لازم تحمّل مكتبة الخرائط قبل الملف ده.
 * لو المكتبة ما اتحمّلتش (النت مقطوع مثلًا) الصفحة بتكمل عادي
 * وبيظهر مكان الخريطة رسالة هادية بدل ما يحصل خطأ.
 *
 * عرض مكان سكن:
 *   SakaniMap.show('property-map', 29.0661, 31.0994, 'اسم السكن');
 *
 * اختيار مكان في نموذج إضافة أو تعديل سكن:
 *   SakaniMap.picker('property-map', {
 *     latInput: 'latitude',
 *     lngInput: 'longitude'
 *   });
 *
 * في الاختيار: دوس على الخريطة أو اسحب العلامة، والحقلين بيتحدّثوا.
 * القيم الأولية بتتاخد من الحقلين، أو من القيم اللي تتبعت في الخيارات.
 * لو ما فيش قيمة، الخريطة بتفتح على بني سويف والحقلين بيفضلوا
 * فاضيين لحد ما المستخدم يختار مكان بنفسه.
 * الدالتين بيرجعوا الخريطة وعلامتها، أو قيمة فاضية لو ما اشتغلتش.
 * حاوية الخريطة لازم يكون لها ارتفاع في ستايل الصفحة.
 */
(function () {
    'use strict';

    var BENI_SUEF = [29.0661, 31.0994];
    var TILE_URL = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
    var ICON_PATH = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/';

    function element(ref) {
        if (!ref) return null;
        return typeof ref === 'string' ? document.getElementById(ref) : ref;
    }

    // إحداثيات صالحة فعلًا، وصفر وصفر معناها ما فيش مكان متسجل
    function point(lat, lng) {
        lat = parseFloat(lat);
        lng = parseFloat(lng);
        if (!isFinite(lat) || !isFinite(lng)) return null;
        if (lat < -90 || lat > 90 || lng < -180 || lng > 180) return null;
        if (lat === 0 && lng === 0) return null;
        return [lat, lng];
    }

    function fallback(el, text) {
        el.classList.add('sk-map--failed');
        el.innerHTML = '';
        var note = document.createElement('p');
        note.className = 'sk-map-note';
        note.textContent = text;
        el.appendChild(note);
        return null;
    }

    function createMap(el, center, zoom) {
        if (typeof window.L === 'undefined') {
            return fallback(el, 'الخريطة ما اتحمّلتش دلوقتي. جرّب تاني لما النت يرجع.');
        }
        L.Icon.Default.imagePath = ICON_PATH;

        var map = L.map(el, { scrollWheelZoom: false }).setView(center, zoom);
        var tiles = L.tileLayer(TILE_URL, {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
        }).addTo(map);

        // المكتبة اتحمّلت بس صور الخريطة نفسها ما وصلتش
        var warned = false;
        tiles.on('tileerror', function () {
            if (warned) return;
            warned = true;
            var note = document.createElement('p');
            note.className = 'sk-map-note sk-map-note--over';
            note.textContent = 'الخريطة مش ظاهرة كاملة دلوقتي، ممكن النت يكون بطيء.';
            el.appendChild(note);
        });

        // عجلة الماوس تشتغل بعد أول دوسة، عشان ما تعطلش تمرير الصفحة
        map.on('click focus', function () { map.scrollWheelZoom.enable(); });
        return map;
    }

    function show(ref, lat, lng, title) {
        var el = element(ref);
        if (!el) return null;

        var place = point(lat, lng);
        if (!place) return fallback(el, 'مكان السكن ده مش متسجل على الخريطة بعد.');

        var map = createMap(el, place, 15);
        if (!map) return null;

        var marker = L.marker(place).addTo(map);
        if (title) marker.bindPopup(String(title));
        return { map: map, marker: marker };
    }

    function picker(ref, options) {
        var el = element(ref);
        if (!el) return null;
        options = options || {};

        var latInput = element(options.latInput);
        var lngInput = element(options.lngInput);
        var saved = point(
            options.lat !== undefined ? options.lat : (latInput && latInput.value),
            options.lng !== undefined ? options.lng : (lngInput && lngInput.value)
        );

        var map = createMap(el, saved || BENI_SUEF, options.zoom || (saved ? 15 : 13));
        if (!map) return null;

        var marker = L.marker(saved || BENI_SUEF, { draggable: true }).addTo(map);

        function save(latlng) {
            marker.setLatLng(latlng);
            if (latInput) latInput.value = latlng.lat.toFixed(7);
            if (lngInput) lngInput.value = latlng.lng.toFixed(7);
            if (typeof options.onChange === 'function') options.onChange(latlng.lat, latlng.lng);
        }

        map.on('click', function (event) { save(event.latlng); });
        marker.on('dragend', function () { save(marker.getLatLng()); });
        return { map: map, marker: marker };
    }

    window.SakaniMap = { show: show, picker: picker };
})();

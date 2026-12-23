/*
 * RuangPadang — perilaku UI bersama (dimuat di layout publik & dashboard).
 *  [data-map-view]    peta Leaflet berisi marker (data-markers = JSON [{lat,lng,nama,jenis,url,gambar,kategori,rating}])
 *  [data-map-picker]  peta pemilih koordinat (data-lat-input, data-lng-input)
 *  [data-gallery]     galeri foto (thumb → foto utama)
 *  input[data-preview] pratinjau foto sebelum unggah
 *  form[data-confirm] konfirmasi sebelum submit
 */
(function () {
    'use strict';
    var PADANG = [-0.9492, 100.3543];
    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    };

    function pin(jenis) {
        return L.divIcon({ className: '', html: '<div class="rp-pin rp-pin-' + (jenis || 'wisata') + '"></div>', iconSize: [28, 28], iconAnchor: [14, 28], popupAnchor: [0, -26] });
    }

    function tile(map) {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap'
        }).addTo(map);
    }

    function initMapView(el) {
        if (el.dataset.ready) return;
        el.dataset.ready = '1';
        var markers = [];
        try { markers = JSON.parse(el.dataset.markers || '[]'); } catch (e) { markers = []; }
        var map = L.map(el, { scrollWheelZoom: false }).setView(PADANG, parseInt(el.dataset.zoom || '13', 10));
        tile(map);
        var bounds = [];
        markers.forEach(function (m) {
            var lat = parseFloat(m.lat), lng = parseFloat(m.lng);
            if (isNaN(lat) || isNaN(lng)) return;
            var html = '<div class="rp-map-popup">' + (m.gambar ? '<img src="' + esc(m.gambar) + '" alt="">' : '') +
                '<b>' + esc(m.nama) + '</b>' + (m.kategori ? '<small>' + esc(m.kategori) + '</small>' : '') +
                (m.rating ? '<small> · ★ ' + esc(Number(m.rating).toFixed(1)) + '</small>' : '') +
                (m.url ? '<br><a href="' + esc(m.url) + '">Lihat detail →</a>' : '') + '</div>';
            L.marker([lat, lng], { icon: pin(m.jenis) }).addTo(map).bindPopup(html);
            bounds.push([lat, lng]);
        });
        if (bounds.length > 1) map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
        else if (bounds.length === 1) map.setView(bounds[0], parseInt(el.dataset.zoom || '15', 10));
        setTimeout(function () { map.invalidateSize(); }, 200);
    }

    function initPicker(el) {
        if (el.dataset.ready) return;
        el.dataset.ready = '1';
        var latIn = document.querySelector(el.dataset.latInput), lngIn = document.querySelector(el.dataset.lngInput);
        var lat = parseFloat(latIn && latIn.value), lng = parseFloat(lngIn && lngIn.value);
        var has = !isNaN(lat) && !isNaN(lng);
        var map = L.map(el).setView(has ? [lat, lng] : PADANG, has ? 16 : 13);
        tile(map);
        var mk = has ? L.marker([lat, lng], { draggable: true, icon: pin(el.dataset.jenis) }).addTo(map) : null;
        function set(ll) {
            if (latIn) latIn.value = ll.lat.toFixed(7);
            if (lngIn) lngIn.value = ll.lng.toFixed(7);
        }
        function place(ll) {
            if (!mk) {
                mk = L.marker(ll, { draggable: true, icon: pin(el.dataset.jenis) }).addTo(map);
                mk.on('dragend', function () { set(mk.getLatLng()); });
            } else mk.setLatLng(ll);
            set(ll);
        }
        if (mk) mk.on('dragend', function () { set(mk.getLatLng()); });
        map.on('click', function (e) { place(e.latlng); });
        [latIn, lngIn].forEach(function (inp) {
            if (!inp) return;
            inp.addEventListener('change', function () {
                var a = parseFloat(latIn.value), b = parseFloat(lngIn.value);
                if (!isNaN(a) && !isNaN(b)) { place(L.latLng(a, b)); map.setView([a, b], 16); }
            });
        });
        setTimeout(function () { map.invalidateSize(); }, 200);
    }

    function initGallery(root) {
        var main = root.querySelector('[data-gallery-main]');
        var credit = root.querySelector('[data-gallery-credit]');
        root.querySelectorAll('[data-gallery-thumb]').forEach(function (b) {
            b.addEventListener('click', function () {
                if (main) main.src = b.dataset.galleryThumb;
                if (credit) credit.innerHTML = b.dataset.credit || '';
                root.querySelectorAll('[data-gallery-thumb]').forEach(function (x) {
                    x.setAttribute('aria-current', 'false');
                    x.classList.remove('ring-2', 'ring-primary');
                });
                b.setAttribute('aria-current', 'true');
                b.classList.add('ring-2', 'ring-primary');
            });
        });
    }

    function initPreview(input) {
        var box = document.querySelector(input.dataset.preview);
        if (!box) return;
        input.addEventListener('change', function () {
            box.innerHTML = '';
            Array.prototype.slice.call(input.files || []).forEach(function (f) {
                if (!/^image\//.test(f.type)) return;
                var img = document.createElement('img');
                img.className = 'h-24 w-full rounded-lg object-cover';
                img.src = URL.createObjectURL(f);
                box.appendChild(img);
            });
        });
    }

    function boot() {
        if (window.L) {
            document.querySelectorAll('[data-map-view]').forEach(initMapView);
            document.querySelectorAll('[data-map-picker]').forEach(initPicker);
        }
        document.querySelectorAll('[data-gallery]').forEach(initGallery);
        document.querySelectorAll('input[data-preview]').forEach(initPreview);
        document.querySelectorAll('[data-flash]').forEach(function (f) {
            var tutup = function () { f.style.opacity = '0'; setTimeout(function () { f.remove(); }, 500); };
            var b = f.querySelector('[data-flash-close]');
            if (b) b.addEventListener('click', tutup);
            setTimeout(tutup, 6000);
        });
    }

    document.addEventListener('submit', function (e) {
        var f = e.target.closest && e.target.closest('form[data-confirm]');
        if (f && !window.confirm(f.dataset.confirm || 'Yakin melanjutkan?')) e.preventDefault();
    }, true);

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
    else boot();
    window.RuangPadangUI = { boot: boot };
})();

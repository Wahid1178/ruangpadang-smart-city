
@php
    $titik = $titik ?? [];
    $pusat = $pusat ?? [-0.9492, 100.3543];
    $zoom = $zoom ?? 13;
    $tinggi = $tinggi ?? 320;
@endphp


<div
    id="{{ $id }}"
    class="peta-kotak"
    style="height: {{ $tinggi }}px;"
></div>

@push('scripts')
<script>
(function () {
    const esc = function (s) {
        return String(s ?? '').replace(/[&<>"']/g, function (c) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[c];
        });
    };

    const peta = L.map(@json($id)).setView(
        @json($pusat),
        {{ $zoom }}
    );

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(peta);

    const titik = @json($titik);
    const koordinat = [];
    const daftarMarker = [];

    // Menampilkan marker kuliner dan wisata
    titik.forEach(function (t) {
        if (
            t.lat === null ||
            t.lng === null ||
            !Number.isFinite(Number(t.lat)) ||
            !Number.isFinite(Number(t.lng))
        ) {
            return;
        }

        const lat = Number(t.lat);
        const lng = Number(t.lng);

        const marker = L.circleMarker([lat, lng], {
            radius: 9,
            color: '#ffffff',
            weight: 2,
            fillColor: t.warna || '#800000',
            fillOpacity: 1
        }).addTo(peta);

        let popup =
            '<strong>' + esc(t.nama) + '</strong><br>' +
            esc(t.info || '');

        if (t.url) {
            popup += '<br><a href="' + esc(t.url) +
                '">Lihat detail</a>';
        }

        marker.bindPopup(popup);

        daftarMarker.push({
            nama: t.nama,
            lat: lat,
            lng: lng,
            marker: marker
        });

        koordinat.push([lat, lng]);
    });

    // Menyesuaikan peta agar semua marker terlihat
    if (koordinat.length > 1) {
        peta.fitBounds(koordinat, {
            padding: [30, 30]
        });
    } else if (koordinat.length === 1) {
        peta.setView(koordinat[0], {{ $zoom }});
    }

    // Fungsi untuk menuju wisata yang dipilih
    window.fokusWisata = function (lat, lng, nama) {
        const latitude = Number(lat);
        const longitude = Number(lng);

        if (
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude)
        ) {
            return;
        }

        const markerDipilih = daftarMarker.find(function (item) {
            return item.nama === nama;
        });

        peta.flyTo(
            [latitude, longitude],
            16,
            {
                animate: true,
                duration: 1.5
            }
        );

        if (markerDipilih) {
            setTimeout(function () {
                markerDipilih.marker.openPopup();
            }, 1500);
        }
    };

    setTimeout(function () {
        peta.invalidateSize();
    }, 200);

})();
</script>
@endpush

@props([
    'events'          => collect(),
    'selectedEventId' => null,
    'recentCheckIns'  => collect(),
    'lookupUrl'       => '',
    'confirmUrl'      => '',
    'roleLabel'       => 'Mitra Event',
])

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    {{-- KIRI (7 KOLOM): KAMERA QR SCANNER, GEOFENCING & INPUT ID E-TIKET --}}
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container/60 overflow-hidden">
            {{-- Header Panel Scanner --}}
            <div class="p-5 sm:p-6 bg-primary-container text-on-primary flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-secondary-fixed">
                        Gate Check-In • {{ $roleLabel }}
                    </span>
                    <h2 class="text-lg sm:text-xl font-extrabold mt-0.5">
                        Scan QR atau Input ID E-Tiket
                    </h2>
                </div>

                {{-- Toggle Auto Check-In --}}
                <label class="inline-flex items-center gap-2.5 bg-black/20 px-3.5 py-2 rounded-xl cursor-pointer select-none">
                    <input type="checkbox" id="auto-checkin-toggle" class="w-4 h-4 accent-emerald-400 rounded cursor-pointer">
                    <span class="text-xs font-bold text-white">Auto Check-In Langsung</span>
                </label>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                {{-- Status Geofencing Gate (Radius 500m - dinonaktifkan sementara untuk pengujian di luar Padang) --}}
                <div class="p-3.5 rounded-xl bg-blue-50/80 border border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-[20px] mt-0.5">share_location</span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-950 cursor-pointer">
                                    {{-- Validasi 500m dinonaktifkan dulu saat pengujian dari luar Padang --}}
                                    <input type="checkbox" id="geofence-enforce-toggle" class="w-3.5 h-3.5 accent-blue-600 rounded cursor-pointer">
                                    <span>Validasi Geofencing Gate (&le; 500m) — Mode Uji Nonaktif</span>
                                </label>
                                <span id="gps-badge-status" class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">
                                    Bypass Uji Aktif
                                </span>
                            </div>
                            <p id="gps-coords-text" class="text-[11px] text-blue-900/80 mt-0.5">
                                Pembatasan radius 500m dinonaktifkan sementara selama pengujian di luar lokasi event.
                            </p>
                        </div>
                    </div>
                    <button type="button"
                            id="btn-refresh-gps"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white hover:bg-blue-100 text-blue-800 border border-blue-200 text-[11px] font-bold shrink-0 self-start sm:self-center cursor-pointer">
                        <span class="material-symbols-outlined text-[15px]">my_location</span>
                        <span>Perbarui GPS</span>
                    </button>
                </div>

                {{-- Filter Event Spesifik & Asal Daerah Pengunjung --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="scanner-event-filter" class="block text-xs font-bold text-on-surface mb-1.5">
                            Filter Event (Opsional)
                        </label>
                        <select id="scanner-event-filter"
                                class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-medium focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Semua Event yang Diizinkan</option>
                            @foreach($events as $ev)
                                <option value="{{ $ev->id }}" {{ (int) $selectedEventId === (int) $ev->id ? 'selected' : '' }}>
                                    {{ $ev->title }} ({{ !empty($ev->start_date) ? \Carbon\Carbon::parse($ev->start_date)->format('d M Y') : '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="visitor-origin-input" class="block text-xs font-bold text-on-surface mb-1.5">
                            Asal Daerah Pengunjung (Statistik)
                        </label>
                        <input type="text"
                               id="visitor-origin-input"
                               list="padang-origin-options"
                               placeholder="Contoh: Kota Padang / Bukittinggi"
                               class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-medium focus:outline-none focus:ring-2 focus:ring-primary">
                        <datalist id="padang-origin-options">
                            <option value="Kota Padang">
                            <option value="Kota Bukittinggi">
                            <option value="Kota Payakumbuh">
                            <option value="Kota Solok">
                            <option value="Kota Pariaman">
                            <option value="Kabupaten Padang Pariaman">
                            <option value="Kabupaten Agam">
                            <option value="Kabupaten Pesisir Selatan">
                            <option value="Luar Sumatera Barat">
                            <option value="Wisatawan Mancanegara">
                        </datalist>
                    </div>
                </div>

                {{-- Tab Switcher: Kamera QR vs Input ID Manual --}}
                <div class="grid grid-cols-2 gap-2 p-1.5 rounded-xl bg-surface-container-low">
                    <button type="button"
                            id="tab-btn-camera"
                            class="py-2.5 px-3 rounded-lg bg-primary text-on-primary text-xs sm:text-sm font-bold flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                        <span>Kamera Scan QR</span>
                    </button>
                    <button type="button"
                            id="tab-btn-manual"
                            class="py-2.5 px-3 rounded-lg text-on-surface-variant hover:text-on-surface text-xs sm:text-sm font-bold flex items-center justify-center gap-2 transition cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">keyboard</span>
                        <span>Input ID E-Tiket</span>
                    </button>
                </div>

                {{-- AREA 1: KAMERA QR SCANNER --}}
                <div id="panel-camera-scanner" class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    id="btn-start-camera"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                <span class="material-symbols-outlined text-[17px]">videocam</span>
                                <span>Aktifkan Kamera</span>
                            </button>
                            <button type="button"
                                    id="btn-stop-camera"
                                    class="hidden inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                <span class="material-symbols-outlined text-[17px]">videocam_off</span>
                                <span>Matikan Kamera</span>
                            </button>
                        </div>

                        <select id="camera-device-select"
                                class="hidden h-9 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-xs text-on-surface max-w-[220px]">
                        </select>
                    </div>

                    <div class="relative rounded-2xl overflow-hidden bg-black/90 border-2 border-dashed border-surface-container-highest min-h-[290px] flex items-center justify-center">
                        <div id="qr-reader-viewport" class="w-full"></div>

                        <div id="camera-placeholder" class="text-center p-6 text-white/80">
                            <div class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center mx-auto mb-3">
                                <span class="material-symbols-outlined text-[30px] text-secondary-fixed">photo_camera</span>
                            </div>
                            <p class="text-sm font-bold text-white">Kamera Pemindai Belum Aktif</p>
                            <p class="text-xs text-white/70 mt-1 max-w-xs mx-auto">
                                Klik tombol <strong>"Aktifkan Kamera"</strong> di atas, lalu arahkan QR Code e-tiket pengunjung ke dalam kotak pemindai.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- AREA 2: INPUT ID E-TIKET MANUAL --}}
                <div class="pt-4 border-t border-surface-container space-y-2.5">
                    <label for="manual-ticket-code" class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                        Input Manual ID E-Tiket
                    </label>
                    <form id="manual-checkin-form" class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined absolute left-3.5 top-3 text-on-surface-variant text-[20px]">confirmation_number</span>
                            <input type="text"
                                   id="manual-ticket-code"
                                   placeholder="Masukkan ID E-Tiket (Contoh: TKT-20261129-ABCD)"
                                   autocomplete="off"
                                   class="w-full h-12 pl-11 pr-10 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm sm:text-base font-mono font-bold uppercase text-on-surface focus:outline-none focus:ring-2 focus:ring-primary">
                            <button type="button"
                                    id="btn-clear-ticket-input"
                                    title="Bersihkan input"
                                    class="hidden absolute right-3 top-3 text-on-surface-variant hover:text-on-surface cursor-pointer">
                                <span class="material-symbols-outlined text-[20px]">close</span>
                            </button>
                        </div>

                        <button type="submit"
                                id="btn-submit-lookup"
                                class="h-12 px-6 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-sm font-bold shadow-sm inline-flex items-center justify-center gap-2 shrink-0 transition cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">fact_check</span>
                            <span>Cek E-Tiket</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- KANAN (5 KOLOM): HASIL VALIDASI TIKET & RIWAYAT CHECK-IN --}}
    <div class="lg:col-span-5 space-y-6">

        {{-- Kartu Hasil Validasi Real-Time --}}
        <div id="validation-result-card" class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container/60 p-6">
            <div id="result-empty-state" class="py-8 text-center text-on-surface-variant">
                <div class="w-14 h-14 rounded-2xl bg-surface-container flex items-center justify-center mx-auto mb-3 text-primary">
                    <span class="material-symbols-outlined text-[30px]">qr_code_2</span>
                </div>
                <p class="font-bold text-on-surface text-sm">Menunggu Pemindaian / Input Tiket</p>
                <p class="text-xs mt-1 leading-relaxed">
                    Detail pemilik tiket, kategori tiket, status pembayaran, dan tombol konfirmasi masuk akan muncul di sini.
                </p>
            </div>

            <div id="result-dynamic-content" class="hidden space-y-4"></div>
        </div>

        {{-- Riwayat Check-In Terbaru --}}
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container/60 p-5 sm:p-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-sm sm:text-base text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-[20px]">how_to_reg</span>
                    <span>Riwayat Check-In Terbaru</span>
                </h3>
                <span id="session-checkin-counter"
                      data-count="{{ $recentCheckIns->count() }}"
                      class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                    {{ $recentCheckIns->count() }} tercatat
                </span>
            </div>

            <div id="recent-checkin-list" class="space-y-2.5 max-h-[340px] overflow-y-auto pr-1">
                @forelse($recentCheckIns as $item)
                    <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <p class="font-mono font-bold text-primary">{{ $item->ticket_code }}</p>
                                @if(!empty($item->visitor_origin))
                                    <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[10px]">
                                        {{ $item->visitor_origin }}
                                    </span>
                                @endif
                            </div>
                            <p class="font-bold text-on-surface truncate">{{ $item->holder_name ?? $item->customer_name ?? 'Pengunjung' }}</p>
                            <p class="text-[11px] text-on-surface-variant truncate">{{ $item->event_title ?? '-' }} • {{ $item->ticket_type_name ?? 'Umum' }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px] shrink-0">
                            Masuk
                        </span>
                    </div>
                @empty
                    <p id="no-checkin-placeholder" class="text-xs text-on-surface-variant text-center py-6">
                        Belum ada pengunjung yang melakukan check-in.
                    </p>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- Library HTML5 QR Code Scanner --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const lookupUrl        = @json($lookupUrl);
    const confirmUrl       = @json($confirmUrl);
    const csrfToken        = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

    const eventFilterEl    = document.getElementById('scanner-event-filter');
    const originInputEl    = document.getElementById('visitor-origin-input');
    const geofenceToggleEl = document.getElementById('geofence-enforce-toggle');
    const gpsBadgeEl       = document.getElementById('gps-badge-status');
    const gpsCoordsTextEl  = document.getElementById('gps-coords-text');
    const refreshGpsBtn    = document.getElementById('btn-refresh-gps');

    const autoCheckInEl    = document.getElementById('auto-checkin-toggle');
    const manualForm       = document.getElementById('manual-checkin-form');
    const manualInput      = document.getElementById('manual-ticket-code');
    const clearInputBtn    = document.getElementById('btn-clear-ticket-input');
    const emptyStateEl     = document.getElementById('result-empty-state');
    const resultContentEl  = document.getElementById('result-dynamic-content');
    const recentListEl     = document.getElementById('recent-checkin-list');
    const counterBadgeEl   = document.getElementById('session-checkin-counter');

    const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    // ==================== GEOFENCING GATE (DIKOMENTARI SEMENTARA / DI luar PADANG) ====================
    const MAX_GATE_RADIUS_METERS = 500;
    let scannerLat = null;
    let scannerLng = null;

    /*
    const calcDistanceMeters = (lat1, lon1, lat2, lon2) => {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
        return Math.round(2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    };
    */

    const refreshGateGps = () => {
        // Dikomentari sementara karena pengujian dilakukan di Bandung, bukan di lokasi event Padang:
        // if (!navigator.geolocation) { ... }
        // navigator.geolocation.getCurrentPosition((pos) => {
        //     scannerLat = pos.coords.latitude;
        //     scannerLng = pos.coords.longitude;
        //     gpsBadgeEl.textContent = 'GPS Gate Aktif';
        //     gpsBadgeEl.className = 'px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold';
        //     gpsCoordsTextEl.textContent = `Koordinat perangkat gate: ${scannerLat.toFixed(5)}, ${scannerLng.toFixed(5)}`;
        // }, () => { ... }, { enableHighAccuracy: true, timeout: 10000 });

        scannerLat = null;
        scannerLng = null;
        gpsBadgeEl.textContent = 'Bypass Uji Aktif';
        gpsBadgeEl.className = 'px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold';
        gpsCoordsTextEl.textContent = `Validasi jarak ${MAX_GATE_RADIUS_METERS}m sedang dikomentari (pengujian di luar Padang).`;
    };

    refreshGateGps();
    refreshGpsBtn.addEventListener('click', refreshGateGps);

    // ==================== TAB UI ====================
    const tabCameraBtn = document.getElementById('tab-btn-camera');
    const tabManualBtn = document.getElementById('tab-btn-manual');
    const cameraPanel  = document.getElementById('panel-camera-scanner');

    tabCameraBtn.addEventListener('click', () => {
        cameraPanel.classList.remove('hidden');
        tabCameraBtn.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
        tabCameraBtn.classList.remove('text-on-surface-variant');
        tabManualBtn.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
        tabManualBtn.classList.add('text-on-surface-variant');
    });

    tabManualBtn.addEventListener('click', () => {
        cameraPanel.classList.add('hidden');
        tabManualBtn.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
        tabManualBtn.classList.remove('text-on-surface-variant');
        tabCameraBtn.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
        tabCameraBtn.classList.add('text-on-surface-variant');
        manualInput.focus();
    });

    // Helper Suara Beep Valid / Error
    const playTone = (isSuccess = true) => {
        try {
            const ctx  = new (window.AudioContext || window.webkitAudioContext)();
            const osc  = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = isSuccess ? 'sine' : 'sawtooth';
            osc.frequency.setValueAtTime(isSuccess ? 880 : 220, ctx.currentTime);
            gain.gain.setValueAtTime(0.15, ctx.currentTime);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + (isSuccess ? 0.16 : 0.35));
        } catch (e) {}
    };

    manualInput.addEventListener('input', () => {
        clearInputBtn.classList.toggle('hidden', manualInput.value.trim() === '');
    });
    clearInputBtn.addEventListener('click', () => {
        manualInput.value = '';
        clearInputBtn.classList.add('hidden');
        manualInput.focus();
    });

    // ==================== FUNGSI LOOKUP & KONFIRMASI TIKET ====================
    let isProcessing    = false;
    let lastScannedCode = '';
    let lastScanTime    = 0;

    const lookupTicket = async (rawCode) => {
        const code = String(rawCode || '').trim();
        if (!code || isProcessing) return;

        // Validasi jarak 500m dinonaktifkan sementara (sedang di Bandung, bukan di Padang):
        // if (geofenceToggleEl.checked && scannerLat !== null && scannerLng !== null && venueLat && venueLng) {
        //     const dist = calcDistanceMeters(scannerLat, scannerLng, venueLat, venueLng);
        //     if (dist > MAX_GATE_RADIUS_METERS) {
        //         renderValidationResult({
        //             status: 'out_of_geofence',
        //             message: `Jarak perangkat ${dist}m (melebihi batas ${MAX_GATE_RADIUS_METERS}m dari lokasi event).`,
        //         });
        //         return;
        //     }
        // }

        isProcessing = true;
        emptyStateEl.classList.add('hidden');
        resultContentEl.classList.remove('hidden');
        resultContentEl.innerHTML = `
            <div class="py-10 text-center text-on-surface-variant">
                <span class="material-symbols-outlined animate-spin text-[32px] text-primary">progress_activity</span>
                <p class="text-xs font-bold mt-2">Memeriksa keabsahan e-tiket...</p>
            </div>
        `;

        try {
            const res = await fetch(lookupUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    code: code,
                    event_id: eventFilterEl.value || null,
                    auto_checkin: autoCheckInEl.checked,
                    scanner_lat: scannerLat,
                    scanner_lng: scannerLng,
                    enforce_geofence: false, // dikomentari/dinonaktifkan sementara (geofenceToggleEl.checked)
                    visitor_origin: originInputEl.value.trim() || null,
                }),
            });

            const data = await res.json();
            if (data.ticket?.visitor_origin && !originInputEl.value.trim()) {
                originInputEl.value = data.ticket.visitor_origin;
            }
            renderValidationResult(data);
        } catch (err) {
            resultContentEl.innerHTML = `
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold">
                    Gagal terhubung ke server. Periksa koneksi internet Anda.
                </div>
            `;
            playTone(false);
        } finally {
            isProcessing = false;
        }
    };

    window.confirmTicketEntry = async (ticketId) => {
        const btn = document.getElementById('btn-confirm-checkin');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'Memproses Check-In...';
        }

        try {
            const res = await fetch(confirmUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    ticket_id: ticketId,
                    scanner_lat: scannerLat,
                    scanner_lng: scannerLng,
                    enforce_geofence: false, // dikomentari/dinonaktifkan sementara (geofenceToggleEl.checked)
                    visitor_origin: originInputEl.value.trim() || null,
                }),
            });

            const data = await res.json();
            renderValidationResult(data);
        } catch (err) {
            alert('Terjadi kesalahan saat konfirmasi check-in.');
        }
    };

    const prependRecentCheckIn = (ticket) => {
        if (!ticket) return;
        const placeholder = document.getElementById('no-checkin-placeholder');
        if (placeholder) placeholder.remove();

        if (counterBadgeEl) {
            const nextCount = Number(counterBadgeEl.dataset.count || 0) + 1;
            counterBadgeEl.dataset.count = String(nextCount);
            counterBadgeEl.textContent = `${nextCount} tercatat`;
        }

        const originTag = ticket.visitor_origin
            ? `<span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-semibold text-[10px]">${escapeHtml(ticket.visitor_origin)}</span>`
            : '';

        const row = document.createElement('div');
        row.className = 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-2 text-xs';
        row.innerHTML = `
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-1.5">
                    <p class="font-mono font-bold text-emerald-800">${escapeHtml(ticket.ticket_code)}</p>
                    ${originTag}
                </div>
                <p class="font-bold text-on-surface truncate">${escapeHtml(ticket.holder_name)}</p>
                <p class="text-[11px] text-on-surface-variant truncate">${escapeHtml(ticket.event_title)} • ${escapeHtml(ticket.ticket_type)}</p>
            </div>
            <span class="px-2 py-1 rounded-full bg-emerald-600 text-white font-bold text-[10px] shrink-0">
                Baru Masuk
            </span>
        `;
        recentListEl.prepend(row);
    };

    const renderValidationResult = (data) => {
        const st     = data.status;
        const ticket = data.ticket || null;

        if (st === 'checked_in') {
            playTone(true);
            prependRecentCheckIn(ticket);
            manualInput.value = '';
            clearInputBtn.classList.add('hidden');
        } else if (st === 'valid') {
            playTone(true);
        } else {
            playTone(false);
        }

        const bannerStyles = {
            valid:           { bg: 'bg-emerald-50 border-emerald-300 text-emerald-900', icon: 'verified', badge: 'TIKET VALID' },
            checked_in:      { bg: 'bg-emerald-600 border-emerald-700 text-white',      icon: 'check_circle', badge: 'BERHASIL MASUK' },
            already_used:    { bg: 'bg-red-50 border-red-300 text-red-900',             icon: 'block', badge: 'SUDAH DIGUNAKAN' },
            out_of_geofence: { bg: 'bg-red-50 border-red-300 text-red-900',             icon: 'wrong_location', badge: 'DI LUAR RADIUS 500M' },
            unpaid:          { bg: 'bg-amber-50 border-amber-300 text-amber-900',       icon: 'payments', badge: 'BELUM LUNAS' },
            wrong_event:     { bg: 'bg-amber-50 border-amber-300 text-amber-900',       icon: 'event_busy', badge: 'SALAH EVENT' },
            forbidden:       { bg: 'bg-red-50 border-red-300 text-red-900',             icon: 'gpp_bad', badge: 'AKSES DITOLAK' },
            not_found:       { bg: 'bg-red-50 border-red-300 text-red-900',             icon: 'search_off', badge: 'TIDAK DITEMUKAN' },
        };

        const style = bannerStyles[st] || bannerStyles.not_found;

        let ticketDetailsHtml = '';
        if (ticket) {
            // Validasi radius 500m dinonaktifkan sementara:
            // const geoLabel = ticket.distance_meters !== null && ticket.distance_meters !== undefined
            //     ? `${ticket.distance_meters} m dari venue (${ticket.distance_meters <= MAX_GATE_RADIUS_METERS ? 'Dalam Radius' : 'Di Luar Radius'})`
            //     : 'Tidak terdeteksi / Dilewati';
            const geoLabel = 'Dinonaktifkan sementara (Mode Uji)';

            ticketDetailsHtml = `
                <div class="rounded-xl bg-surface-container-low p-4 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between border-b border-surface-container pb-2">
                        <span class="text-on-surface-variant">ID E-Tiket</span>
                        <span class="font-mono font-extrabold text-primary text-sm">${escapeHtml(ticket.ticket_code)}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-variant">Pemegang Tiket</span>
                        <span class="font-bold text-on-surface">${escapeHtml(ticket.holder_name)}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-variant">Event</span>
                        <span class="font-bold text-on-surface text-right max-w-[200px]">${escapeHtml(ticket.event_title)}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-variant">Kategori &amp; Gate</span>
                        <span class="font-semibold text-on-surface">${escapeHtml(ticket.ticket_type)} (${escapeHtml(ticket.gate_assigned)})</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-variant">Asal Daerah</span>
                        <span class="font-semibold text-blue-700">${escapeHtml(ticket.visitor_origin || originInputEl.value.trim() || '-')}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-variant">Geofencing Gate</span>
                        <span class="font-semibold text-on-surface">${escapeHtml(geoLabel)}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-variant">Kode Booking</span>
                        <span class="font-mono font-semibold text-on-surface">${escapeHtml(ticket.booking_code)}</span>
                    </div>
                    ${ticket.checked_in_at ? `
                        <div class="flex items-center justify-between pt-2 border-t border-surface-container text-red-700 font-bold">
                            <span>Waktu Check-In</span>
                            <span>${escapeHtml(ticket.checked_in_at)}</span>
                        </div>
                    ` : ''}
                </div>
            `;
        }

        let actionButtonHtml = '';
        if (st === 'valid' && ticket) {
            actionButtonHtml = `
                <button type="button"
                        id="btn-confirm-checkin"
                        onclick="window.confirmTicketEntry(${Number(ticket.id)})"
                        class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-md flex items-center justify-center gap-2 transition cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                    <span>KONFIRMASI CHECK-IN MASUK</span>
                </button>
            `;
        }

        resultContentEl.innerHTML = `
            <div class="p-4 rounded-xl border ${style.bg}">
                <div class="flex items-center gap-2 font-extrabold text-xs uppercase tracking-wider mb-1">
                    <span class="material-symbols-outlined text-[20px]">${style.icon}</span>
                    <span>${style.badge}</span>
                </div>
                <p class="text-sm font-bold leading-snug">${escapeHtml(data.message)}</p>
            </div>
            ${ticketDetailsHtml}
            ${actionButtonHtml}
        `;
    };

    manualForm.addEventListener('submit', (e) => {
        e.preventDefault();
        lookupTicket(manualInput.value);
    });

    // ==================== KAMERA QR SCANNER (HTML5-QRCODE) ====================
    const startCamBtn   = document.getElementById('btn-start-camera');
    const stopCamBtn    = document.getElementById('btn-stop-camera');
    const camSelectEl   = document.getElementById('camera-device-select');
    const placeholderEl = document.getElementById('camera-placeholder');
    let html5QrScanner  = null;
    let isCameraRunning = false;

    const onScanSuccess = (decodedText) => {
        const now = Date.now();
        if (decodedText === lastScannedCode && (now - lastScanTime) < 3000) {
            return;
        }
        lastScannedCode = decodedText;
        lastScanTime    = now;
        manualInput.value = decodedText;
        clearInputBtn.classList.remove('hidden');
        lookupTicket(decodedText);
    };

    const startCameraWithId = async (cameraIdOrConfig) => {
        if (typeof Html5Qrcode === 'undefined') {
            alert('Library kamera QR belum termuat. Periksa koneksi internet Anda.');
            return;
        }

        if (!html5QrScanner) {
            html5QrScanner = new Html5Qrcode('qr-reader-viewport');
        }

        if (isCameraRunning) {
            await html5QrScanner.stop();
            isCameraRunning = false;
        }

        try {
            placeholderEl.classList.add('hidden');
            await html5QrScanner.start(
                cameraIdOrConfig,
                { fps: 10, qrbox: { width: 230, height: 230 } },
                onScanSuccess,
                () => {}
            );
            isCameraRunning = true;
            startCamBtn.classList.add('hidden');
            stopCamBtn.classList.remove('hidden');
        } catch (err) {
            placeholderEl.classList.remove('hidden');
            alert('Tidak dapat mengakses kamera. Pastikan izin kamera pada browser telah diizinkan (HTTPS/localhost).');
        }
    };

    startCamBtn.addEventListener('click', async () => {
        try {
            const devices = await Html5Qrcode.getCameras();
            if (devices && devices.length > 0) {
                camSelectEl.innerHTML = '';
                devices.forEach((dev, idx) => {
                    const opt = document.createElement('option');
                    opt.value = dev.id;
                    opt.textContent = dev.label || `Kamera ${idx + 1}`;
                    camSelectEl.appendChild(opt);
                });
                camSelectEl.classList.remove('hidden');

                const backCam = devices.find(d => /back|rear|environment/i.test(d.label));
                const chosenId = backCam ? backCam.id : devices[0].id;
                camSelectEl.value = chosenId;
                await startCameraWithId(chosenId);
            } else {
                await startCameraWithId({ facingMode: 'environment' });
            }
        } catch (err) {
            await startCameraWithId({ facingMode: 'environment' });
        }
    });

    camSelectEl.addEventListener('change', async () => {
        if (camSelectEl.value) {
            await startCameraWithId(camSelectEl.value);
        }
    });

    stopCamBtn.addEventListener('click', async () => {
        if (html5QrScanner && isCameraRunning) {
            await html5QrScanner.stop();
            isCameraRunning = false;
        }
        stopCamBtn.classList.add('hidden');
        startCamBtn.classList.remove('hidden');
        placeholderEl.classList.remove('hidden');
    });
});
</script>

@extends('layouts.dashboard')

@section('title', 'Edit Event - Panel Admin')

@section('content')
@php
    use Illuminate\Support\Str;

    $resolveImg = function ($path) {
        if (empty($path) || !is_string($path)) return null;
        $clean = trim($path);
        if ($clean === '') return null;
        if (Str::startsWith($clean, ['http://', 'https://'])) return $clean;
        return asset('storage/' . ltrim($clean, '/'));
    };

    $currentBannerUrl = $resolveImg($event->banner_url);
    $rawGallery = is_array($event->photos)
        ? $event->photos
        : (is_string($event->photos) ? (json_decode($event->photos, true) ?: []) : []);
    $rawGallery = array_values(array_filter($rawGallery));

    $startDateVal = $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') : '';
    $endDateVal   = $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d') : '';
    $startTimeVal = $event->daily_start_time ? substr((string) $event->daily_start_time, 0, 5) : '';
    $endTimeVal   = $event->daily_end_time ? substr((string) $event->daily_end_time, 0, 5) : '';
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.event.index', ['status' => 'official']) }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#7a1c1c] transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Daftar Event</span>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 mt-1.5">Edit Event: {{ $event->title }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi agenda, titik koordinat peta, galeri foto, serta kategori tiket.</p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center">
            @if(Route::has('event.show') && $event->slug)
                <a href="{{ route('event.show', $event->slug) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-xs font-bold text-gray-800 shadow-2xs transition">
                    <span class="material-symbols-outlined text-[16px] text-[#7a1c1c]">open_in_new</span>
                    <span>Lihat Halaman Publik</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
            <p class="font-bold text-sm">Mohon periksa kembali isian formulir:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT EVENT UTAMA --}}
    <form method="POST" action="{{ route('admin.event.update', $event) }}" enctype="multipart/form-data"
          class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        @csrf
        @method('PUT')

        {{-- Judul & Tagline --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Judul Event <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $event->tagline) }}"
                       placeholder="Slogan singkat event (opsional)"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="w-full px-4 py-3 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">{{ old('description', $event->description) }}</textarea>
        </div>

        {{-- Penyelenggara & Venue --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Penyelenggara</label>
                <input type="text" name="organizer_name" value="{{ old('organizer_name', $event->organizer_name) }}"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Venue <span class="text-red-500">*</span></label>
                <input type="text" name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" required
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>
        </div>

        {{-- Alamat Lengkap --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap</label>
            <textarea name="address" rows="2"
                      class="w-full px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">{{ old('address', $event->address) }}</textarea>
        </div>

        {{-- Koordinat + Map Picker Interaktif --}}
        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <label class="text-xs font-extrabold text-gray-800 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px] text-[#7a1c1c]">pin_drop</span>
                    <span>Titik Koordinat Venue (Klik atau Geser Pin di Peta)</span>
                </label>
                <span class="text-[11px] text-gray-500">Menentukan titik rute &amp; radius kuliner/wisata terdekat</span>
            </div>

            <div id="edit-event-map-picker" class="w-full h-60 rounded-xl overflow-hidden border border-gray-300 z-0"></div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Latitude</label>
                    <input type="text" id="edit-input-latitude" name="latitude" value="{{ old('latitude', $event->latitude) }}"
                           placeholder="-0.9492"
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm font-mono text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Longitude</label>
                    <input type="text" id="edit-input-longitude" name="longitude" value="{{ old('longitude', $event->longitude) }}"
                           placeholder="100.3540"
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm font-mono text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                </div>
            </div>
        </div>

        {{-- Tanggal & Jam Operasional --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" name="start_date" value="{{ old('start_date', $startDateVal) }}" required
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date', $endDateVal) }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Jam Buka</label>
                <input type="time" name="daily_start_time" value="{{ old('daily_start_time', $startTimeVal) }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Jam Tutup</label>
                <input type="time" name="daily_end_time" value="{{ old('daily_end_time', $endTimeVal) }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
            </div>
        </div>

        {{-- Status & Kalender Nasional --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Status Agenda</label>
                <select name="status"
                        class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                    <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="upcoming" {{ in_array(old('status', $event->status), ['upcoming', 'published'], true) ? 'selected' : '' }}>Akan Datang (Upcoming)</option>
                    <option value="ongoing" {{ old('status', $event->status) === 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung (Ongoing)</option>
                    <option value="completed" {{ in_array(old('status', $event->status), ['completed', 'finished'], true) ? 'selected' : '' }}>Selesai (Completed)</option>
                </select>
            </div>

            <div class="pt-4 md:pt-5">
                <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_national_calendar" value="1"
                           {{ old('is_national_calendar', $event->is_national_calendar) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-gray-300 text-[#7a1c1c] focus:ring-[#7a1c1c]">
                    <span class="text-sm font-bold text-gray-800">Masuk Kalender Event Nasional</span>
                </label>
            </div>
        </div>

        {{-- Banner Utama & Galeri Multi-Foto --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
            {{-- Banner Utama --}}
            <div class="space-y-2.5">
                <label class="block text-xs font-bold text-gray-700">Banner Utama Event</label>

                @if($currentBannerUrl)
                    <div class="relative rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                        <img id="edit-banner-preview" src="{{ $currentBannerUrl }}" alt="Banner Saat Ini" class="w-full h-40 object-cover">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-black/65 text-white text-[10px] font-bold">Banner Aktif</span>
                    </div>
                @else
                    <img id="edit-banner-preview" src="" alt="Preview Banner" class="hidden w-full h-40 object-cover rounded-xl border border-gray-200">
                @endif

                <input type="file" id="edit-banner-file" name="banner_url" accept="image/*"
                       class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#7a1c1c] file:text-white file:font-bold hover:file:bg-[#5e1414] cursor-pointer">
                <p class="text-[11px] text-gray-400">Biarkan kosong jika tidak ingin mengganti banner utama (JPG/PNG/WEBP, maks 2MB).</p>
            </div>

            {{-- Galeri Multi-Foto --}}
            <div class="space-y-2.5">
                <label class="block text-xs font-bold text-gray-700">Galeri Foto Tambahan ({{ count($rawGallery) }} foto)</label>

                @if(count($rawGallery) > 0)
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach($rawGallery as $gPath)
                            @php $gUrl = $resolveImg($gPath); @endphp
                            @if($gUrl)
                                <label class="group relative rounded-xl overflow-hidden border border-gray-200 cursor-pointer select-none">
                                    <img src="{{ $gUrl }}" alt="Foto Galeri" class="w-full h-24 object-cover">
                                    <div class="p-1.5 bg-gray-50 border-t border-gray-100 flex items-center gap-1.5 text-[11px] font-semibold text-red-600">
                                        <input type="checkbox" name="remove_photos[]" value="{{ $gPath }}" class="rounded border-gray-300 text-red-600">
                                        <span>Hapus foto</span>
                                    </div>
                                </label>
                            @endif
                        @endforeach
                    </div>
                @endif

                <input type="file" id="edit-photos-files" name="photos[]" accept="image/*" multiple
                       class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-gray-800 file:text-white file:font-bold hover:file:bg-gray-900 cursor-pointer">
                <p class="text-[11px] text-gray-400">Pilih satu atau beberapa foto baru untuk ditambahkan ke galeri publik.</p>
                <div id="edit-new-photos-preview" class="grid grid-cols-4 gap-2"></div>
            </div>
        </div>

        {{-- Tombol Simpan Perubahan --}}
        <div class="pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.event.index', ['status' => 'official']) }}"
               class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold transition">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#7a1c1c] hover:bg-[#5e1414] text-white text-sm font-bold shadow-sm transition cursor-pointer inline-flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">save</span>
                <span>Simpan Perubahan Event</span>
            </button>
        </div>
    </form>

    {{-- KELOLA TIPE TIKET & KUOTA EVENT --}}
    @if(Route::has('admin.event.ticket-type.store') || Route::has('admin.event.ticketTypes.store'))
        @php
            $storeTicketRoute = Route::has('admin.event.ticket-type.store')
                ? route('admin.event.ticket-type.store', $event)
                : route('admin.event.ticketTypes.store', $event);
        @endphp
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-5">
            <div>
                <h2 class="text-base font-extrabold text-gray-900">Kategori Tiket &amp; Kuota Pengunjung</h2>
                <p class="text-xs text-gray-500 mt-0.5">Atur jenis tiket masuk atau voucher yang dapat dipesan wisatawan pada halaman detail event.</p>
            </div>

            {{-- Form Tambah Tipe Tiket --}}
            <form method="POST" action="{{ $storeTicketRoute }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end p-4 rounded-xl bg-gray-50 border border-gray-200/70">
                @csrf
                <div class="sm:col-span-5">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kategori Tiket <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Tiket Reguler / VIP"
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" min="0" value="0" required
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kuota</label>
                    <input type="number" name="quota" min="0" placeholder="100"
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit"
                            class="w-full h-10 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
                        + Tambah
                    </button>
                </div>
            </form>

            {{-- Daftar Tipe Tiket Aktif --}}
            @if($event->ticketTypes && $event->ticketTypes->count() > 0)
                <div class="divide-y divide-gray-100 border border-gray-100 rounded-xl overflow-hidden">
                    @foreach($event->ticketTypes as $tt)
                        <div class="p-3.5 bg-white flex items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-bold text-gray-900">{{ $tt->name }}</p>
                                <p class="text-xs text-gray-500">
                                    Harga: <strong class="text-gray-800">{{ $tt->price > 0 ? 'Rp ' . number_format($tt->price, 0, ',', '.') : 'Gratis' }}</strong>
                                    &bull; Kuota: <strong class="text-gray-800">{{ $tt->quota ?? 'Tidak dibatasi' }}</strong>
                                </p>
                            </div>
                            @if(Route::has('admin.event.ticket-type.destroy') || Route::has('admin.event.ticketTypes.destroy'))
                                @php
                                    $destroyTicketRoute = Route::has('admin.event.ticket-type.destroy')
                                        ? route('admin.event.ticket-type.destroy', [$event, $tt->id])
                                        : route('admin.event.ticketTypes.destroy', [$event, $tt->id]);
                                @endphp
                                <form method="POST" action="{{ $destroyTicketRoute }}" onsubmit="return confirm('Hapus kategori tiket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const latInput = document.getElementById('edit-input-latitude');
    const lngInput = document.getElementById('edit-input-longitude');
    const initLat  = parseFloat(latInput.value) || -0.9492;
    const initLng  = parseFloat(lngInput.value) || 100.3543;

    const pickerMap = L.map('edit-event-map-picker').setView([initLat, initLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(pickerMap);

    let pinMarker = null;
    const setPin = (lat, lng) => {
        if (pinMarker) {
            pinMarker.setLatLng([lat, lng]);
        } else {
            pinMarker = L.marker([lat, lng], { draggable: true }).addTo(pickerMap);
            pinMarker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                latInput.value = pos.lat.toFixed(6);
                lngInput.value = pos.lng.toFixed(6);
            });
        }
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
    };

    if (latInput.value && lngInput.value) {
        setPin(initLat, initLng);
    }

    pickerMap.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng));

    // Preview Banner Baru
    const bannerInput = document.getElementById('edit-banner-file');
    const bannerPrev  = document.getElementById('edit-banner-preview');
    if (bannerInput && bannerPrev) {
        bannerInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            bannerPrev.src = URL.createObjectURL(file);
            bannerPrev.classList.remove('hidden');
        });
    }

    // Preview Foto Galeri Baru
    const photosInput = document.getElementById('edit-photos-files');
    const photosGrid  = document.getElementById('edit-new-photos-preview');
    if (photosInput && photosGrid) {
        photosInput.addEventListener('change', (e) => {
            photosGrid.innerHTML = '';
            Array.from(e.target.files || []).forEach(file => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'w-full aspect-square object-cover rounded-lg border border-gray-200';
                photosGrid.appendChild(img);
            });
        });
    }
});
</script>
@endsection

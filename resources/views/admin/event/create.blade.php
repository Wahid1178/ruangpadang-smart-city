@extends('layouts.dashboard')

@section('title', 'Tambah Event - Panel Admin')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.event.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#7a1c1c] transition-colors">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Kembali ke Daftar Event</span>
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-1.5">Tambah Event Baru</h1>
        <p class="text-xs text-gray-500 mt-0.5">Isi detail agenda budaya &amp; wisata yang akan ditambahkan ke sistem RuangPadang.</p>
    </div>

    <form method="POST" action="{{ route('admin.event.store') }}" enctype="multipart/form-data"
          class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        @csrf

        {{-- Judul & Tagline --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Judul Event <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Contoh: Padang International Dragon Boat 2026"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('title')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline') }}"
                       placeholder="Slogan singkat event (opsional)"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('tagline')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Deskripsi</label>
            <textarea name="description" rows="4"
                      placeholder="Jelaskan rangkaian acara, daya tarik, dan informasi penting bagi pengunjung..."
                      class="w-full px-4 py-3 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Penyelenggara & Nama Venue --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Penyelenggara</label>
                <input type="text" name="organizer_name" value="{{ old('organizer_name') }}"
                       placeholder="Contoh: Dinas Pariwisata Kota Padang"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('organizer_name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Venue</label>
                <input type="text" name="venue_name" value="{{ old('venue_name') }}"
                       placeholder="Contoh: Kawasan Kota Tua / Batang Arau"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('venue_name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Alamat Lengkap --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap</label>
            <textarea name="address" rows="2"
                      placeholder="Alamat lengkap lokasi event di Kota Padang"
                      class="w-full px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">{{ old('address') }}</textarea>
            @error('address')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Koordinat + Map Picker Interaktif --}}
        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <label class="text-xs font-extrabold text-gray-800 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px] text-[#7a1c1c]">pin_drop</span>
                    <span>Titik Koordinat Venue (Klik Peta untuk Memilih Lokasi)</span>
                </label>
                <span class="text-[11px] text-gray-500">Digunakan untuk rute &amp; radius kuliner/wisata GIS</span>
            </div>

            <div id="create-event-map-picker" class="w-full h-60 rounded-xl overflow-hidden border border-gray-300 z-0"></div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Latitude</label>
                    <input type="text" id="input-latitude" name="latitude" value="{{ old('latitude') }}"
                           placeholder="-0.9492"
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm font-mono text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                    @error('latitude')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Longitude</label>
                    <input type="text" id="input-longitude" name="longitude" value="{{ old('longitude') }}"
                           placeholder="100.3540"
                           class="w-full h-10 px-3.5 rounded-xl bg-white border border-gray-200 text-sm font-mono text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                    @error('longitude')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Tanggal & Jam Operasional --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" required
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('start_date')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('end_date')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Jam Buka</label>
                <input type="time" name="daily_start_time" value="{{ old('daily_start_time') }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('daily_start_time')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Jam Tutup</label>
                <input type="time" name="daily_end_time" value="{{ old('daily_end_time') }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                @error('daily_end_time')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Status & Kalender Nasional --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Status Publikasi</label>
                <select name="status"
                        class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]">
                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="ongoing" {{ old('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="finished" {{ old('status') == 'finished' ? 'selected' : '' }}>Finished</option>
                </select>
                @error('status')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 md:pt-5">
                <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_national_calendar" id="is_national_calendar" value="1"
                           {{ old('is_national_calendar') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-gray-300 text-[#7a1c1c] focus:ring-[#7a1c1c]">
                    <span class="text-sm font-bold text-gray-800">Masuk Kalender Event Nasional</span>
                </label>
            </div>
        </div>

        {{-- Banner Utama & Galeri Foto Tambahan dengan Live Preview --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-gray-100">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Banner Utama Event</label>
                <input type="file" id="input-banner-file" name="banner_url" accept="image/*"
                       class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#7a1c1c] file:text-white file:font-bold hover:file:bg-[#5e1414] cursor-pointer">
                <p class="text-[11px] text-gray-400 mt-1">Format: JPG, PNG, WEBP &bull; Maksimal 2MB</p>
                <img id="banner-preview-img" src="" alt="Preview Banner" class="hidden mt-3 w-full h-36 object-cover rounded-xl border border-gray-200">
                @error('banner_url')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Foto Galeri Tambahan (Opsional)</label>
                <input type="file" id="input-photos-files" name="photos[]" accept="image/*" multiple
                       class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-gray-800 file:text-white file:font-bold hover:file:bg-gray-900 cursor-pointer">
                <p class="text-[11px] text-gray-400 mt-1">Dapat memilih beberapa foto sekaligus untuk galeri publik</p>
                <div id="photos-preview-grid" class="grid grid-cols-4 gap-2 mt-3"></div>
                @error('photos.*')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Tombol --}}
        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.event.index') }}"
               class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#7a1c1c] hover:bg-[#5e1414] text-white text-sm font-bold shadow-sm transition cursor-pointer">
                Simpan Event
            </button>
        </div>
    </form>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Map Picker Kota Padang
    const latInput = document.getElementById('input-latitude');
    const lngInput = document.getElementById('input-longitude');
    const initLat  = parseFloat(latInput.value) || -0.9492;
    const initLng  = parseFloat(lngInput.value) || 100.3543;

    const pickerMap = L.map('create-event-map-picker').setView([initLat, initLng], 13);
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

    pickerMap.on('click', (e) => {
        setPin(e.latlng.lat, e.latlng.lng);
    });

    // 2. Preview Banner Utama
    const bannerInput = document.getElementById('input-banner-file');
    const bannerPrev  = document.getElementById('banner-preview-img');
    if (bannerInput && bannerPrev) {
        bannerInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) {
                bannerPrev.classList.add('hidden');
                return;
            }
            bannerPrev.src = URL.createObjectURL(file);
            bannerPrev.classList.remove('hidden');
        });
    }

    // 3. Preview Multi-Foto Galeri
    const photosInput = document.getElementById('input-photos-files');
    const photosGrid  = document.getElementById('photos-preview-grid');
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

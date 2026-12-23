@extends('layouts.dashboard')

@section('title', 'Pengaturan Gerai & Profil Operasional')

@section('content')
<div class="flex flex-col w-full" x-data="{ activeTab: 'profil' }">

    @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <nav class="flex items-center gap-2 text-on-surface-variant text-sm uppercase tracking-wider">
                <a href="{{ url('/mitra/dashboard') }}" class="hover:text-primary">Dasbor Mitra</a>
                <span>/</span>
                <span class="text-on-surface font-semibold">Pengaturan Gerai</span>
            </nav>
            <h1 class="text-2xl font-bold mt-1">Pengaturan Gerai & Profil Operasional</h1>
            <p class="text-on-surface-variant text-sm mt-1">Kelola data usaha, dokumen, dan jam operasional.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('mitra.profile.public') }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high transition shadow-sm">
                <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                Lihat Tampilan Publik
            </a>
            <button type="submit" form="formProfil"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary hover:opacity-90 transition shadow-md">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Simpan Perubahan
            </button>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-2 p-1.5 bg-surface-container-low rounded-xl mb-6 overflow-x-auto">
        <button type="button" @click="activeTab = 'profil'"
                :class="activeTab === 'profil' ? 'bg-white text-primary shadow' : 'text-on-surface-variant'"
                class="px-4 py-2 rounded-lg font-medium whitespace-nowrap flex items-center gap-2 transition">
            <span class="material-symbols-outlined text-[18px]">store</span> Profil Usaha
        </button>
        <button type="button" @click="activeTab = 'operasional'"
                :class="activeTab === 'operasional' ? 'bg-white text-primary shadow' : 'text-on-surface-variant'"
                class="px-4 py-2 rounded-lg font-medium whitespace-nowrap flex items-center gap-2 transition">
            <span class="material-symbols-outlined text-[18px]">schedule</span> Jam Operasional
        </button>
        <button type="button" @click="activeTab = 'dokumen'"
                :class="activeTab === 'dokumen' ? 'bg-white text-primary shadow' : 'text-on-surface-variant'"
                class="px-4 py-2 rounded-lg font-medium whitespace-nowrap flex items-center gap-2 transition">
            <span class="material-symbols-outlined text-[18px]">description</span> Dokumen & Legalitas
        </button>
        <button type="button" @click="activeTab = 'foto'"
                :class="activeTab === 'foto' ? 'bg-white text-primary shadow' : 'text-on-surface-variant'"
                class="px-4 py-2 rounded-lg font-medium whitespace-nowrap flex items-center gap-2 transition">
            <span class="material-symbols-outlined text-[18px]">photo_library</span> Foto & Logo
        </button>
    </div>

    <div class="grid grid-cols-12 gap-6">
        {{-- KOLOM KIRI --}}
        <div class="col-span-12 lg:col-span-8 space-y-6">

            {{-- ==================== TAB PROFIL ==================== --}}
            <section x-show="activeTab === 'profil'" x-cloak class="bg-surface-container-lowest p-6 rounded-xl shadow-sm">
                <form id="formProfil" method="POST" action="{{ route('mitra.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h2 class="text-lg font-semibold mb-4">Identitas Usaha</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1">Nama Usaha Resmi *</label>
                            <input type="text" name="business_name" value="{{ old('business_name', $mitra->business_name) }}" required
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Nama Brand / Merk</label>
                            <input type="text" name="brand_name" value="{{ old('brand_name', $mitra->brand_name) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Nama Pemilik *</label>
                            <input type="text" name="owner_name" value="{{ old('owner_name', $mitra->owner_name) }}" required
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Bentuk Usaha *</label>
                            <select name="business_type" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                                @foreach(['perorangan'=>'Perorangan','umkm'=>'UMKM','cv'=>'CV','pt'=>'PT','koperasi'=>'Koperasi'] as $val => $label)
                                    <option value="{{ $val }}" @selected(old('business_type', $mitra->business_type) == $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">NIB</label>
                            <input type="text" name="nib" value="{{ old('nib', $mitra->nib) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1">Deskripsi Usaha</label>
                            <textarea name="description" rows="3"
                                      class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">{{ old('description', $mitra->description) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Kecamatan *</label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan', $mitra->kecamatan) }}" required
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $mitra->phone) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1">Alamat Lengkap *</label>
                            <textarea name="address" rows="2" required
                                      class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">{{ old('address', $mitra->address) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Latitude</label>
                            <input type="text" name="latitude" value="{{ old('latitude', $mitra->latitude) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 font-mono focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Longitude</label>
                            <input type="text" name="longitude" value="{{ old('longitude', $mitra->longitude) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 font-mono focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">WhatsApp</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp', $mitra->whatsapp) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $mitra->email) }}"
                                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
                        </div>

                        {{-- Halal --}}
                        <div class="md:col-span-2 flex items-center gap-4 p-4 bg-surface-container-low rounded-lg">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_halal_certified" value="1"
                                       {{ old('is_halal_certified', $mitra->is_halal_certified) ? 'checked' : '' }}
                                       class="w-5 h-5 accent-primary">
                                <span class="font-medium">Bersertifikat Halal</span>
                            </label>
                            <input type="text" name="halal_cert_number" value="{{ old('halal_cert_number', $mitra->halal_cert_number) }}"
                                   placeholder="Nomor sertifikat hallal"
                                   class="flex-1 px-4 py-2 rounded-lg bg-white border-0 focus:ring-2 focus:ring-primary">
                        </div>
                    </div>
                </form>
            </section>

            {{-- ==================== TAB JAM OPERASIONAL ==================== --}}
            <section x-show="activeTab === 'operasional'" x-cloak class="bg-surface-container-lowest p-6 rounded-xl shadow-sm">
                <form method="POST" action="{{ route('mitra.profile.hours.update') }}">
                    @csrf
                    @method('PUT')

                    <h2 class="text-lg font-semibold mb-4">Jam Operasional</h2>

                    @php
                        $days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                        $hours = $mitra->operationalHours->keyBy('day_of_week');
                    @endphp

                    <div class="space-y-3">
                        @foreach($days as $i => $day)
                            @php $h = $hours->get($i); @endphp
                            <div class="flex flex-wrap items-center gap-3 p-3 bg-surface-container-low rounded-lg">
                                <div class="w-24 font-medium">{{ $day }}</div>
                                <input type="hidden" name="hours[{{ $i }}][day_of_week]" value="{{ $i }}">

                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="hours[{{ $i }}][is_closed]" value="1"
                                           {{ ($h?->is_closed ?? false) ? 'checked' : '' }}
                                           class="accent-primary"
                                           onchange="this.closest('div').querySelectorAll('input[type=time]').forEach(el => el.disabled = this.checked)">
                                    <span class="text-sm">Tutup</span>
                                </label>

                                <input type="time" name="hours[{{ $i }}][open_time]"
                                       value="{{ $h?->open_time ? \Carbon\Carbon::parse($h->open_time)->format('H:i') : '08:00' }}"
                                       {{ ($h?->is_closed ?? false) ? 'disabled' : '' }}
                                       class="px-3 py-1.5 rounded bg-white text-sm">

                                <span>–</span>

                                <input type="time" name="hours[{{ $i }}][close_time]"
                                       value="{{ $h?->close_time ? \Carbon\Carbon::parse($h->close_time)->format('H:i') : '21:00' }}"
                                       {{ ($h?->is_closed ?? false) ? 'disabled' : '' }}
                                       class="px-3 py-1.5 rounded bg-white text-sm">
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary hover:opacity-90">
                            Simpan Jam Operasional
                        </button>
                    </div>
                </form>
            </section>

            {{-- ==================== TAB DOKUMEN ==================== --}}
            <section x-show="activeTab === 'dokumen'" x-cloak class="bg-surface-container-lowest p-6 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold">Dokumen & Legalitas</h2>
                    <a href="{{ route('mitra.profile.rekap') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-sm">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        Lihat Rekap
                    </a>
                </div>

                {{-- Daftar dokumen yang sudah ada --}}
                <div class="mb-6 space-y-2">
                    @forelse($mitra->documents as $doc)
                        <div class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg">
                            <div>
                                <p class="font-medium capitalize">{{ str_replace('_', ' ', $doc->document_type) }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $doc->file_name }} • {{ $doc->status }}</p>
                            </div>
                            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="text-primary text-sm hover:underline">Lihat</a>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant">Belum ada dokumen.</p>
                    @endforelse
                </div>

                {{-- Form upload dokumen baru --}}
                <form method="POST" action="{{ route('mitra.profile.document.upload') }}" enctype="multipart/form-data" class="p-4 bg-surface-container-low rounded-xl">
                    @csrf
                    <h3 class="font-medium mb-3">Unggah Dokumen Baru</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm mb-1">Jenis Dokumen</label>
                            <select name="document_type" required class="w-full px-3 py-2 rounded-lg bg-white border-0">
                                <option value="nib">NIB</option>
                                <option value="halal">Sertifikat Halal</option>
                                <option value="siup">SIUP</option>
                                <option value="npwp">NPWP</option>
                                <option value="ktp_pemilik">KTP Pemilik</option>
                                <option value="izin_lokasi">Izin Lokasi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm mb-1">File (PDF/JPG/PNG max 5MB)</label>
                            <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png"
                                   class="w-full text-sm">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm">
                        Unggah Dokumen
                    </button>
                </form>
            </section>

            {{-- ==================== TAB FOTO ==================== --}}
            <section x-show="activeTab === 'foto'" x-cloak class="bg-surface-container-lowest p-6 rounded-xl shadow-sm">
                <h2 class="text-lg font-semibold mb-4">Logo & Foto Cover</h2>

                <form method="POST" action="{{ route('mitra.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- hidden fields supaya field required tidak kosong --}}
                    <input type="hidden" name="business_name" value="{{ $mitra->business_name }}">
                    <input type="hidden" name="owner_name" value="{{ $mitra->owner_name }}">
                    <input type="hidden" name="business_type" value="{{ $mitra->business_type }}">
                    <input type="hidden" name="kecamatan" value="{{ $mitra->kecamatan }}">
                    <input type="hidden" name="address" value="{{ $mitra->address }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Logo Usaha</label>
                            @if($mitra->logo_path)
                                <img src="{{ asset('storage/'.$mitra->logo_path) }}" class="w-32 h-32 object-cover rounded-xl mb-3 border">
                            @endif
                            <input type="file" name="logo" accept="image/*" class="w-full text-sm">
                            <p class="text-xs text-on-surface-variant mt-1">Max 2MB</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Foto Cover / Tampak Depan</label>
                            @if($mitra->cover_path)
                                <img src="{{ asset('storage/'.$mitra->cover_path) }}" class="w-full h-32 object-cover rounded-xl mb-3 border">
                            @endif
                            <input type="file" name="cover" accept="image/*" class="w-full text-sm">
                            <p class="text-xs text-on-surface-variant mt-1">Max 4MB</p>
                        </div>
                    </div>

                    <button type="submit" class="mt-5 px-5 py-2.5 rounded-lg bg-primary text-on-primary">
                        Simpan Foto
                    </button>
                </form>
            </section>
        </div>

        {{-- KOLOM KANAN (Preview) --}}
        <div class="col-span-12 lg:col-span-4 space-y-5">
            <div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm">
                <h3 class="font-medium mb-3">Pratinjau</h3>
                <div class="relative h-40 rounded-xl overflow-hidden bg-surface-container mb-3">
                    @if($mitra->cover_path)
                        <img src="{{ asset('storage/'.$mitra->cover_path) }}" class="w-full h-full object-cover">
                    @endif
                    @if($mitra->logo_path)
                        <img src="{{ asset('storage/'.$mitra->logo_path) }}" class="absolute bottom-3 left-3 w-14 h-14 rounded-lg border-2 border-white object-cover">
                    @endif
                </div>
                <p class="font-semibold">{{ $mitra->business_name }}</p>
                <p class="text-sm text-on-surface-variant">{{ $mitra->kecamatan }}</p>
                @if($mitra->is_halal_certified)
                    <span class="inline-block mt-2 text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Halal</span>
                @endif
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm">
                <h3 class="font-medium mb-2">Status Verifikasi</h3>
                <p class="capitalize text-sm">{{ str_replace('_', ' ', $mitra->verification_status ?? 'draft') }}</p>
                <p class="text-xs text-on-surface-variant mt-1">Setiap perubahan data akan diajukan ulang untuk ditinjau admin.</p>
            </div>

            <a href="{{ route('mitra.profile.rekap') }}"
               class="block w-full text-center px-4 py-3 rounded-xl bg-surface-container hover:bg-surface-container-high transition font-medium">
                Lihat Rekap Dokumen
            </a>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="mt-6 p-4 bg-surface-container-low rounded-xl flex flex-wrap items-center justify-between gap-4">
        <span class="text-sm text-on-surface-variant">Data tersimpan di database dan akan ditinjau ulang oleh admin.</span>
        <div class="flex gap-3">
            <a href="{{ url('/mitra/dashboard') }}" class="px-4 py-2 rounded-lg bg-surface hover:bg-surface-container">Batal</a>
            <button type="submit" form="formProfil" class="px-6 py-2 rounded-lg bg-primary text-on-primary shadow">
                Simpan Profil
            </button>
        </div>
    </div>
</div>

@push('scripts')
<style>[x-cloak]{display:none!important}</style>
@endpush
@endsection

@extends('layouts.dashboard')

@section('title', 'Tambah Mitra')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-4">

    <div class="mb-6">
        <a href="{{ route('admin.mitra.verifikasi.index') }}" class="text-sm text-on-surface-variant hover:text-primary">
            ← Kembali
        </a>
        <h1 class="text-2xl font-bold mt-2">Tambah Mitra Baru</h1>
        <p class="text-sm text-on-surface-variant">Mitra yang ditambahkan admin akan langsung berstatus Disetujui.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 text-red-800 border border-red-200 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.mitra.verifikasi.store') }}" enctype="multipart/form-data"
          class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-5">
        @csrf

        <h2 class="font-semibold text-lg border-b border-surface-container pb-2">Data Usaha</h2>

        <div>
            <label class="block text-sm font-medium mb-1">Nama Usaha *</label>
            <input type="text" name="business_name" value="{{ old('business_name') }}" required
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>

        <div>
    <label class="block text-sm font-medium mb-1">Kategori Mitra *</label>
    <select name="mitra_category_id" required
            class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        <option value="">— Pilih Kategori —</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('mitra_category_id') == $cat->id)>
                {{ $cat->name ?? $cat->nama ?? $cat->title }}
            </option>
        @endforeach
    </select>
    @error('mitra_category_id')
        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

        <div>
            <label class="block text-sm font-medium mb-1">Nama Pemilik *</label>
            <input type="text" name="owner_name" value="{{ old('owner_name') }}" required
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Email Usaha</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Kecamatan</label>
            <input type="text" name="kecamatan" value="{{ old('kecamatan') }}"
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="address" rows="2"
                      class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Foto Usaha</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-sm">
            </div>
        </div>

        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_halal_certified" value="1" class="w-4 h-4 accent-primary"
                   {{ old('is_halal_certified') ? 'checked' : '' }}>
            <span class="text-sm">Bersertifikat Halal</span>
        </label>

        <h2 class="font-semibold text-lg border-b border-surface-container pb-2 pt-4">Akun Login Mitra</h2>

        <div>
            <label class="block text-sm font-medium mb-1">Nama Akun *</label>
            <input type="text" name="user_name" value="{{ old('user_name') }}" required
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email Login *</label>
            <input type="email" name="user_email" value="{{ old('user_email') }}" required
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password *</label>
            <input type="password" name="user_password" required minlength="6"
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            <p class="text-xs text-on-surface-variant mt-1">Minimal 6 karakter</p>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.mitra.verifikasi.index') }}"
               class="px-4 py-2 rounded-lg bg-surface-container">Batal</a>
            <button type="submit"
                    class="px-6 py-2 rounded-lg bg-primary text-on-primary font-medium">
                Simpan Mitra
            </button>
        </div>
    </form>
</div>
@endsection

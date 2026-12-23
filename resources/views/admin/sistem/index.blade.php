@extends('layouts.dashboard')

@section('title', 'Pengaturan Sistem, Audit & Keamanan')

@section('content')
<div class="flex flex-col w-full">
<!-- Subtle Header Aura & Architectural Geometry Backdrop -->
<div class="relative w-full overflow-hidden bg-surface-container-low px-space-lg py-space-xl">
<div class="absolute -right-20 -top-24 w-96 h-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="absolute left-1/3 -bottom-16 w-80 h-80 rounded-full bg-secondary/5 blur-2xl pointer-events-none"></div>
<!-- Top Breadcrumb & Live System Pill -->
<div class="relative z-10 max-w-7xl mx-auto flex flex-col gap-space-md">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<nav class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<span class="flex items-center gap-1 hover:text-primary transition-colors cursor-pointer">
<span class="material-symbols-outlined text-[16px]">shield_person</span>
            Super Admin
          </span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Tata Kelola Sistem</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-semibold">Pengaturan &amp; Audit Keamanan</span>
</nav>
<div class="flex items-center gap-2 px-3 py-1 bg-surface-container-lowest rounded-full shadow-sm">
<span class="inline-block w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
<span class="font-label-caps text-label-caps text-on-surface uppercase tracking-wider font-bold">BSSN Level 3 Compliance • CSIRT Padang</span>
</div>
</div>
<!-- Hero Header & Global Actions -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div class="max-w-3xl flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="px-2 py-0.5 rounded bg-primary-container text-on-primary font-label-caps text-[10px] tracking-widest uppercase font-bold">Kemanan Siber • Sandi Kota</span>
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Node: CC-A1-PADANG</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
            Pengaturan Sistem, Hak Akses (RBAC), &amp; Audit Keamanan
          </h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Manajemen otentikasi Single Sign-On (SSO) ASN, kontrol hak akses berbasis peran, integrasi gateway Bank Nagari, dan pencatatan jejak audit (audit trail) kepatuhan BSSN.
          </p>
</div>
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<button class="group inline-flex items-center gap-2 px-4 py-2.5 bg-surface-container-lowest hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg rounded-lg shadow-sm transition-all" type="button">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-primary transition-colors">download</span>
<span>Unduh Audit Trail Log (CSV)</span>
</button>
<button class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg rounded-lg shadow-md transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
<span>Simpan Semua Perubahan</span>
</button>
</div>
</div>
</div>
</div>
<!-- Main Canvas Container -->
<div class="max-w-7xl mx-auto w-full px-space-lg py-space-lg flex flex-col gap-space-xl">
<!-- Top Metrics Bento Strip -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md -mt-8 relative z-20">
<!-- Metric 1: Keamanan -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col justify-between gap-space-md group hover:shadow-lg transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Status Keamanan Sistem</span>
<div class="flex items-center gap-1.5 mt-1">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
<span class="font-headline-sm text-headline-sm text-on-surface">Sangat Aman</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">gshield</span>
</div>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-caps text-[11px] text-on-surface-variant">
<span>Threat Score: 0/100</span>
<span class="text-emerald-700 font-semibold">Firewall Aktif</span>
</div>
<div class="w-full h-1.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-emerald-600 rounded-full w-full"></div>
</div>
<span class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">Diskominfo SOC Padang • Terakreditasi BSSN</span>
</div>
</div>
<!-- Metric 2: Akun Terdaftar -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col justify-between gap-space-md group hover:shadow-lg transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total Akun Terdaftar</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">184</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Backoffice</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">badge</span>
</div>
</div>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-[12px] bg-surface-container-low p-2 rounded-lg">
<span><strong class="text-on-surface">6</strong> Admin</span>
<span>•</span>
<span><strong class="text-on-surface">68</strong> OPD</span>
<span>•</span>
<span><strong class="text-on-surface">110</strong> Verifikator</span>
</div>
</div>
<!-- Metric 3: Sesi Aktif -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col justify-between gap-space-md group hover:shadow-lg transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Sesi Login Aktif Hari Ini</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">42</span>
<span class="font-label-caps text-[11px] px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-semibold">2FA Wajib</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[22px]">passkey</span>
</div>
</div>
<div class="flex items-center gap-2 font-body-sm text-[12px] text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">lock</span>
<span>100% menggunakan TOTP Authenticator</span>
</div>
</div>
<!-- Metric 4: Audit Trail 30 Hari -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col justify-between gap-space-md group hover:shadow-lg transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Catatan Log Audit 30 Hari</span>
<div class="flex items-baseline gap-1 mt-1">
<span class="font-headline-sm text-headline-sm text-primary font-bold">12.480</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Event</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[22px]">receipt_long</span>
</div>
</div>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-[11px]">
<span class="flex items-center gap-1 text-emerald-800">
<span class="material-symbols-outlined text-[14px]">lock_clock</span> Kriptografis SHA-256
          </span>
<span class="text-on-surface font-medium">99.99% Konsisten</span>
</div>
</div>
</div>
<!-- Administrative Sub-Navigation Tabs Bar -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
<button class="shrink-0 px-4 py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">
          Umum &amp; Branding Kota
        </button>
<button class="shrink-0 px-4 py-2.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm transition-all flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">manage_accounts</span>
<span>Hak Akses &amp; Pengguna (RBAC)</span>
<span class="px-1.5 py-0.2 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-[10px]">5 Peran</span>
</button>
<button class="shrink-0 px-4 py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">
          Integrasi API &amp; Payment Gateway
        </button>
<button class="shrink-0 px-4 py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">
          Kebijakan Keamanan &amp; Sesi
        </button>
<button class="shrink-0 px-4 py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">
          Log Audit Trail Real-time
        </button>
</div>
</div>
<!-- Main Asymmetric Workspace Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Column (8 Columns): RBAC Table & Audit Trail Activity -->
<div class="lg:col-span-8 flex flex-col gap-space-xl">
<!-- SECTION 1: Role-Based Access Control (RBAC) -->
<section class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="w-1.5 h-4 bg-primary rounded-full"></span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Manajemen Peran &amp; Hak Akses (RBAC)</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Konfigurasi kewenangan akses modul dan wewenang approval dinas pemerintah kota.</p>
</div>
<div class="flex items-center gap-2 shrink-0">
<button class="px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-colors flex items-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">tune</span>
<span>Matriks Izin</span>
</button>
<button class="px-3 py-1.5 bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md rounded-lg shadow-sm transition-colors flex items-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">person_add</span>
<span>+ Tambah Peran</span>
</button>
</div>
</div>
<!-- RBAC Data Table -->
<div class="overflow-x-auto -mx-space-lg px-space-lg">
<table class="w-full text-left font-body-sm text-body-sm">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase">
<th class="py-3 px-4 rounded-l-lg">Nama Peran &amp; Instansi</th>
<th class="py-3 px-4">Cakupan Izin &amp; Modul</th>
<th class="py-3 px-4 text-center">Pengguna Aktif</th>
<th class="py-3 px-4 text-right rounded-r-lg">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Role 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-4 align-top">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center font-bold text-xs shrink-0">
                        SA
                      </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Super Admin Diskominfo</span>
<span class="font-label-caps text-[10px] text-primary uppercase font-semibold">Tier 1 • Root Authority</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-top">
<p class="text-on-surface font-medium mb-1">Akses Penuh Seluruh Modul</p>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Konfigurasi Inti</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Audit Log</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Direct DB Query</span>
</div>
</td>
<td class="py-4 px-4 text-center align-top">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary/10 text-primary font-bold text-xs">
                      6 Akun
                    </span>
</td>
<td class="py-4 px-4 text-right align-top">
<button class="p-1 hover:bg-surface-container rounded text-on-surface-variant hover:text-on-surface transition-colors" title="Edit Peran">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Role 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-4 align-top">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-xs shrink-0">
                        DP
                      </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Admin OPD Pariwisata</span>
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Dinas Pariwisata Kota Padang</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-top">
<p class="text-on-surface font-medium mb-1">Pariwisata &amp; Rekreasi Budaya</p>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Kurasi Destinasi</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Event &amp; E-Tiket</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Moderasi Review</span>
</div>
</td>
<td class="py-4 px-4 text-center align-top">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-medium text-xs">
                      18 Akun
                    </span>
</td>
<td class="py-4 px-4 text-right align-top">
<button class="p-1 hover:bg-surface-container rounded text-on-surface-variant hover:text-on-surface transition-colors" title="Edit Peran">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Role 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-4 align-top">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center font-bold text-xs shrink-0">
                        BP
                      </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Admin Bapenda</span>
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Badan Pendapatan Daerah</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-top">
<p class="text-on-surface font-medium mb-1">Keuangan &amp; Pendapatan Asli Daerah</p>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Monitoring Retribusi</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Mutasi QRIS</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Rekonsiliasi Kasda</span>
</div>
</td>
<td class="py-4 px-4 text-center align-top">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-medium text-xs">
                      14 Akun
                    </span>
</td>
<td class="py-4 px-4 text-right align-top">
<button class="p-1 hover:bg-surface-container rounded text-on-surface-variant hover:text-on-surface transition-colors" title="Edit Peran">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Role 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-4 align-top">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center font-bold text-xs shrink-0">
                        TR
                      </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Tim Reaksi Cepat PUPR / DLH</span>
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Dinas PUPR • Dinas Lingkungan Hidup</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-top">
<p class="text-on-surface font-medium mb-1">Layanan Lapangan &amp; Pengaduan SP4N</p>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Disposisi Aduan</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Upload Berita Acara</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Status Perbaikan</span>
</div>
</td>
<td class="py-4 px-4 text-center align-top">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-medium text-xs">
                      36 Akun
                    </span>
</td>
<td class="py-4 px-4 text-right align-top">
<button class="p-1 hover:bg-surface-container rounded text-on-surface-variant hover:text-on-surface transition-colors" title="Edit Peran">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Role 5 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-4 align-top">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container text-on-surface flex items-center justify-center font-bold text-xs shrink-0">
                        VM
                      </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Verifikator Mitra Usaha</span>
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Dinas Perindag • Dinkes Padang</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-top">
<p class="text-on-surface font-medium mb-1">Standardisasi UMKM &amp; Kuliner Pusaka</p>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Verifikasi NIB</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Sertifikasi Halal</span>
<span class="px-2 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-on-surface-variant">Higienitas Dinkes</span>
</div>
</td>
<td class="py-4 px-4 text-center align-top">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-medium text-xs">
                      110 Akun
                    </span>
</td>
<td class="py-4 px-4 text-right align-top">
<button class="p-1 hover:bg-surface-container rounded text-on-surface-variant hover:text-on-surface transition-colors" title="Edit Peran">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- SECTION 4: Log Jejak Audit Terkini (Audit Trail Log) -->
<section class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="w-1.5 h-4 bg-secondary rounded-full"></span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Log Jejak Audit Terkini (Real-time Audit Trail)</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pencatatan kriptografis aktivitas administratif dengan integritas non-repudiation.</p>
</div>
<div class="flex items-center gap-2">
<div class="flex items-center gap-1.5 px-2.5 py-1 bg-surface-container-low rounded-lg font-label-caps text-[10px] text-on-surface-variant">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span>
<span>Streaming Event 1s</span>
</div>
</div>
</div>
<!-- Log Timeline Feed -->
<div class="flex flex-col gap-3">
<!-- Log Entry 1 -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col sm:flex-row sm:items-start justify-between gap-space-sm hover:bg-surface-container transition-colors">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">edit_calendar</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<span class="font-title-md text-title-md text-on-surface font-semibold">Super Admin Boby F.</span>
<span class="px-2 py-0.2 rounded bg-surface-container-highest text-on-surface font-label-caps text-[10px]">TICKET_QUOTA_MOD</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">10 Menit lalu</span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-1">
                    Mengubah kuota tiket <strong class="text-primary font-semibold">Festival Siti Nurbaya 2025</strong> dari <span class="line-through text-on-surface-variant">1.000</span> menjadi <span class="text-emerald-700 font-bold">1.500 tiket</span>.
                  </p>
<div class="flex flex-wrap items-center gap-4 mt-2 text-on-surface-variant font-label-caps text-[11px]">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">desktop_windows</span> IP: 103.142.18.2 (Balaikota Padang)
                    </span>
<span class="font-mono text-primary font-semibold">Hash: #AUD-88219-SHA256</span>
</div>
</div>
</div>
<span class="px-2 py-1 rounded bg-surface-container font-label-caps text-[10px] text-on-surface uppercase font-bold shrink-0 self-start">
                Tervalidasi
              </span>
</div>
<!-- Log Entry 2 -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col sm:flex-row sm:items-start justify-between gap-space-sm hover:bg-surface-container transition-colors">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">file_download</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<span class="font-title-md text-title-md text-on-surface font-semibold">Admin Bapenda Hendra</span>
<span class="px-2 py-0.2 rounded bg-surface-container-highest text-on-surface font-label-caps text-[10px]">DATA_EXPORT_RETRIBUSI</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">25 Menit lalu</span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-1">
                    Mengekspor rekap penerimaan retribusi bulanan pasar tradisional &amp; pantai Air Manis ke format <span class="font-semibold text-on-surface">CSV (Enkripsi Arsip Aktif)</span>.
                  </p>
<div class="flex flex-wrap items-center gap-4 mt-2 text-on-surface-variant font-label-caps text-[11px]">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">lan</span> IP: 103.142.18.14 (Gedung Bapenda Bagindo Azizchan)
                    </span>
<span class="font-mono text-on-surface-variant">Hash: #AUD-88218-SHA256</span>
</div>
</div>
</div>
<span class="px-2 py-1 rounded bg-surface-container font-label-caps text-[10px] text-on-surface uppercase font-bold shrink-0 self-start">
                Tervalidasi
              </span>
</div>
<!-- Log Entry 3 -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col sm:flex-row sm:items-start justify-between gap-space-sm hover:bg-surface-container transition-colors">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<span class="font-title-md text-title-md text-on-surface font-semibold">Admin Dispar Maya</span>
<span class="px-2 py-0.2 rounded bg-surface-container-highest text-on-surface font-label-caps text-[10px]">HERITAGE_APPROVE</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">1 Jam lalu</span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-1">
                    Menyetujui sertifikasi kurasi gerai kuliner <strong class="text-on-surface font-semibold">RM Selamat Padang Baru</strong> status badge <span class="text-secondary font-bold">Pusaka Minang Heritage</span>.
                  </p>
<div class="flex flex-wrap items-center gap-4 mt-2 text-on-surface-variant font-label-caps text-[11px]">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">router</span> IP: 180.252.11.4 (Telkom Padang VPN ASN)
                    </span>
<span class="font-mono text-on-surface-variant">Hash: #AUD-88217-SHA256</span>
</div>
</div>
</div>
<span class="px-2 py-1 rounded bg-surface-container font-label-caps text-[10px] text-on-surface uppercase font-bold shrink-0 self-start">
                Tervalidasi
              </span>
</div>
<!-- Log Entry 4: Cron Job -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col sm:flex-row sm:items-start justify-between gap-space-sm hover:bg-surface-container transition-colors">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">sync_alt</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<span class="font-title-md text-title-md text-on-surface font-semibold">Sistem Otomatis (Cron Daemon)</span>
<span class="px-2 py-0.2 rounded bg-surface-container-highest text-on-surface font-label-caps text-[10px]">BANK_SETTLEMENT</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">00:00 WIB Hari Ini</span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-1">
                    Melakukan penarikan &amp; settlement dana QRIS Bank Nagari ke rekening Kas Daerah (Kasda): <strong class="text-primary font-bold">Rp 128.450.000,-</strong>
</p>
<div class="flex flex-wrap items-center gap-4 mt-2 text-on-surface-variant font-label-caps text-[11px]">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">dns</span> Host: host-settle-01.banknagari.co.id
                    </span>
<span class="font-mono text-emerald-700 font-bold">Status: Settlement Berhasil (ACK_200)</span>
</div>
</div>
</div>
<span class="px-2 py-1 rounded bg-emerald-100 text-emerald-800 font-label-caps text-[10px] uppercase font-bold shrink-0 self-start">
                Otomatis
              </span>
</div>
</div>
<!-- Bottom View All Action -->
<div class="pt-space-xs flex justify-center">
<button class="px-4 py-2 text-on-surface-variant hover:text-primary font-label-md text-label-md flex items-center gap-1 transition-colors" type="button">
<span>Buka Seluruh 12.480 Baris Audit Trail di Database Explorer</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
</div>
</section>
</div>
<!-- Right Column (4 Columns): Gateway Integrations & Security Policies -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- SECTION 2: Integrasi Gateway & Konektivitas Eksternal -->
<section class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-1">
<div class="flex items-center gap-2">
<span class="w-1.5 h-4 bg-primary rounded-full"></span>
<h2 class="font-title-md text-title-md text-on-surface font-bold">Integrasi Gateway</h2>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-[10px] font-bold">4/4 Terhubung</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Konektivitas host perbankan daerah &amp; interoperabilitas kementerian pusat.</p>
<!-- Integration Cards List -->
<div class="flex flex-col gap-3">
<!-- Bank Nagari -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded bg-surface-container-lowest flex items-center justify-center font-bold text-xs text-primary shadow-sm">
                    BN
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold leading-tight">Bank Nagari Host-to-Host</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">QRIS Dinamis &amp; Kasda Gateway</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-[10px] font-bold">Online</span>
</div>
<div class="p-2 bg-surface-container-lowest rounded-lg flex flex-col gap-1 font-mono text-[11px] text-on-surface-variant break-all">
<div class="text-[10px] text-on-surface-variant font-body-sm uppercase">Endpoint Terverifikasi:</div>
<div class="text-on-surface select-all">https://api.banknagari.co.id/v2/padang-retribusi</div>
</div>
<div class="flex items-center justify-between font-label-caps text-[10px] text-on-surface-variant">
<span>Latency Respon: <strong class="text-emerald-700">24ms</strong></span>
<span>TLS 1.3 mTLS Aktif</span>
</div>
</div>
<!-- BSrE BSSN -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded bg-surface-container-lowest flex items-center justify-center font-bold text-xs text-secondary shadow-sm">
                    BS
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold leading-tight">BSSN Layanan BSrE</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">Sertifikasi Tanda Tangan Elektronik</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-[10px] font-bold">Terintegrasi</span>
</div>
<p class="font-body-sm text-[12px] text-on-surface-variant">
                Digunakan untuk penerbitan E-Tiket berbarcode aman &amp; legalisir SK Walikota tanpa tanda tangan basah.
              </p>
</div>
<!-- OSS RBA -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded bg-surface-container-lowest flex items-center justify-center font-bold text-xs text-on-surface shadow-sm">
                    OS
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold leading-tight">Sistem OSS RBA Kemeninvest</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">Sinkronisasi NIB Berbasis Risiko</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-caps text-[10px] font-semibold">Auto-Sync</span>
</div>
<p class="font-body-sm text-[12px] text-on-surface-variant">
                Validasi instan perizinan 850+ kedai kuliner tradisional &amp; akomodasi homestay Kota Padang.
              </p>
</div>
<!-- BPJPH Halal -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded bg-surface-container-lowest flex items-center justify-center font-bold text-xs text-on-surface shadow-sm">
                    SH
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold leading-tight">Portal SIHALAL BPJPH</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">Badan Penyelenggara Jaminan Halal</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-[10px] font-bold">Terhubung</span>
</div>
<p class="font-body-sm text-[12px] text-on-surface-variant">
                Verifikasi real-time nomor registrasi Halal Indonesia produk Rendang &amp; jajanan Minang.
              </p>
</div>
</div>
</section>
<!-- SECTION 3: Kebijakan Keamanan & Otentikasi -->
<section class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-1">
<div class="flex items-center gap-2">
<span class="w-1.5 h-4 bg-primary-container rounded-full"></span>
<h2 class="font-title-md text-title-md text-on-surface font-bold">Kebijakan Keamanan &amp; Sesi</h2>
</div>
<span class="material-symbols-outlined text-[20px] text-primary">security</span>
</div>
<div class="flex flex-col gap-space-md divide-y divide-surface-container">
<!-- Policy 1: Session Timeout -->
<div class="flex items-start justify-between gap-space-sm pt-2">
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Idle Session Timeout</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Otomatis logout akun jika tidak aktif selama 30 menit.</span>
</div>
<div class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</div>
</div>
<!-- Policy 2: 2FA Enforcement -->
<div class="flex items-start justify-between gap-space-sm pt-space-sm">
<div class="flex flex-col gap-0.5">
<div class="flex items-center gap-1.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Mandatory 2FA (TOTP)</span>
<span class="px-1.5 py-0.2 rounded bg-primary-container text-on-primary font-label-caps text-[9px] uppercase">Wajib</span>
</div>
<span class="font-body-sm text-[12px] text-on-surface-variant">Semua pejabat ASN level Supervisor (Eselon IV) ke atas.</span>
</div>
<div class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</div>
</div>
<!-- Policy 3: Enkripsi NIK -->
<div class="flex items-start justify-between gap-space-sm pt-space-sm">
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Enkripsi Data Pribadi (UU PDP)</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Enkripsi AES-256 GCM pada NIK warga pemohon &amp; nomor telepon.</span>
</div>
<span class="material-symbols-outlined text-emerald-700 text-[20px] shrink-0">lock</span>
</div>
<!-- Policy 4: IP Whitelist -->
<div class="flex flex-col gap-2 pt-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">IP Whitelist Ruang Server</span>
<span class="font-label-caps text-[10px] text-secondary font-bold">2 Range Aktif</span>
</div>
<div class="p-2.5 bg-surface-container-low rounded-lg flex flex-col gap-1 text-[11px] font-mono text-on-surface">
<div class="flex items-center justify-between">
<span>103.142.18.0/24</span>
<span class="text-on-surface-variant font-body-sm">Balaikota Padang</span>
</div>
<div class="flex items-center justify-between">
<span>103.142.19.0/26</span>
<span class="text-on-surface-variant font-body-sm">Command Center Aie Pacah</span>
</div>
</div>
</div>
</div>
</section>
<!-- Command Center Live Server Badge -->
<div class="p-space-md bg-surface-container rounded-xl flex items-center justify-between gap-space-sm shadow-sm">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-[24px] text-primary">dns</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Klaster Server Balaikota Padang</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Sync Time: NTP Diskominfo Sumbar • UTC+7</span>
</div>
</div>
<span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
</div>
</div>
</div>
</div>
<!-- Interactive JavaScript Micro-interactions -->

</div></div>

    </form>
@endsection

@extends('layouts.dashboard')

@section('title', 'Ulasan Pengunjung & Manajemen Reputasi')

@section('content')
@php
    $eventReviewCount = $eventReviewCount ?? 0;
    $eventId = $eventId ?? null;
    $mitraEvents = $mitraEvents ?? collect();
@endphp

<div class="flex flex-col w-full pb-space-xl">

    @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 rounded-xl bg-red-50 text-red-800 border border-red-200 flex items-center gap-2">
            <span class="material-symbols-outlined">error</span>
            {{ session('error') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-lg">
        <div>
            <div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-1">
                <a href="{{ route('mitra.dashboard') }}" class="hover:text-primary transition-colors">Dasbor Mitra</a>
                <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                <span class="text-primary font-bold">Ulasan Pengunjung</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Ulasan Pengunjung & Manajemen Reputasi</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-0.5">
                Pantau dan balas ulasan dari pengunjung mitra maupun peserta event secara resmi.
            </p>
        </div>
    </div>

    {{-- Metric Overview --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg mb-space-lg">
        <div class="lg:col-span-7 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
            <div class="flex items-start justify-between border-b pb-space-sm mb-space-md border-surface-container-high">
                <div>
                    <span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary">Skor Agregat Mitra</span>
                    <h2 class="font-title-md text-title-md text-on-surface">Kepuasan Pelanggan</h2>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-space-md items-center">
                <div class="sm:col-span-5 flex flex-col items-center justify-center p-space-md bg-surface-container-low rounded-xl text-center">
                    <div class="text-[52px] font-extrabold leading-none tracking-tight text-primary">
                        {{ number_format($avgRating, 1) }}
                    </div>
                    <div class="flex items-center gap-0.5 text-secondary mt-2">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' {{ $i <= round($avgRating) ? 1 : 0 }};">star</span>
                        @endfor
                    </div>
                    <p class="font-label-md text-label-sm text-on-surface-variant mt-2 font-medium">
                        Berdasarkan {{ number_format($totalReviews) }} Ulasan
                    </p>
                </div>
                <div class="sm:col-span-7 flex flex-col gap-2">
                    @foreach($ratingBreakdown as $star => $data)
                        <div class="flex items-center gap-space-sm">
                            <div class="flex items-center gap-1 w-16 text-right justify-end font-label-md text-label-sm text-on-surface">
                                <span>{{ $star }}</span>
                                <span class="material-symbols-outlined text-[14px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
                            </div>
                            <div class="flex-1 h-3 rounded-full bg-surface-container-high overflow-hidden">
                                <div class="h-full bg-primary-container rounded-full" style="width: {{ $data['percent'] }}%;"></div>
                            </div>
                            <span class="font-label-caps text-label-caps text-on-surface w-20 text-right">
                                {{ $data['percent'] }}% ({{ $data['count'] }})
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-center">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="font-title-md text-on-surface">Total Ulasan</span>
                    <span class="font-headline-sm text-primary font-bold">{{ number_format($totalReviews) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-title-md text-on-surface">Ulasan Event</span>
                    <span class="font-headline-sm text-secondary font-bold">{{ number_format($eventReviewCount) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-title-md text-on-surface">Belum Dibalas</span>
                    <span class="font-headline-sm text-error font-bold">{{ number_format($unrepliedCount) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-title-md text-on-surface">Rata-rata Rating</span>
                    <span class="font-headline-sm text-primary font-bold">{{ number_format($avgRating, 1) }} / 5</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="flex flex-col gap-space-sm mb-space-md">
        <form method="GET" action="{{ route('mitra.ulasan.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-sm">
            <input type="hidden" name="filter" value="{{ $filter }}">
            @if($rating)
                <input type="hidden" name="rating" value="{{ $rating }}">
            @endif

            <div class="flex flex-1 flex-col sm:flex-row gap-2 max-w-3xl">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                    <input type="text" name="q" value="{{ $search }}"
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm shadow-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20"
                           placeholder="Cari ulasan, nama pengulas, judul event, atau kode tiket...">
                </div>

                @if($mitraEvents->isNotEmpty())
                    <select name="event_id" onchange="this.form.submit()"
                            class="px-3.5 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Semua Event</option>
                        @foreach($mitraEvents as $ev)
                            <option value="{{ $ev->id }}" @selected((int) $eventId === (int) $ev->id)>{{ $ev->title }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ route('mitra.ulasan.index') }}"
                   class="px-4 py-2 rounded-full font-label-md text-label-sm shadow-sm flex items-center gap-1.5 shrink-0
                   {{ $filter === 'all' && !$rating && !$eventId ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low' }}">
                    Semua
                    <span class="px-1.5 rounded-full bg-secondary-container text-on-secondary-fixed text-[11px] font-bold">{{ $totalReviews }}</span>
                </a>
                <a href="{{ route('mitra.ulasan.index', ['filter' => 'event']) }}"
                   class="px-4 py-2 rounded-full font-label-md text-label-sm shadow-sm flex items-center gap-1.5 shrink-0
                   {{ $filter === 'event' ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low' }}">
                    Ulasan Event
                    <span class="px-1.5 rounded-full bg-secondary-container text-on-secondary-fixed text-[11px] font-bold">{{ $eventReviewCount }}</span>
                </a>
                <a href="{{ route('mitra.ulasan.index', ['filter' => 'unreplied']) }}"
                   class="px-4 py-2 rounded-full font-label-md text-label-sm shadow-sm flex items-center gap-1.5 shrink-0
                   {{ $filter === 'unreplied' ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low' }}">
                    Belum Dibalas
                    <span class="px-1.5 rounded-full bg-error-container text-on-error-container text-[11px] font-bold">{{ $unrepliedCount }}</span>
                </a>
            </div>
        </form>

        <div class="flex items-center gap-2 flex-wrap">
            <span class="font-label-md text-label-sm text-on-surface font-semibold">Filter Rating:</span>
            <a href="{{ route('mitra.ulasan.index', array_filter(['filter' => $filter, 'q' => $search, 'event_id' => $eventId])) }}"
               class="px-2.5 py-1 rounded-md text-xs font-label-md {{ !$rating ? 'bg-surface-container-low text-primary font-bold' : 'bg-surface-container-lowest hover:bg-surface-container-low' }}">
                Semua
            </a>
            @for($i = 5; $i >= 1; $i--)
                <a href="{{ route('mitra.ulasan.index', array_filter(['filter' => $filter, 'rating' => $i, 'q' => $search, 'event_id' => $eventId])) }}"
                   class="px-2.5 py-1 rounded-md text-xs font-label-md {{ $rating == $i ? 'bg-surface-container-low text-primary font-bold' : 'bg-surface-container-lowest hover:bg-surface-container-low' }}">
                    {{ $i }} ★
                </a>
            @endfor
        </div>
    </div>

    {{-- Review List --}}
    <div class="flex flex-col gap-space-md">
        @forelse($reviews as $review)
            @php
                $reviewKey    = $review->unique_key ?? ('rev-' . $review->id);
                $reviewerName = $review->user?->name ?? 'Pengunjung';
                $reviewText   = $review->comment ?? $review->isi ?? $review->review ?? $review->content ?? '-';
                $replyText    = $review->reply ?? null;
                $repliedAt    = $review->replied_at ?? null;
                $photos       = is_array($review->photos ?? null) ? $review->photos : [];
            @endphp

            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-space-sm mb-space-sm">
                    <div class="flex items-start gap-space-sm">
                        <div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-headline-sm shadow-sm shrink-0">
                            {{ mb_strtoupper(mb_substr($reviewerName, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex items-center flex-wrap gap-2">
                                <h4 class="font-title-md text-title-md text-on-surface">
                                    {{ $reviewerName }}
                                </h4>
                                @if(($review->source_type ?? null) === 'event' && !empty($review->event_title))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-secondary-container text-on-secondary-fixed">
                                        <span class="material-symbols-outlined text-[13px]">event</span>
                                        Event: {{ $review->event_title }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-surface-container-high text-on-surface-variant">
                                        Ulasan Mitra
                                    </span>
                                @endif
                                @if(!empty($review->ticket_code))
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-mono bg-green-50 text-green-700 border border-green-200">
                                        <span class="material-symbols-outlined text-[13px]">verified</span>
                                        {{ $review->ticket_code }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 mt-1 text-outline font-body-sm text-body-sm">
                                <span>{{ $review->created_at ? \Carbon\Carbon::parse($review->created_at)->format('d M Y, H:i') : '-' }} WIB</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 self-start">
                        <div class="flex items-center gap-0.5 px-3 py-1 rounded-full bg-surface-container-low text-secondary">
                            <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="font-label-lg text-label-md font-bold text-on-surface">{{ number_format((float) $review->rating, 1) }}</span>
                        </div>
                    </div>
                </div>

                <div class="my-space-sm">
                    @if(!empty($review->title) && $review->title !== 'Ulasan Peserta')
                        <p class="font-title-md text-sm text-on-surface font-semibold mb-1">{{ $review->title }}</p>
                    @endif
                    <p class="font-body-md text-body-md text-on-surface leading-relaxed">
                        {{ $reviewText }}
                    </p>
                </div>

                {{-- Foto ulasan (jika ada) --}}
                @if(!empty($photos))
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-space-sm my-space-md">
                        @foreach($photos as $photo)
                            <div class="aspect-square rounded-lg overflow-hidden relative shadow-sm">
                                <img src="{{ str_starts_with($photo, 'http') ? $photo : asset('storage/' . ltrim($photo, '/')) }}"
                                     class="w-full h-full object-cover" alt="Foto ulasan">
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Sudah ada balasan --}}
                @if($replyText)
                    <div class="mt-space-md p-space-md rounded-xl bg-surface-container-low border-l-4 border-primary">
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-primary text-on-primary flex items-center justify-center font-bold text-[11px]">RP</div>
                                <span class="font-title-md text-label-md text-on-surface font-bold">Tanggapan Resmi Mitra</span>
                            </div>
                            @if($repliedAt)
                                <span class="text-xs text-outline">{{ \Carbon\Carbon::parse($repliedAt)->format('d M Y, H:i') }} WIB</span>
                            @endif
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed pl-8">
                            {{ $replyText }}
                        </p>
                    </div>
                @else
                    {{-- Form balas --}}
                    <div class="mt-space-md pt-space-sm border-t border-surface-container-high">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2 text-error text-xs font-semibold">
                                <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
                                <span>Menunggu Tanggapan</span>
                            </div>
                            <button type="button"
                                    onclick="document.getElementById('reply-box-{{ $reviewKey }}').classList.toggle('hidden')"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-sm transition-all shadow-sm cursor-pointer">
                                <span class="material-symbols-outlined text-[17px]">reply</span>
                                Balas Ulasan
                            </button>
                        </div>

                        <div class="hidden mt-space-md p-space-md bg-surface-container-low rounded-xl" id="reply-box-{{ $reviewKey }}">
                            <form method="POST" action="{{ route('mitra.ulasan.reply', $review->id) }}">
                                @csrf
                                @if(!empty($review->source_table))
                                    <input type="hidden" name="source_table" value="{{ $review->source_table }}">
                                @endif
                                <textarea name="reply" rows="3" required
                                          class="w-full p-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20"
                                          placeholder="Tulis balasan resmi..."></textarea>
                                <div class="flex items-center justify-end gap-2 mt-2">
                                    <button type="button"
                                            onclick="document.getElementById('reply-box-{{ $reviewKey }}').classList.add('hidden')"
                                            class="px-3 py-1.5 text-xs text-on-surface-variant font-label-md hover:bg-surface-container rounded-lg cursor-pointer">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="px-4 py-1.5 bg-primary-container text-on-primary text-xs font-label-md rounded-lg shadow-sm hover:bg-primary cursor-pointer">
                                        Kirim Balasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-surface-container-lowest p-10 rounded-xl shadow-sm text-center text-on-surface-variant">
                Belum ada ulasan dari pengunjung.
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($reviews->hasPages())
        <div class="mt-space-lg">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection

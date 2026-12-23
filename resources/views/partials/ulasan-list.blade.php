{{-- Daftar ulasan Wisata/Kuliner. $ulasan = paginator UlasanWisata --}}
<div class="divide-y divide-surface-container">
    @forelse ($ulasan as $r)
        <article class="flex gap-4 py-5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-primary-fixed font-jakarta font-bold text-primary">{{ strtoupper(mb_substr($r->nama ?: ($r->user->name ?? 'P'), 0, 1)) }}</span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span class="font-semibold text-on-surface">{{ $r->nama ?: ($r->user->name ?? 'Pengunjung') }}</span>
                    <x-stars :rating="$r->rating" size="h-3.5 w-3.5" />
                    <time class="meta" datetime="{{ $r->created_at->toIso8601String() }}">{{ $r->created_at->diffForHumans() }}</time>
                    @if ($r->pendaftaran_tiket_id)<span class="badge badge-success">Pemegang tiket</span>@endif
                </div>
                @if ($r->komentar)<p class="mt-1.5 leading-relaxed text-on-surface-variant">{{ $r->komentar }}</p>@endif
            </div>
        </article>
    @empty
        <p class="py-10 text-center text-sm text-on-surface-variant">Belum ada ulasan. Jadilah yang pertama berbagi pengalaman.</p>
    @endforelse
</div>
<div class="mt-4">{{ $ulasan->fragment('ulasan')->links() }}</div>

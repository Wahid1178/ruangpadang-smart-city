
<div class="bagian">

    <div class="bagian-judul">
        <h2>Ulasan Pengunjung</h2>

        <span class="meta">
            {{ $usaha->ulasans_count }} ulasan
        </span>
    </div>

    <div class="detail-panel" style="margin-bottom:20px;">

        <h2 class="rating">
            ★ {{ number_format($usaha->ulasans_avg_rating ?? 0, 1) }}/5
        </h2>

        <p class="meta">
            Rating rata-rata pengunjung
        </p>

    </div>

    <div class="daftar-ulasan">

        @forelse ($usaha->ulasans as $ulasan)

            <article class="ulasan-item">

                <div class="ulasan-header">

                    <strong>{{ $ulasan->nama }}</strong>

                    <span class="rating">
                        ★ {{ $ulasan->rating }}/5
                    </span>

                </div>

                @if ($ulasan->menu)
                    <p class="meta">
                        Menu: {{ $ulasan->menu }}
                    </p>
                @endif

                <p style="margin-top:12px;">
                    {{ $ulasan->isi }}
                </p>

                <p class="meta" style="margin-top:12px;">
                    {{ $ulasan->created_at->format('d M Y, H:i') }}
                </p>

            </article>

        @empty

            <div class="kotak-kosong">
                Belum ada ulasan. Jadilah pengunjung pertama
                yang memberikan ulasan!
            </div>

        @endforelse

    </div>

</div>

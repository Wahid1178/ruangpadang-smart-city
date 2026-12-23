{{-- Kepala halaman modul: $kicker, $title, $sub, $img (path relatif public, opsional) --}}
<section class="border-b border-arang/10">
    <div class="mx-auto grid max-w-7xl items-end gap-8 px-4 pb-10 pt-12 sm:px-6 lg:grid-cols-12 lg:pt-16">
        <div class="lg:col-span-6">
            <p class="kicker text-marawa-700">{{ $kicker }}</p>
            <h1 class="mt-3 font-display text-4xl leading-[1.08] sm:text-5xl lg:text-[3.4rem]">{{ $title }}</h1>
            @isset($sub)<p class="mt-4 max-w-xl text-lg leading-relaxed text-stone-600">{{ $sub }}</p>@endisset
        </div>
        @isset($img)
            <figure class="hidden lg:col-span-6 lg:block">
                <img src="{{ asset($img) }}" alt="" class="aspect-[2/1] w-full rounded-md object-cover">
                <figcaption class="mt-2 text-right text-stone-400"><x-credit :path="$img" /></figcaption>
            </figure>
        @endisset
    </div>
</section>

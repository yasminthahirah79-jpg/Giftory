@extends('layouts.app')
@section('title', __('Setiap hadiah, sebuah cerita'))
@section('body', 'hero-page')
@section('content')
<section class="hero">
    <span class="orb a"></span><span class="orb b"></span>
    <div class="container">
        <div class="hero-grid">
            <div>
                <p class="eyebrow">THOUGHTFULLY CURATED. BEAUTIFULLY GIVEN.</p>
                <h1><span class="line" style="--i:0"><span>{{ __('Setiap hadiah,') }}</span></span><span class="line" style="--i:1"><span><em>{{ __('sebuah cerita.') }}</em></span></span></h1>
                <p class="lead">{{ __('Rayakan mereka yang berarti dengan hampers istimewa. Dikurasi dengan hati, dirangkai untuk setiap momen.') }}</p>
                <div class="hero-cta">
                    <a href="{{ route('koleksi.index') }}" class="btn btn-light">{{ __('Jelajahi koleksi') }} <x-icon n="arrow"/></a>
                    <a href="{{ route('custom.create') }}" class="btn btn-line-light">{{ __('Rangkai hampersmu') }}</a>
                </div>
                <p style="font-size:.7rem;letter-spacing:.24em;text-transform:uppercase;color:rgba(255,255,255,.55)">{{ __('Dibuat dengan perhatian. Dikirim dengan kasih.') }}</p>
            </div>
            <div class="hero-art">
                <div class="arch-line"></div>
                <div class="arch kenburns"><img src="{{ asset('images/hero.jpg') }}" alt="{{ __('Hampers Giftory: kotak eggplant, cokelat, teh, madu, dan pita emas') }}" data-parallax="0.04" width="900" height="1100" fetchpriority="high"></div>
                <div class="badge-wrap">
                    <svg class="badge-spin" viewBox="0 0 132 132" aria-hidden="true"><defs><path id="circ" d="M66,66 m-50,0 a50,50 0 1,1 100,0 a50,50 0 1,1 -100,0"/></defs><text font-size="9.4" letter-spacing="3.1" fill="currentColor" font-family="DM Sans, sans-serif"><textPath href="#circ" textLength="312">GIFTORY · THOUGHTFULLY CURATED · BEAUTIFULLY GIVEN ·</textPath></text></svg>
                    <x-icon n="gift" style="position:absolute"/>
                </div>
            </div>
        </div>
        <div class="value-strip reveal-stagger">
            <div class="rv"><b>01</b>{{ __('Kurasi artisan lokal') }}</div>
            <div class="rv"><b>02</b>{{ __('Kemasan penuh perhatian') }}</div>
            <div class="rv"><b>03</b>{{ __('Personal untuk penerima') }}</div>
            <div class="rv"><b>04</b>{{ __('Untuk segala perayaan') }}</div>
        </div>
    </div>
    <div class="scroll-cue">Scroll</div>
</section>

@php $semua = \App\Models\KategoriEvent::where('is_active', true)->pluck('nama_kategori'); @endphp
@if($semua->count())
<div class="marquee" aria-hidden="true"><div class="track">
    @for($r = 0; $r < 2; $r++)@foreach($semua as $n)<span>{{ $n }}</span>@endforeach @endfor
</div></div>
@endif

<section class="section">
    <div class="container">
        <div class="sec-head">
            <span class="num rv">01</span>
            <div class="rv"><p class="eyebrow">{{ __('UNTUK SEMUA MOMEN') }}</p><h2>{{ __('Ada banyak alasan') }} <em>{{ __('untuk memberi.') }}</em></h2><p>{{ __('Dari hari besar hingga kejutan kecil yang tak terduga.') }}</p></div>
            <a href="{{ route('perayaan.index') }}" class="btn btn-line btn-sm rv">{{ __('Lihat semua perayaan') }} <x-icon n="arrow"/></a>
        </div>
        @php $sub = ['Idul Fitri' => 'Hangatnya silaturahmi', 'Birthday' => 'Satu tahun, cerita baru', 'Wedding' => 'Awal kisah selamanya', 'Corporate Gifts' => 'Apresiasi yang berkesan']; @endphp
        <div class="cat-grid">
            @foreach($kategori as $k)<x-category-card :k="$k" :sub="isset($sub[$k->nama_kategori]) ? __($sub[$k->nama_kategori]) : null"/>@endforeach
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <div class="sec-head">
            <span class="num rv">02</span>
            <div class="rv"><p class="eyebrow">GIFTORY SIGNATURE</p><h2>{{ __('Dirangkai untuk') }} <em>{{ __('membuatnya tersenyum.') }}</em></h2><p>{{ __('Pilihan siap pakai dengan harga tetap. Indah tanpa perlu menunggu penawaran.') }}</p></div>
            <a href="{{ route('koleksi.index') }}" class="btn btn-line btn-sm rv">{{ __('Semua koleksi') }} <x-icon n="arrow"/></a>
        </div>
        @if($signature->count())
            <div class="grid reveal-stagger">@foreach($signature as $p)<x-product-card :p="$p"/>@endforeach</div>
        @else
            <x-empty icon="gift" :title="__('Koleksi sedang dikurasi')" :text="__('Produk siap pakai akan tampil di sini.')"/>
        @endif
    </div>
</section>

<section class="section dark">
    <div class="container split">
        <div class="photo rv rv-l"><div class="frame"><img src="{{ asset('images/custom.jpg') }}" alt="{{ __('Hampers custom berisi kelinci, cokelat, lilin, dan bunga dalam kotak eggplant') }}" loading="lazy" width="900" height="1000"></div></div>
        <div class="rv rv-r">
            <p class="eyebrow" style="color:#e7c9c4">UNIQUELY YOURS</p>
            <h2>{{ __('Kamu yang memilih.') }}<br><em>{{ __('Kami yang merangkai.') }}</em></h2>
            <p style="color:rgba(255,255,255,.75);max-width:30rem">{{ __('Pilih isi, tentukan kemasan, tulis pesanmu. Tim kami menyiapkan penawaran khusus sebelum kamu membayar.') }}</p>
            <ol class="steps">
                <li><b>01</b><div><strong>{{ __('Temukan ceritanya') }}</strong><span>{{ __('Pilih koleksi atau rangkai hampers custom.') }}</span></div></li>
                <li><b>02</b><div><strong>{{ __('Tambahkan sentuhanmu') }}</strong><span>{{ __('Lengkapi penerima dan kartu ucapan opsional.') }}</span></div></li>
                <li><b>03</b><div><strong>{{ __('Kami siapkan dengan hati') }}</strong><span>{{ __('Pembayaran diverifikasi sebelum produksi dimulai.') }}</span></div></li>
            </ol>
            <a href="{{ route('custom.create') }}" class="btn btn-light">{{ __('Mulai custom hampers') }} <x-icon n="arrow"/></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container quote rv">
        <x-icon n="sparkle" style="width:34px;height:34px;color:var(--rose);margin-bottom:22px"/>
        <blockquote>{{ __('Bukan sekadar isi kotaknya,') }} <em>{{ __('tapi perasaan yang ikut sampai.') }}</em></blockquote>
        <cite style="color:var(--accent)">GIFTORY · THE ART OF THOUGHTFUL GIVING</cite>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <div class="sec-head">
            <span class="num rv">03</span>
            <div class="rv"><p class="eyebrow">{{ __('SEBELUM MEMBERI') }}</p><h2>{{ __('Hal kecil yang') }} <em>{{ __('perlu kamu tahu.') }}</em></h2></div><span></span>
        </div>
        <div class="faq reveal-stagger">
            <details class="rv" open><summary>{{ __('Apa bedanya siap pakai dan custom?') }}<x-icon n="chev"/></summary><p>{{ __('Siap pakai memiliki isi, kemasan, dan harga tetap. Custom dipersonalisasi dan dihargai melalui penawaran admin.') }}</p></details>
            <details class="rv"><summary>{{ __('Bagaimana cara membayar?') }}<x-icon n="chev"/></summary><p>{{ __('Pembayaran penuh 100% melalui transfer bank atau QRIS, lalu unggah bukti untuk diverifikasi manual.') }}</p></details>
            <details class="rv"><summary>{{ __('Kapan pesanan mulai dibuat?') }}<x-icon n="chev"/></summary><p>{{ __('Setelah pembayaran dinyatakan berhasil oleh admin. Lacak proses produksi dan pengiriman di akunmu.') }}</p></details>
        </div>
    </div>
</section>

<section class="section" style="padding-top:clamp(50px,6vw,90px)">
    <div class="container"><div class="cta-band rv rv-z">
        <h2>{{ __('Buat hari seseorang') }}<br><em>{{ __('lebih berarti.') }}</em></h2>
        <a href="{{ route('koleksi.index') }}" class="btn btn-light">{{ __('Temukan hadiah yang tepat') }} <x-icon n="arrow"/></a>
    </div></div>
</section>
@endsection

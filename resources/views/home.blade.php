@extends('layout')
@section('title', 'Kompetisi dimulai di sini')
@section('content')
<section class="home-hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow eyebrow-lime">Ruang tandingmu dimulai di sini</span>
            <h1>PLAY BEYOND<br><span>LIMITS.</span></h1>
            <p>Permainanmu. Momenmu. Kompetisimu. Temukan potensimu dan jadi bagian dari SportFest.</p>
            <div class="hero-actions">
                <a class="button button-lime" href="#competitions">JELAJAHI KOMPETISI <span aria-hidden="true">↗</span></a>
                <a class="button button-quiet" href="{{ auth()->check()?'/dashboard':'/register' }}">{{ auth()->check()?'BUKA DASHBOARD':'GABUNG SPORTFEST' }}</a>
            </div>
            <div class="hero-note"><span class="live-dot"></span> Satu arena. Banyak cara untuk melampaui batas.</div>
        </div>
        <div class="hero-visual">
            <img src="{{ asset('media/arena.svg') }}" alt="Ilustrasi arena kompetisi SportFest">
            <div class="hero-stamp"><span>SPORT</span><strong>01</strong><span>FEST</span></div>
            <div class="hero-caption"><span>01 / SEMANGAT KOMPETISI</span><span>PALEMBANG · INDONESIA</span></div>
        </div>
    </div>
    <div class="hero-marquee" aria-hidden="true"><span>MOVE WITH PURPOSE</span><i>✳</i><span>PLAY WITH HEART</span><i>✳</i><span>MOVE WITH PURPOSE</span></div>
</section>

<section class="section-block container" id="competitions">
    <div class="section-heading">
        <div><span class="eyebrow">Temukan permainanmu</span><h2>Kompetisi pilihan<span>.</span></h2></div>
        <p>Ambil tempatmu di arena. Pilih cabang yang paling membuatmu bersemangat.</p>
    </div>
    <div class="competition-toolbar">
        <label class="search-field"><span aria-hidden="true">⌕</span><input type="search" placeholder="Cari cabang olahraga..." aria-label="Cari kompetisi" data-filter-target="#competition-list"></label>
        <label class="select-field"><span class="visually-hidden">Filter kategori</span><select data-category-filter aria-label="Filter kategori olahraga"><option value="all">Semua kategori</option><option value="field">Olahraga lapangan</option><option value="court">Olahraga indoor</option></select></label>
    </div>
    <div class="competition-grid" id="competition-list" data-pagination-list>
        @forelse($sports as $sport)
            @php
                $sportName = strtolower($sport->name);
                $category = str_contains($sportName, 'futsal') || str_contains($sportName, 'sepak') || str_contains($sportName, 'lari') ? 'field' : 'court';
                $photo = str_contains($sportName, 'basket') ? 'photo-1546519638-68e109498ffc' : (str_contains($sportName, 'badminton') || str_contains($sportName, 'bulu tangkis') ? 'photo-1626224583764-f87db24ac4ea' : 'photo-1574629810360-7efbbe195018');
            @endphp
            <article class="competition-tile" data-page-item data-filter-item data-category="{{ $category }}">
                <div class="competition-image">
                    <img src="https://images.unsplash.com/{{ $photo }}?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Suasana olahraga {{ $sport->name }}" loading="lazy">
                    <span class="image-index">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <span class="image-category">{{ $category === 'field' ? 'LAPANGAN' : 'INDOOR' }}</span>
                </div>
                <div class="competition-info">
                    <div class="competition-meta"><span>{{ $sport->event_date->format('d M Y') }}</span><span>·</span><span>Rp {{ number_format($sport->fee,0,',','.') }}</span></div>
                    <h3>{{ $sport->name }}</h3>
                    <p>{{ $sport->description }}</p>
                    <div class="competition-bottom">
                        <span class="availability"><i></i> Cek kuota di dashboard</span>
                        <a href="{{ auth()->check()?'/dashboard#sports':'/register' }}" aria-label="Pilih kompetisi {{ $sport->name }}">PILIH KOMPETISI <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state"><span class="eyebrow">Belum tersedia</span><h3>Kompetisi segera hadir.</h3><p>Pantau kembali halaman ini untuk informasi cabang olahraga berikutnya.</p></div>
        @endforelse
    </div>
    <p class="filter-empty" hidden data-filter-empty>Kompetisi tidak ditemukan. Coba kata kunci atau kategori lain.</p>
</section>

<section class="about-band" id="about">
    <div class="container about-grid">
        <div><span class="eyebrow eyebrow-lime">Lebih dari sekadar skor</span><h2>Datang untuk bertanding.<br><em>Pulang dengan cerita.</em></h2></div>
        <div class="about-copy"><p>SportFest menyatukan para pemain yang percaya bahwa kompetisi terbaik dimulai dari keberanian untuk ikut serta. Mainkan permainanmu dengan percaya diri, hormati setiap lawan, dan jadikan setiap momen berarti.</p><a href="{{ auth()->check()?'/dashboard':'/register' }}" class="text-link">{{ auth()->check()?'LIHAT DASHBOARD':'JADI BAGIAN DARI KAMI' }} <span aria-hidden="true">↗</span></a></div>
    </div>
</section>

<section class="section-block container updates-section" id="announcements">
    <div class="section-heading">
        <div><span class="eyebrow">Dari meja panitia</span><h2>Info terbaru<span>.</span></h2></div>
        <a class="text-link" href="{{ auth()->check()?'/dashboard#participant-announcements':'/login' }}">SEMUA PENGUMUMAN <span aria-hidden="true">↗</span></a>
    </div>
    <div class="announcement-list" data-pagination-list>
        @forelse($announcements as $announcement)
            @php $poster = $announcement->poster_url ?? null; @endphp
            <article class="announcement-row announcement-editorial" data-page-item>
                <img class="announcement-poster" src="{{ $poster ?: asset('media/arena.svg') }}" alt="Poster {{ $announcement->title }}" loading="lazy">
                <div class="announcement-editorial-copy">
                    <span class="announcement-date">{{ $announcement->created_at?->format('d M Y') ?? 'SPORTFEST' }}</span>
                    <h3>{{ $announcement->title }}</h3>
                    <p>{{ $announcement->body }}</p>
                    <button class="text-link announcement-read-more" type="button" data-announcement-open data-title="{{ $announcement->title }}" data-date="{{ $announcement->created_at?->format('d M Y') ?? 'SPORTFEST' }}" data-body="{{ $announcement->body }}" data-poster="{{ $poster ?? '' }}">BACA SELENGKAPNYA <span aria-hidden="true">↗</span></button>
                </div>
            </article>
        @empty
            <div class="empty-state empty-inline"><h3>Belum ada pengumuman.</h3><p>Informasi terbaru akan ditampilkan di sini.</p></div>
        @endforelse
    </div>
</section>

<section class="register-cta">
    <div class="container register-cta-inner">
        <div><span class="eyebrow">Giliranmu sekarang</span><h2>Siap masuk arena?</h2></div>
        <a class="button button-dark" href="{{ auth()->check()?'/dashboard':'/register' }}">{{ auth()->check()?'LANJUTKAN KE DASHBOARD':'BUAT AKUN PESERTA' }} <span aria-hidden="true">↗</span></a>
    </div>
</section>
@endsection

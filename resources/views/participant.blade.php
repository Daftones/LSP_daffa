@extends('layout')
@section('title', 'Dashboard peserta')
@section('content')
@php
    $pendingRegistrations = $registrations->where('status', 'pending')->count();
    $pendingPayments = $registrations->filter(fn ($registration) => $registration->payment?->status === 'pending')->count();
@endphp
<div class="dashboard-wrap container">
    <aside class="dashboard-sidebar" aria-label="Navigasi dashboard peserta">
        <div class="sidebar-heading"><span class="eyebrow">Area peserta</span><strong>SPORTFEST<span>.</span></strong></div>
        <nav class="sidebar-nav">
            <a class="active" href="#overview"><span>01</span> Ringkasan</a>
            <a href="#sports"><span>02</span> Cari kompetisi</a>
            <a href="#registrations"><span>03</span> Kompetisiku</a>
            <a href="#payments"><span>04</span> Konfirmasi pembayaran</a>
            <a href="#participant-announcements"><span>05</span> Pengumuman</a>
            <a href="#profile"><span>06</span> Profil</a>
        </nav>
        <form action="/logout" method="post" class="sidebar-logout">@csrf<button type="submit"><span aria-hidden="true">↗</span> Keluar</button></form>
    </aside>

    <div class="dashboard-content">
        <section id="overview" class="dashboard-welcome">
            <div>
                <span class="eyebrow">Ringkasan peserta</span>
                <h1>Halo, {{ auth()->user()->name }}<span>.</span></h1>
                <p>Semua progres kompetisimu ada di satu tempat. Tetap fokus dan nikmati prosesnya.</p>
            </div>
            <div class="account-chip"><span class="live-dot"></span> Akun terverifikasi</div>
        </section>

        <div class="stat-grid">
            <article class="stat-card stat-card-dark"><span>Total kompetisi</span><strong>{{ $registrations->count() }}</strong><small>Yang kamu ikuti</small></article>
            <article class="stat-card"><span>Menunggu keputusan</span><strong>{{ $pendingRegistrations }}</strong><small>Status pendaftaran</small></article>
            <article class="stat-card"><span>Pembayaran diproses</span><strong>{{ $pendingPayments }}</strong><small>Menunggu verifikasi</small></article>
        </div>

        <section class="dashboard-section" id="sports">
            <div class="dashboard-section-heading">
                <div><span class="eyebrow">Pilih tantanganmu</span><h2>Kompetisi tersedia<span>.</span></h2></div>
                <p>Daftar untuk mengambil bagian dalam kompetisi pilihanmu.</p>
            </div>
            <div class="competition-toolbar dashboard-toolbar">
                <label class="search-field"><span aria-hidden="true">⌕</span><input type="search" placeholder="Cari cabang olahraga..." aria-label="Cari kompetisi" data-filter-target="#dashboard-sports"></label>
                <label class="select-field"><span class="visually-hidden">Filter kategori</span><select data-category-filter aria-label="Filter kategori olahraga"><option value="all">Semua kategori</option><option value="field">Olahraga lapangan</option><option value="court">Olahraga indoor</option></select></label>
            </div>
            <div class="dashboard-sport-list" id="dashboard-sports" data-pagination-list>
                @forelse($sports as $sport)
                    @php
                        $sportName = strtolower($sport->name);
                        $category = str_contains($sportName, 'futsal') || str_contains($sportName, 'sepak') || str_contains($sportName, 'lari') ? 'field' : 'court';
                        $photo = str_contains($sportName, 'basket') ? 'photo-1546519638-68e109498ffc' : (str_contains($sportName, 'badminton') || str_contains($sportName, 'bulu tangkis') ? 'photo-1626224583764-f87db24ac4ea' : 'photo-1574629810360-7efbbe195018');
                        $alreadyRegistered = $registrations->contains('sport_id', $sport->id);
                        $isPast = $sport->event_date->lt(today());
                    @endphp
                    <article class="dashboard-sport-row" data-page-item data-filter-item data-category="{{ $category }}">
                        <div class="sport-thumb"><img src="https://images.unsplash.com/{{ $photo }}?auto=format&amp;fit=crop&amp;w=500&amp;q=80" alt="" loading="lazy"></div>
                        <div class="sport-row-copy"><span class="eyebrow">{{ $sport->event_date->format('d M Y') }} · {{ $category==='field'?'LAPANGAN':'INDOOR' }}</span><h3>{{ $sport->name }}</h3><p>{{ $sport->description }}</p></div>
                        <div class="sport-row-fee"><strong>Rp {{ number_format($sport->fee,0,',','.') }}</strong><span>Biaya pendaftaran</span></div>
                        <form method="post" action="/sports/{{ $sport->id }}/register">@csrf
                            <button class="button {{ $alreadyRegistered || $isPast?'button-muted':'button-dark' }}" type="submit" @disabled($alreadyRegistered || $isPast)>{{ $alreadyRegistered?'TERDAFTAR':($isPast?'SELESAI':'DAFTAR') }} <span aria-hidden="true">↗</span></button>
                        </form>
                    </article>
                @empty
                    <div class="empty-state"><h3>Belum ada kompetisi.</h3><p>Cabang olahraga akan muncul di sini saat tersedia.</p></div>
                @endforelse
            </div>
            <p class="filter-empty" hidden data-filter-empty>Kompetisi tidak ditemukan. Coba kata kunci atau kategori lain.</p>
        </section>

        <section class="dashboard-section" id="registrations">
            <div class="dashboard-section-heading">
                <div><span class="eyebrow">Perjalananmu</span><h2>Kompetisiku<span>.</span></h2></div>
                <span class="section-count">{{ $registrations->count() }} PENDAFTARAN</span>
            </div>
            <div class="registration-list" data-pagination-list>
                @forelse($registrations as $registration)
                    <article class="registration-row" data-page-item>
                        <div class="registration-number">{{ sprintf('%02d', $loop->iteration) }}</div>
                        <div class="registration-copy"><h3>{{ $registration->sport->name }}</h3><span>Terdaftar {{ $registration->created_at?->format('d M Y') ?? '—' }} · Rp {{ number_format($registration->fee,0,',','.') }}</span></div>
                        <div class="registration-status"><span class="status-caption">Pendaftaran</span>@include('status-badge',['status'=>$registration->status])</div>
                        <div class="registration-status"><span class="status-caption">Pembayaran</span>@if($registration->payment) @include('status-badge',['status'=>$registration->payment->status]) @else <span class="status-text">Belum dikirim</span> @endif</div>
                    </article>
                @empty
                    <div class="empty-state"><h3>Belum ada pendaftaran.</h3><p>Pilih kompetisi yang kamu minati untuk memulai.</p><a class="text-link" href="#sports">CARI KOMPETISI <span aria-hidden="true">↗</span></a></div>
                @endforelse
            </div>
        </section>

        <section class="dashboard-section" id="payments">
            <div class="dashboard-section-heading">
                <div><span class="eyebrow">Langkah berikutnya</span><h2>Konfirmasi pembayaran<span>.</span></h2></div>
                <p>Unggah bukti setelah pendaftaranmu diterima panitia.</p>
            </div>
            <div class="payment-list" data-pagination-list>
                @php $payableRegistrations = $registrations->filter(fn ($registration) => $registration->status === 'accepted' && (!$registration->payment || $registration->payment->status === 'rejected')); @endphp
                @forelse($payableRegistrations as $registration)
                    <article class="payment-panel" data-page-item>
                        <div class="payment-panel-heading"><div><span class="eyebrow">{{ $registration->sport->name }}</span><h3>Unggah bukti pembayaran</h3></div><strong>Rp {{ number_format($registration->fee,0,',','.') }}</strong></div>
                        <p>Pastikan jumlah transfer sesuai biaya pendaftaran. File JPG, PNG, atau PDF, maksimum 2 MB.</p>
                        <form method="post" action="/registrations/{{ $registration->id }}/pay" enctype="multipart/form-data" class="payment-form">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $registration->fee }}">
                            <label class="upload-control" for="proof-{{ $registration->id }}"><span aria-hidden="true">↑</span><span id="proof-label-{{ $registration->id }}">Pilih bukti pembayaran</span></label>
                            <input class="visually-hidden" id="proof-{{ $registration->id }}" name="proof" type="file" accept=".jpg,.jpeg,.png,.pdf" required data-file-input="proof-label-{{ $registration->id }}">
                            <button class="button button-lime" type="submit">KIRIM UNTUK VERIFIKASI <span aria-hidden="true">↗</span></button>
                        </form>
                    </article>
                @empty
                    <div class="payment-empty"><span class="payment-empty-icon">✓</span><div><h3>Tidak ada pembayaran yang perlu dikirim.</h3><p>Jika pendaftaranmu diterima, konfirmasi pembayaran akan tersedia di sini.</p></div></div>
                @endforelse
            </div>
        </section>

        <section class="dashboard-section" id="participant-announcements">
            <div class="dashboard-section-heading"><div><span class="eyebrow">Dari panitia</span><h2>Pengumuman<span>.</span></h2></div></div>
            <div class="announcement-list announcement-list-dashboard" data-pagination-list>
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
                    <div class="empty-state"><h3>Belum ada pengumuman.</h3><p>Informasi dari panitia akan muncul di sini.</p></div>
                @endforelse
            </div>
        </section>

        <section class="dashboard-section profile-section" id="profile">
            <div class="dashboard-section-heading"><div><span class="eyebrow">Informasi akun</span><h2>Profil peserta<span>.</span></h2></div></div>
            <div class="profile-summary"><div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div><span class="eyebrow">Nama peserta</span><h3>{{ auth()->user()->name }}</h3><p>{{ auth()->user()->email }}</p></div><div class="profile-verification"><span class="live-dot"></span> Terverifikasi</div></div>
        </section>
    </div>
</div>
@endsection

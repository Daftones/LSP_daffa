
@extends('layout')
@section('title', 'Dashboard panitia')
@section('content')
<div class="dashboard-wrap admin-dashboard container">
    <aside class="dashboard-sidebar" aria-label="Navigasi dashboard panitia">
        <div class="sidebar-heading"><span class="eyebrow">Area panitia</span><strong>SPORTFEST<span>.</span></strong></div>
        <nav class="sidebar-nav">
            <a class="active" href="#admin-overview"><span>01</span> Ringkasan</a>
            <a href="#account-verification"><span>02</span> Verifikasi akun</a>
            <a href="#competition-verification"><span>03</span> Pendaftaran lomba</a>
            <a href="#payment-verification"><span>04</span> Pembayaran</a>
            <a href="#announcement-management"><span>05</span> Pengumuman</a>
        </nav>
        <form action="/logout" method="post" class="sidebar-logout">@csrf<button type="submit"><span aria-hidden="true">↗</span> Keluar</button></form>
    </aside>

    <div class="dashboard-content">
        <section class="dashboard-welcome admin-welcome" id="admin-overview">
            <div><span class="eyebrow">Pusat kendali</span><h1>Selamat bertugas<span>.</span></h1><p>Pantau pendaftaran, verifikasi, dan kabar SportFest dari sini.</p></div>
            <div class="admin-status"><span class="live-dot"></span><span id="health-info" aria-live="polite">Memeriksa resource sistem...</span></div>
        </section>
        <div id="health-alert" role="alert" class="notice notice-error health-alert" hidden>Aplikasi bermasalah. Periksa database, penyimpanan atau koneksi.</div>
        <div class="stat-grid admin-stat-grid">
            <article class="stat-card"><span>Total peserta</span><strong>{{ $users->count() }}</strong><small>Seluruh akun peserta</small></article>
            <article class="stat-card"><span>Akun menunggu</span><strong>{{ $users->where('status','pending')->count() }}</strong><small>Perlu verifikasi</small></article>
            <article class="stat-card stat-card-dark"><span>Pendaftaran lomba</span><strong>{{ $registrations->count() }}</strong><small>{{ $registrations->where('status','pending')->count() }} menunggu keputusan</small></article>
            <article class="stat-card"><span>Pembayaran menunggu</span><strong>{{ $payments->where('status','pending')->count() }}</strong><small>Perlu pemeriksaan panitia</small></article>
        </div>

        <section class="dashboard-section" id="account-verification">
            <div class="dashboard-section-heading"><div><span class="eyebrow">Peserta baru</span><h2>Verifikasi akun<span>.</span></h2></div><span class="section-count">{{ $users->where('status','pending')->count() }} MENUNGGU</span></div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Peserta</th><th>Email</th><th>Tanggal daftar</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr><td class="table-person">{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->created_at?->format('d M Y') ?? '—' }}</td><td>@include('status-badge',['status'=>$user->status])</td><td>@if($user->status==='pending') @include('verify',['url'=>'/admin/users/'.$user->id]) @else <span class="table-complete">Selesai</span> @endif</td></tr>
                    @empty<tr><td colspan="5" class="table-empty">Belum ada akun peserta.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-section" id="competition-verification">
            <div class="dashboard-section-heading"><div><span class="eyebrow">Permintaan masuk</span><h2>Verifikasi lomba<span>.</span></h2></div><span class="section-count">{{ $registrations->where('status','pending')->count() }} MENUNGGU</span></div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Peserta</th><th>Kompetisi</th><th>Tanggal daftar</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($registrations as $registration)
                        <tr><td class="table-person">{{ $registration->user->name }}</td><td>{{ $registration->sport->name }}</td><td>{{ $registration->created_at?->format('d M Y') ?? '—' }}</td><td>@include('status-badge',['status'=>$registration->status])</td><td>@if($registration->status==='pending') @include('verify',['url'=>'/admin/registrations/'.$registration->id]) @else <span class="table-complete">Selesai</span> @endif</td></tr>
                    @empty<tr><td colspan="5" class="table-empty">Belum ada pendaftaran kompetisi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-section" id="payment-verification">
            <div class="dashboard-section-heading"><div><span class="eyebrow">Konfirmasi transfer</span><h2>Verifikasi pembayaran<span>.</span></h2></div><span class="section-count">{{ $payments->where('status','pending')->count() }} MENUNGGU</span></div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Peserta / kompetisi</th><th>ID bayar</th><th>Nominal</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td><span class="table-person">{{ $payment->registration->user->name }}</span><small class="table-subline">{{ $payment->registration->sport->name }}</small></td>
                            <td class="table-muted">#{{ $payment->id }}</td>
                            <td>Rp {{ number_format($payment->amount,0,',','.') }}</td>
                            <td><a class="table-link" href="/admin/payments/{{ $payment->id }}/proof">LIHAT BUKTI ↗</a></td>
                            <td>@include('status-badge',['status'=>$payment->status])</td>
                            <td>@if($payment->status==='pending') @include('verify',['url'=>'/admin/payments/'.$payment->id]) @else <span class="table-complete">Selesai</span> @endif</td>
                        </tr>
                    @empty<tr><td colspan="6" class="table-empty">Belum ada konfirmasi pembayaran.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-section" id="announcement-management">
            <div class="dashboard-section-heading"><div><span class="eyebrow">Informasi peserta</span><h2>Kelola pengumuman<span>.</span></h2></div><span class="section-count">{{ $announcements->count() }} PENGUMUMAN</span></div>
            <div class="announcement-editor">
                <div class="editor-heading"><span class="editor-plus">+</span><div><h3>Terbitkan informasi baru</h3><p>Pengumuman akan terlihat oleh semua peserta.</p></div></div>
                <form method="post" action="/admin/announcements" class="editor-form">
                    @csrf
                    <div class="form-field"><label for="new-title">Judul pengumuman</label><input id="new-title" class="form-control" name="title" required maxlength="190" value="{{ old('title') }}" placeholder="Contoh: Jadwal technical meeting"></div>
                    <div class="form-field"><label for="new-body">Isi pengumuman</label><textarea id="new-body" class="form-control" name="body" rows="4" required placeholder="Tuliskan informasi yang perlu diketahui peserta...">{{ old('body') }}</textarea></div>
                    <button class="button button-dark" type="submit">TERBITKAN PENGUMUMAN <span aria-hidden="true">↗</span></button>
                </form>
            </div>
            <div class="managed-announcements">
                @forelse($announcements as $announcement)
                    <article class="managed-announcement">
                        <div class="managed-announcement-top"><span class="announcement-date">{{ $announcement->created_at?->format('d M Y') ?? 'SPORTFEST' }}</span><form method="post" action="/admin/announcements/{{ $announcement->id }}" onsubmit="return confirm('Hapus pengumuman ini?')">@csrf @method('DELETE')<button class="delete-link" type="submit">HAPUS</button></form></div>
                        <form method="post" action="/admin/announcements/{{ $announcement->id }}" class="editor-form">
                            @csrf @method('PUT')
                            <div class="form-field"><label for="title-{{ $announcement->id }}">Judul</label><input id="title-{{ $announcement->id }}" name="title" class="form-control" value="{{ $announcement->title }}" required maxlength="190"></div>
                            <div class="form-field"><label for="body-{{ $announcement->id }}">Isi</label><textarea id="body-{{ $announcement->id }}" name="body" class="form-control" rows="3" required>{{ $announcement->body }}</textarea></div>
                            <button class="button button-outline-dark button-small" type="submit">SIMPAN PERUBAHAN</button>
                        </form>
                    </article>
                @empty
                    <div class="empty-state"><h3>Belum ada pengumuman.</h3><p>Informasi yang diterbitkan akan muncul di daftar ini.</p></div>
                @endforelse
            </div>
        </section>
    </div>
</div>
<script>
async function checkHealth() {
    const alert = document.getElementById('health-alert');
    const info = document.getElementById('health-info');
    try {
        const response = await fetch('/admin/health', {headers: {Accept: 'application/json'}, cache: 'no-store'});
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error('Health check failed');
        alert.hidden = true;
        info.textContent = `Sistem normal · Disk bebas ${data.free_mb} MB · Memori ${data.memory_mb} MB`;
    } catch (error) {
        alert.hidden = false;
        info.textContent = 'Pemeriksaan resource gagal.';
    }
}
checkHealth();
setInterval(checkHealth, 15000);
</script>
@endsection

@extends('layout')
@section('title', ['register'=>'Daftar peserta','status'=>'Cek status akun','login'=>'Masuk peserta'][$mode])
@section('content')
<section class="auth-page">
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Atlet berlari menuju garis finis" fetchpriority="high">
        <div class="auth-visual-shade"></div>
        <a class="brand auth-brand" href="/">SPORT<span>FEST</span><i>.</i></a>
        <div class="auth-visual-copy">
            <span class="eyebrow eyebrow-lime">Semua berawal dari satu langkah</span>
            <h2>Temui dirimu<br>di garis mulai.</h2>
            <p>Setiap kompetisi adalah kesempatan untuk melampaui batasmu sendiri.</p>
        </div>
        <span class="auth-photo-credit">SPORTFEST / COMPETITION SERIES</span>
    </div>
    <div class="auth-panel">
        <div class="auth-form-wrap">
            <a class="back-link" href="/"><span aria-hidden="true">←</span> KEMBALI KE BERANDA</a>
            <span class="eyebrow">{{ $mode==='register'?'Pendaftaran peserta':'Area peserta' }}</span>
            <h1>{{ ['register'=>'Buat akunmu.','status'=>'Lacak statusmu.','login'=>'Selamat datang kembali.'][$mode] }}</h1>
            <p class="auth-intro">
                @if($mode==='register')Lengkapi data untuk memulai perjalanan kompetisimu.
                @elseif($mode==='status')Masukkan email dan kata sandi yang kamu gunakan saat mendaftar.
                @else Masuk untuk melihat kompetisi dan perkembangan pendaftaranmu.
                @endif
            </p>

            @if($mode==='status' && session('account_status'))
                <div class="account-result">
                    <span>Status akun</span>
                    @include('status-badge',['status'=>session('account_status')])
                    <p>{{ session('account_status')==='accepted'?'Akunmu sudah aktif. Silakan masuk untuk melanjutkan.':'Akunmu sedang menunggu pemeriksaan panitia.' }}</p>
                    @if(session('account_status')==='accepted')<a class="text-link" href="/login">MASUK KE AKUN <span aria-hidden="true">↗</span></a>@endif
                </div>
            @endif

            <form method="post" action="/{{ $mode }}" class="auth-form">
                @csrf
                @if($mode==='register')
                    <div class="form-field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" class="form-control" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120" placeholder="Nama sesuai identitas">
                    </div>
                @endif
                <div class="form-field">
                    <label for="email">Alamat email</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required placeholder="nama@email.com">
                </div>
                <div class="form-field">
                    <label for="password">Kata sandi</label>
                    <div class="password-control">
                        <input class="form-control" id="password" name="password" type="password" autocomplete="{{ $mode==='register'?'new-password':'current-password' }}" required @if($mode==='register') minlength="8" @endif placeholder="Masukkan kata sandi">
                        <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi">TAMPILKAN</button>
                    </div>
                    @if($mode==='register')<span class="field-help">Gunakan minimal 8 karakter.</span>@endif
                </div>
                @if($mode==='register')
                    <div class="form-field">
                        <label for="confirmation">Ulangi kata sandi</label>
                        <div class="password-control">
                            <input id="confirmation" class="form-control" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" placeholder="Ketik ulang kata sandi">
                            <button class="password-toggle" type="button" data-password-toggle="confirmation" aria-label="Tampilkan kata sandi">TAMPILKAN</button>
                        </div>
                    </div>
                @endif
                <button class="button button-lime button-submit" type="submit">{{ ['register'=>'BUAT AKUN PESERTA','status'=>'PERIKSA STATUS','login'=>'MASUK KE SPORTFEST'][$mode] }} <span aria-hidden="true">↗</span></button>
            </form>

            <div class="auth-switch">
                @if($mode==='register')Sudah punya akun? <a href="/login">Masuk di sini</a>
                @elseif($mode==='login')Belum punya akun? <a href="/register">Daftar sekarang</a>
                @else Baru mendaftar? <a href="/register">Buat akun peserta</a>
                @endif
            </div>
            @if($mode!=='status')<a class="auth-status-link" href="/status">Sudah mendaftar? Cek status akun <span aria-hidden="true">↗</span></a>@endif
        </div>
    </div>
</section>
@if($mode==='login' && session('login_modal_message'))
    <div class="login-modal-backdrop" data-login-modal>
        <section class="login-modal" role="alertdialog" aria-modal="true" aria-labelledby="login-modal-title" aria-describedby="login-modal-message">
            <div class="login-modal-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 8v5m0 3h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 id="login-modal-title">Tidak dapat masuk</h2>
            <p id="login-modal-message">{{ session('login_modal_message') }}</p>
            <button class="button button-lime login-modal-confirm" type="button" data-login-modal-dismiss>Coba Lagi</button>
        </section>
    </div>
@endif
@endsection

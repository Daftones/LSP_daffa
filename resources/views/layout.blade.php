<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#151719">
    <title>SportFest | @yield('title', 'Kompetisi dimulai di sini')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('style.css') }}" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="site-nav container" aria-label="Navigasi utama">
        <a class="brand" href="/" aria-label="SportFest, beranda">SPORT<span>FEST</span><i>.</i></a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Buka navigasi">
            <span></span><span></span>
        </button>
        <div class="nav-links" id="primary-navigation">
            <a href="/#top">Beranda</a>
            <a href="/#competitions">Kompetisi</a>
            <a href="/#announcements">Pengumuman</a>
            <a href="/#about">Tentang</a>
            <div class="nav-actions">
                @auth
                    <a class="button button-outline button-small" href="/dashboard">Dashboard</a>
                    <form action="/logout" method="post">@csrf<button class="button button-light button-small" type="submit">Keluar</button></form>
                @else
                    <a class="button button-outline button-small" href="/status">Cek status</a>
                    <a class="button button-outline button-small" href="/login">Masuk</a>
                    <a class="button button-lime button-small" href="/register">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
</header>

@if(session('success') || ($errors->any() && !request()->routeIs('login')))
    <div class="container feedback-wrap" aria-live="polite">
        @if(session('success'))<div class="notice notice-success" role="status">{{ session('success') }}</div>@endif
        @if($errors->any() && !request()->routeIs('login'))
            <div class="notice notice-error" role="alert">
                <strong>Periksa kembali informasi berikut:</strong>
                <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    </div>
@endif

<main id="top">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-main">
        <div>
            <a class="brand brand-footer" href="/">SPORT<span>FEST</span><i>.</i></a>
            <p>Ruang untuk bergerak, bertanding, dan tumbuh bersama.</p>
        </div>
        <div class="footer-links">
            <a href="/#competitions">Kompetisi</a>
            <a href="/#announcements">Pengumuman</a>
            <a href="/#about">Tentang SportFest</a>
            <a href="/status">Cek status akun</a>
        </div>
        <div class="footer-contact">
            <span class="eyebrow">Tetap terhubung</span>
            <a href="/#announcements">Informasi dari panitia ↗</a>
            <span>Pantau pengumuman resmi untuk kabar terbaru.</span>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; {{ date('Y') }} SportFest. Bermain dengan semangat.</span>
        <span>Sportivitas dimulai dari kita.</span>
    </div>
</footer>

<script>
(() => {
    const toggle = document.querySelector('.nav-toggle');
    const navigation = document.getElementById('primary-navigation');
    if (toggle && navigation) {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            toggle.setAttribute('aria-label', expanded ? 'Buka navigasi' : 'Tutup navigasi');
            navigation.classList.toggle('is-open', !expanded);
        });
        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Buka navigasi');
                navigation.classList.remove('is-open');
            });
        });
    }

    document.querySelectorAll('[data-filter-target]').forEach((input) => {
        const target = document.querySelector(input.dataset.filterTarget);
        if (!target) return;
        const scope = target.closest('.section-block, .dashboard-section') || target.parentElement;
        const category = scope.querySelector('[data-category-filter]');
        const empty = scope.querySelector('[data-filter-empty]');
        const items = Array.from(target.querySelectorAll('[data-filter-item]'));
        const filterItems = () => {
            const term = (input.value || '').trim().toLowerCase();
            let visible = 0;
            items.forEach((item) => {
                const textMatches = !term || item.textContent.toLowerCase().includes(term);
                const categoryMatches = !category || category.value === 'all' || item.dataset.category === category.value;
                item.hidden = !(textMatches && categoryMatches);
                if (!item.hidden) visible += 1;
            });
            if (empty) empty.hidden = visible > 0;
        };
        input.addEventListener('input', filterItems);
        if (category) category.addEventListener('change', filterItems);
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const field = document.getElementById(button.dataset.passwordToggle);
            if (!field) return;
            const reveal = field.type === 'password';
            field.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-label', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            button.textContent = reveal ? 'SEMBUNYIKAN' : 'TAMPILKAN';
        });
    });

    document.querySelectorAll('[data-file-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const label = document.getElementById(input.dataset.fileInput);
            if (label) label.textContent = input.files.length ? input.files[0].name : 'Pilih bukti pembayaran';
        });
    });

    const loginModal = document.querySelector('[data-login-modal]');
    if (loginModal) {
        const confirmButton = loginModal.querySelector('[data-login-modal-dismiss]');
        if (confirmButton) {
            confirmButton.focus();
            confirmButton.addEventListener('click', () => {
                loginModal.hidden = true;
            });
        }
    }
})();
</script>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#151719">
    <title>SportFest | @yield('title', 'Kompetisi dimulai di sini')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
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

<dialog class="announcement-detail-modal" data-announcement-detail aria-labelledby="announcement-detail-title">
    <div class="announcement-detail-panel">
        <button type="button" class="modal-close announcement-detail-close" aria-label="Tutup pengumuman" data-announcement-detail-close>&times;</button>
        <img class="announcement-detail-poster" src="{{ asset('media/arena.svg') }}" alt="" data-announcement-detail-poster>
        <div class="announcement-detail-copy">
            <span class="announcement-date" data-announcement-detail-date></span>
            <h2 id="announcement-detail-title" data-announcement-detail-title></h2>
            <p data-announcement-detail-body></p>
        </div>
    </div>
</dialog>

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

    const paginations = new Map();
    document.querySelectorAll('[data-pagination-list]').forEach((list) => {
        let items = [];
        const controls = document.createElement('nav');
        controls.className = 'pagination-controls';
        controls.setAttribute('aria-label', 'Navigasi halaman');
        if (list.tagName === 'TBODY') {
            const tableWrap = list.closest('.admin-table-wrap');
            if (tableWrap) tableWrap.after(controls);
        } else {
            list.after(controls);
        }

        const pagination = {items, page: 1, render: null};
        pagination.render = () => {
            items = Array.from(list.children).filter((item) => item.hasAttribute('data-page-item'));
            pagination.items = items;
            const matching = items.filter((item) => item.dataset.filterMatch !== 'false');
            const pages = Math.ceil(matching.length / 5);
            pagination.page = Math.min(Math.max(pagination.page, 1), Math.max(pages, 1));
            const start = (pagination.page - 1) * 5;
            items.forEach((item) => { item.hidden = true; });
            matching.slice(start, start + 5).forEach((item) => { item.hidden = false; });

            controls.replaceChildren();
            controls.hidden = matching.length <= 5;
            if (controls.hidden) return;

            const range = document.createElement('span');
            range.className = 'pagination-range';
            range.textContent = `Menampilkan ${start + 1}–${Math.min(start + 5, matching.length)} dari ${matching.length} data`;
            controls.append(range);

            const buttons = document.createElement('div');
            buttons.className = 'pagination-buttons';
            const addButton = (label, page, disabled, current) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = `pagination-button${current ? ' is-active' : ''}`;
                button.textContent = label;
                button.disabled = disabled;
                if (current) button.setAttribute('aria-current', 'page');
                button.addEventListener('click', () => {
                    pagination.page = page;
                    pagination.render();
                });
                buttons.append(button);
            };
            addButton('Sebelumnya', pagination.page - 1, pagination.page === 1, false);
            for (let page = 1; page <= pages; page += 1) {
                addButton(String(page), page, false, page === pagination.page);
            }
            addButton('Berikutnya', pagination.page + 1, pagination.page === pages, false);
            controls.append(buttons);
        };
        paginations.set(list, pagination);
        list.addEventListener('pagination:refresh', () => pagination.render());
        pagination.render();
    });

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
                item.dataset.filterMatch = String(textMatches && categoryMatches);
                if (textMatches && categoryMatches) visible += 1;
            });
            if (empty) empty.hidden = visible > 0;
            const pagination = paginations.get(target);
            if (pagination) {
                pagination.page = 1;
                pagination.render();
            }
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

    const detailModal = document.querySelector('[data-announcement-detail]');
    if (detailModal) {
        const detailTitle = detailModal.querySelector('[data-announcement-detail-title]');
        const detailDate = detailModal.querySelector('[data-announcement-detail-date]');
        const detailBody = detailModal.querySelector('[data-announcement-detail-body]');
        const detailPoster = detailModal.querySelector('[data-announcement-detail-poster]');
        const fallbackPoster = @json(asset('media/arena.svg'));
        let closeTimer;
        const closeDetail = () => {
            detailModal.classList.add('is-closing');
            window.clearTimeout(closeTimer);
            closeTimer = window.setTimeout(() => {
                if (detailModal.open) detailModal.close();
                detailModal.classList.remove('is-closing');
            }, 150);
        };
        document.querySelectorAll('[data-announcement-open]').forEach((button) => {
            button.addEventListener('click', () => {
                window.clearTimeout(closeTimer);
                detailModal.classList.remove('is-closing');
                detailTitle.textContent = button.dataset.title || '';
                detailDate.textContent = button.dataset.date || '';
                detailBody.textContent = button.dataset.body || '';
                detailPoster.src = button.dataset.poster || fallbackPoster;
                detailPoster.alt = `Poster ${button.dataset.title || 'pengumuman'}`;
                detailModal.showModal();
            });
        });
        detailModal.querySelectorAll('[data-announcement-detail-close]').forEach((button) => {
            button.addEventListener('click', closeDetail);
        });
        detailModal.addEventListener('click', (event) => {
            if (event.target === detailModal) closeDetail();
        });
        detailModal.addEventListener('cancel', (event) => { event.preventDefault(); closeDetail(); });
        detailModal.addEventListener('close', () => detailModal.classList.remove('is-closing'));
    }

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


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
                    <tbody data-pagination-list>
                    @forelse($users as $user)
                        <tr data-page-item><td class="table-person">{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->created_at?->format('d M Y') ?? '—' }}</td><td>@include('status-badge',['status'=>$user->status])</td><td>@if($user->status==='pending') @include('verify',['url'=>'/admin/users/'.$user->id]) @else <span class="table-complete">Selesai</span> @endif</td></tr>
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
                    <tbody data-pagination-list>
                    @forelse($registrations as $registration)
                        <tr data-page-item><td class="table-person">{{ $registration->user->name }}</td><td>{{ $registration->sport->name }}</td><td>{{ $registration->created_at?->format('d M Y') ?? '—' }}</td><td>@include('status-badge',['status'=>$registration->status])</td><td>@if($registration->status==='pending') @include('verify',['url'=>'/admin/registrations/'.$registration->id]) @else <span class="table-complete">Selesai</span> @endif</td></tr>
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
                    <tbody data-pagination-list>
                    @forelse($payments as $payment)
                        <tr data-page-item>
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
            <div class="dashboard-section-heading"><div><span class="eyebrow">Informasi peserta</span><h2>Announcement Management<span>.</span></h2><p>Terbitkan kabar resmi dan kelola informasi yang tampil untuk peserta.</p></div><div class="announcement-management-actions"><span class="section-count" data-announcement-count>{{ $announcements->count() }} PENGUMUMAN</span><button class="button button-dark" type="button" data-announcement-create>+ TAMBAH PENGUMUMAN</button></div></div>
            <div class="managed-announcements" id="managed-announcements" data-pagination-list>
                @forelse($announcements as $announcement)
                    @php $poster = $announcement->poster_url ?? null; @endphp
                    <article class="managed-announcement" data-page-item>
                        <img class="managed-announcement-poster" src="{{ $poster ?: asset('media/arena.svg') }}" alt="Poster {{ $announcement->title }}" loading="lazy">
                        <div class="managed-announcement-copy">
                            <span class="announcement-date">{{ $announcement->created_at?->format('d M Y') ?? 'SPORTFEST' }}</span>
                            <h3>{{ $announcement->title }}</h3>
                            <p>{{ $announcement->body }}</p>
                            <div class="managed-announcement-actions">
                                <button class="button button-outline-dark button-small" type="button" data-announcement-edit data-id="{{ $announcement->id }}" data-title="{{ $announcement->title }}" data-body="{{ $announcement->body }}" data-poster="{{ $poster ?? '' }}">EDIT</button>
                                <form method="post" action="/admin/announcements/{{ $announcement->id }}" data-announcement-delete-form>@csrf @method('DELETE')<button class="delete-link" type="button" data-announcement-delete-open data-title="{{ $announcement->title }}">HAPUS</button></form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state"><h3>Belum ada pengumuman.</h3><p>Informasi yang diterbitkan akan muncul di daftar ini.</p></div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@php
    $editingAfterError = $errors->any() && old('announcement_id');
    $errorAnnouncement = $editingAfterError ? $announcements->firstWhere('id', (int) old('announcement_id')) : null;
@endphp
<dialog class="announcement-modal" data-announcement-modal data-initial-poster="{{ $errorAnnouncement?->poster_url ?? '' }}" aria-labelledby="announcement-modal-title">
    <form method="post" action="{{ $editingAfterError ? '/admin/announcements/'.old('announcement_id') : '/admin/announcements' }}" class="announcement-modal-panel editor-form" data-announcement-form enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" value="{{ $editingAfterError ? old('_method', 'PUT') : '' }}" data-announcement-method>
        <input type="hidden" name="announcement_id" value="{{ $editingAfterError ? old('announcement_id') : '' }}" data-announcement-id>
        <div class="announcement-modal-heading">
            <div><span class="eyebrow">Informasi peserta</span><h2 id="announcement-modal-title" data-announcement-modal-title>{{ $editingAfterError ? 'Edit Pengumuman' : 'Buat Pengumuman' }}</h2></div>
            <button type="button" class="modal-close" aria-label="Tutup" data-announcement-close>&times;</button>
        </div>
        <div class="form-field"><label for="announcement-title">Judul pengumuman</label><input id="announcement-title" class="form-control" name="title" required maxlength="190" value="{{ $errors->any() ? old('title') : '' }}" placeholder="Contoh: Jadwal technical meeting"></div>
        <div class="form-field"><label for="announcement-body">Isi pengumuman</label><textarea id="announcement-body" class="form-control" name="body" rows="5" required maxlength="10000" placeholder="Tuliskan informasi yang perlu diketahui peserta...">{{ $errors->any() ? old('body') : '' }}</textarea></div>
        <div class="form-field">
            <label>Poster pengumuman <span class="optional-label">OPSIONAL</span></label>
            <div class="poster-upload" data-poster-drop>
                <img class="poster-preview" src="{{ asset('media/arena.svg') }}" alt="Pratinjau poster" data-poster-preview>
                <div class="poster-upload-copy">
                    <strong data-poster-filename>Tidak ada poster dipilih</strong>
                    <span>JPG, JPEG, PNG, atau WEBP</span>
                    <label class="button button-outline-dark button-small" for="announcement-poster">PILIH GAMBAR</label>
                    <input class="visually-hidden" id="announcement-poster" name="poster" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-poster-input>
                    <button class="poster-remove" type="button" data-poster-remove hidden>HAPUS GAMBAR</button>
                </div>
            </div>
            <p class="poster-upload-message" data-poster-message aria-live="polite">Pilih poster JPG, PNG, atau WEBP. Maksimum 5 MB.</p>
        </div>
        <p class="poster-upload-error" role="alert" data-poster-error hidden></p>
        <div class="announcement-modal-actions">
            <button class="button button-outline-dark" type="button" data-announcement-close>BATAL</button>
            <button class="button button-lime" type="submit" data-announcement-submit>{{ $editingAfterError ? 'SIMPAN PERUBAHAN' : 'TERBITKAN PENGUMUMAN' }} <span aria-hidden="true">↗</span></button>
        </div>
    </form>
</dialog>
<dialog class="announcement-delete-dialog" data-announcement-delete-dialog aria-labelledby="delete-announcement-title" aria-describedby="delete-announcement-description">
    <div class="announcement-delete-panel">
        <div class="announcement-delete-heading">
            <span class="delete-confirmation-icon" aria-hidden="true">!</span>
            <button type="button" class="modal-close" aria-label="Close dialog" data-delete-cancel>&times;</button>
        </div>
        <h2 id="delete-announcement-title">Delete Announcement?</h2>
        <p id="delete-announcement-description">Are you sure you want to delete this announcement? This action cannot be undone.</p>
        <p class="delete-announcement-name" data-delete-announcement-name></p>
        <div class="announcement-delete-actions">
            <button type="button" class="button button-outline-dark" data-delete-cancel>Cancel</button>
            <button type="button" class="button button-danger" data-delete-confirm>
                <span class="delete-spinner" data-delete-spinner hidden aria-hidden="true"></span>
                <span data-delete-label>Delete Announcement</span>
            </button>
        </div>
    </div>
</dialog>
<div class="delete-toast" data-delete-toast role="status" aria-live="polite" aria-atomic="true" hidden>
    <span class="delete-toast-icon" data-delete-toast-icon aria-hidden="true"></span>
    <span data-delete-toast-message></span>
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

(() => {
    const modal = document.querySelector('[data-announcement-modal]');
    const form = document.querySelector('[data-announcement-form]');
    if (!modal || !form) return;
    const title = document.getElementById('announcement-title');
    const body = document.getElementById('announcement-body');
    const heading = modal.querySelector('[data-announcement-modal-title]');
    const method = modal.querySelector('[data-announcement-method]');
    const announcementId = modal.querySelector('[data-announcement-id]');
    const input = modal.querySelector('[data-poster-input]');
    const preview = modal.querySelector('[data-poster-preview]');
    const filename = modal.querySelector('[data-poster-filename]');
    const message = modal.querySelector('[data-poster-message]');
    const remove = modal.querySelector('[data-poster-remove]');
    const error = modal.querySelector('[data-poster-error]');
    const submit = modal.querySelector('[data-announcement-submit]');
    const fallback = @json(asset('media/arena.svg'));
    let currentPoster = modal.dataset.initialPoster || '';
    let previewUrl = '';
    let closeTimer;

    const clearSelection = () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = '';
        input.value = '';
        preview.src = currentPoster || fallback;
        filename.textContent = currentPoster ? 'Poster saat ini' : 'Tidak ada poster dipilih';
        message.textContent = 'Pilih poster JPG, PNG, atau WEBP. Maksimum 5 MB.';
        remove.hidden = true;
        error.hidden = true;
        error.textContent = '';
        submit.disabled = false;
    };
    const closeModal = () => {
        if (!modal.open) return;
        modal.classList.add('is-closing');
        window.clearTimeout(closeTimer);
        closeTimer = window.setTimeout(() => {
            if (modal.open) modal.close();
            modal.classList.remove('is-closing');
        }, 150);
    };
    const openModal = (announcement) => {
        window.clearTimeout(closeTimer);
        modal.classList.remove('is-closing');
        form.reset();
        clearSelection();
        if (announcement) {
            form.action = `/admin/announcements/${announcement.id}`;
            method.value = 'PUT';
            announcementId.value = announcement.id;
            heading.textContent = 'Edit Pengumuman';
            title.value = announcement.title;
            body.value = announcement.body;
            currentPoster = announcement.poster || '';
        } else {
            form.action = '/admin/announcements';
            method.value = '';
            announcementId.value = '';
            heading.textContent = 'Buat Pengumuman';
            currentPoster = '';
            title.value = '';
            body.value = '';
        }
        preview.src = currentPoster || fallback;
        filename.textContent = currentPoster ? 'Poster saat ini' : 'Tidak ada poster dipilih';
        modal.showModal();
        title.focus();
    };
    const selectFile = (file) => {
        if (!file) return;
        const validExtension = /\.(jpe?g|png|webp)$/i.test(file.name);
        const validType = !file.type || ['image/jpeg', 'image/png', 'image/webp'].includes(file.type);
        if (!validType || !validExtension) {
            clearSelection();
            error.textContent = 'Format tidak didukung. Pilih file JPG, JPEG, PNG, atau WEBP.';
            error.hidden = false;
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            clearSelection();
            error.textContent = 'Ukuran poster melebihi batas 5 MB.';
            error.hidden = false;
            return;
        }
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        filename.textContent = file.name;
        remove.hidden = false;
        error.hidden = true;
        message.textContent = `${file.name} siap diunggah bersama pengumuman.`;
    };

    const createButton = document.querySelector('[data-announcement-create]');
    if (createButton) createButton.addEventListener('click', () => openModal());
    document.querySelectorAll('[data-announcement-edit]').forEach((button) => {
        button.addEventListener('click', () => openModal(button.dataset));
    });
    modal.querySelectorAll('[data-announcement-close]').forEach((button) => button.addEventListener('click', closeModal));
    modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
    modal.addEventListener('cancel', (event) => { event.preventDefault(); closeModal(); });
    input.addEventListener('change', () => selectFile(input.files[0]));
    remove.addEventListener('click', clearSelection);
    const dropArea = modal.querySelector('[data-poster-drop]');
    dropArea.addEventListener('dragover', (event) => { event.preventDefault(); dropArea.classList.add('is-dragging'); });
    dropArea.addEventListener('dragleave', () => dropArea.classList.remove('is-dragging'));
    dropArea.addEventListener('drop', (event) => {
        event.preventDefault();
        dropArea.classList.remove('is-dragging');
        const transfer = new DataTransfer();
        if (event.dataTransfer.files[0]) transfer.items.add(event.dataTransfer.files[0]);
        input.files = transfer.files;
        selectFile(event.dataTransfer.files[0]);
    });
    form.addEventListener('submit', (event) => {
        submit.disabled = true;
        submit.textContent = 'MENYIMPAN...';
    });
    modal.addEventListener('close', () => {
        modal.classList.remove('is-closing');
        clearSelection();
    });

    @if($errors->any())
        preview.src = currentPoster || fallback;
        filename.textContent = currentPoster ? 'Poster saat ini' : 'Tidak ada poster dipilih';
        modal.showModal();
    @endif
})();

    (() => {
        const list = document.getElementById('managed-announcements');
        const count = document.querySelector('[data-announcement-count]');
        const dialog = document.querySelector('[data-announcement-delete-dialog]');
        const name = dialog.querySelector('[data-delete-announcement-name]');
        const confirmButton = dialog.querySelector('[data-delete-confirm]');
        const cancelButtons = dialog.querySelectorAll('[data-delete-cancel]');
        const spinner = dialog.querySelector('[data-delete-spinner]');
        const label = dialog.querySelector('[data-delete-label]');
        const toast = document.querySelector('[data-delete-toast]');
        const toastIcon = toast.querySelector('[data-delete-toast-icon]');
        const toastMessage = toast.querySelector('[data-delete-toast-message]');
        let selectedForm = null;
        let isDeleting = false;
        let toastTimer;

        const showToast = (success, message) => {
            window.clearTimeout(toastTimer);
            toast.classList.toggle('is-error', !success);
            toast.setAttribute('role', success ? 'status' : 'alert');
            toastIcon.textContent = success ? '✓' : '×';
            toastMessage.textContent = message;
            toast.hidden = false;
            toastTimer = window.setTimeout(() => { toast.hidden = true; }, 3000);
        };
        const closeDialog = () => {
            if (isDeleting) return;
            if (dialog.open) dialog.close();
            selectedForm = null;
        };

        document.querySelectorAll('[data-announcement-delete-open]').forEach((button) => {
            button.addEventListener('click', () => {
                selectedForm = button.closest('[data-announcement-delete-form]');
                name.textContent = button.dataset.title || '';
                confirmButton.disabled = false;
                dialog.showModal();
            });
        });
        cancelButtons.forEach((button) => button.addEventListener('click', closeDialog));
        dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            closeDialog();
        });
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) closeDialog();
        });
        confirmButton.addEventListener('click', async () => {
            if (!selectedForm || isDeleting) return;
            const row = selectedForm.closest('[data-page-item]');
            isDeleting = true;
            confirmButton.disabled = true;
            cancelButtons.forEach((button) => { button.disabled = true; });
            spinner.hidden = false;
            label.textContent = 'Deleting…';

            try {
                const response = await fetch(selectedForm.action, {
                    method: 'POST',
                    headers: {Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                    body: new FormData(selectedForm),
                });
                const result = await response.json();
                if (!response.ok || result.deleted !== true) throw new Error('Announcement deletion failed');

                if (row) row.remove();
                const remaining = Array.from(list.children).filter((item) => item.hasAttribute('data-page-item')).length;
                count.textContent = `${remaining} PENGUMUMAN`;
                if (remaining === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'empty-state';
                    const heading = document.createElement('h3');
                    heading.textContent = 'Belum ada pengumuman.';
                    const description = document.createElement('p');
                    description.textContent = 'Informasi yang diterbitkan akan muncul di daftar ini.';
                    empty.append(heading, description);
                    list.append(empty);
                }
                list.dispatchEvent(new Event('pagination:refresh'));
                dialog.close();
                selectedForm = null;
                showToast(true, result.message || 'Announcement deleted successfully.');
            } catch (error) {
                showToast(false, 'Failed to delete announcement. Please try again.');
            } finally {
                isDeleting = false;
                confirmButton.disabled = false;
                cancelButtons.forEach((button) => { button.disabled = false; });
                spinner.hidden = true;
                label.textContent = 'Delete Announcement';
            }
        });
    })();
</script>
@endsection

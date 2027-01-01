(function () {
    'use strict';

    const feedbackBanner = document.getElementById('crud-feedback-banner');
    const feedbackText = document.getElementById('crud-feedback-text');
    const feedbackClose = document.getElementById('crud-feedback-close');

    function showFeedback(message, tone) {
        if (!feedbackBanner || !feedbackText) return;
        feedbackText.textContent = message;
        feedbackBanner.className = 'border px-4 py-3 text-xs flex flex-wrap items-center justify-between gap-3 ' +
            (tone === 'danger'
                ? 'bg-red-50 border-red-300 text-[#990000]'
                : 'bg-emerald-50 border-emerald-300 text-emerald-900');
    }

    if (feedbackClose && feedbackBanner) {
        feedbackClose.addEventListener('click', function () {
            feedbackBanner.classList.add('hidden');
        });
    }

    // 1. Halaman Daftar Berita (admin/berita.php)
    const tbody = document.getElementById('admin-berita-tbody');
    if (tbody) {
        const statTotal = document.getElementById('stat-total-berita');
        const statKabarSpesial = document.getElementById('stat-kabar-spesial');
        const searchInput = document.getElementById('admin-search-berita');
        const filterKategori = document.getElementById('admin-filter-kategori');
        const filterPosisi = document.getElementById('admin-filter-posisi');
        const emptyState = document.getElementById('admin-berita-empty');

        const deleteModal = document.getElementById('delete-modal');
        const deleteModalTitle = document.getElementById('delete-modal-title');
        const deleteCancelBtn = document.getElementById('delete-cancel-btn');
        const deleteConfirmBtn = document.getElementById('delete-confirm-btn');
        let pendingDeleteRow = null;

        function refreshStats() {
            const rows = tbody.querySelectorAll('[data-berita-row]');
            let kabarCount = 0;

            rows.forEach(function (row, idx) {
                const noCell = row.querySelector('[data-col-no]');
                if (noCell) noCell.textContent = String(idx + 1);
                if (row.getAttribute('data-posisi') === 'Kabar Spesial') {
                    kabarCount++;
                }
            });

            if (statTotal) statTotal.textContent = String(rows.length);
            if (statKabarSpesial) statKabarSpesial.textContent = String(kabarCount);
        }

        function applyFilters() {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const kat = (filterKategori ? filterKategori.value : '').toLowerCase();
            const pos = (filterPosisi ? filterPosisi.value : '').toLowerCase();
            const rows = tbody.querySelectorAll('[data-berita-row]');
            let visible = 0;

            rows.forEach(function (row) {
                const judul = (row.getAttribute('data-judul') || '').toLowerCase();
                const unit = (row.getAttribute('data-unit') || '').toLowerCase();
                const rKat = (row.getAttribute('data-kategori') || '').toLowerCase();
                const rPos = (row.getAttribute('data-posisi') || '').toLowerCase();

                const match = (!q || judul.includes(q) || unit.includes(q)) &&
                    (!kat || rKat === kat) &&
                    (!pos || rPos === pos);

                row.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
        }

        tbody.addEventListener('click', function (event) {
            const deleteBtn = event.target.closest('[data-btn-delete]');
            if (!deleteBtn || !deleteModal) return;
            const row = deleteBtn.closest('[data-berita-row]');
            if (!row) return;

            pendingDeleteRow = row;
            if (deleteModalTitle) {
                deleteModalTitle.textContent = row.getAttribute('data-judul') || '';
            }
            deleteModal.classList.remove('hidden');
        });

        if (deleteCancelBtn && deleteModal) {
            deleteCancelBtn.addEventListener('click', function () {
                pendingDeleteRow = null;
                deleteModal.classList.add('hidden');
            });
        }

        if (deleteConfirmBtn && deleteModal) {
            deleteConfirmBtn.addEventListener('click', function () {
                if (pendingDeleteRow) {
                    const deletedTitle = pendingDeleteRow.getAttribute('data-judul') || 'Berita';
                    pendingDeleteRow.remove();
                    pendingDeleteRow = null;
                    refreshStats();
                    applyFilters();
                    showFeedback('Simulasi UI Statis: Berita "' + deletedTitle + '" dihapus dari daftar.', 'danger');
                }
                deleteModal.classList.add('hidden');
            });
        }

        if (searchInput) searchInput.addEventListener('input', applyFilters);
        if (filterKategori) filterKategori.addEventListener('change', applyFilters);
        if (filterPosisi) filterPosisi.addEventListener('change', applyFilters);

        refreshStats();
    }

    // 2. Halaman Tambah & Edit Berita (admin/tambah-berita.php & admin/edit-berita.php)
    const form = document.getElementById('berita-crud-form');
    if (form) {
        const inputJudul = document.getElementById('input-judul');
        const inputGambar = document.getElementById('input-gambar');
        const previewGambar = document.getElementById('preview-gambar');
        const previewGambarName = document.getElementById('preview-gambar-name');
        const mode = form.getAttribute('data-form-mode') || 'create';

        if (inputGambar && previewGambar) {
            inputGambar.addEventListener('change', function () {
                const file = inputGambar.files && inputGambar.files[0];
                if (!file) return;
                previewGambar.src = URL.createObjectURL(file);
                if (previewGambarName) previewGambarName.textContent = 'File dipilih: ' + file.name;
            });
        }

        form.addEventListener('reset', function () {
            window.setTimeout(function () {
                if (previewGambar) {
                    previewGambar.src = previewGambar.getAttribute('data-default-src') || '';
                }
                if (previewGambarName) {
                    previewGambarName.textContent = previewGambarName.getAttribute('data-default-label') || '';
                }
            }, 0);
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!form.reportValidity()) return;

            const judul = inputJudul ? inputJudul.value.trim() : 'Berita';
            if (mode === 'edit') {
                showFeedback('Simulasi UI Statis: Perubahan berita "' + judul + '" berhasil disiapkan (belum tersimpan ke database).', 'success');
            } else {
                showFeedback('Simulasi UI Statis: Berita baru "' + judul + '" siap diterbitkan (belum tersimpan ke database).', 'success');
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();

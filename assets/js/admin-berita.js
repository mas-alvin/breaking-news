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

    // 1. Mesin Tabel Daftar + Filter + Pagination + Hapus (Berlaku untuk seluruh halaman daftar admin)
    const tbody = document.getElementById('admin-crud-tbody');
    if (tbody) {
        const statTotal = document.getElementById('stat-total-data');
        const statHighlight = document.getElementById('stat-highlight-data');
        const searchInput = document.getElementById('admin-search-input');
        const filter1 = document.getElementById('admin-filter-1');
        const filter2 = document.getElementById('admin-filter-2');
        const emptyState = document.getElementById('admin-crud-empty');

        const paginationBar = document.getElementById('admin-pagination-bar');
        const paginationInfo = document.getElementById('admin-pagination-info');
        const paginationControls = document.getElementById('admin-pagination-controls');
        const perPageSelect = document.getElementById('admin-per-page');

        const deleteModal = document.getElementById('delete-modal');
        const deleteModalTitle = document.getElementById('delete-modal-title');
        const deleteModalId = document.getElementById('delete-modal-id');
        const deleteCancelBtn = document.getElementById('delete-cancel-btn');
        const deleteConfirmBtn = document.getElementById('delete-confirm-btn');
        const isServerCrud = tbody.hasAttribute('data-server-crud');

        let pendingDeleteRow = null;
        let currentPage = 1;

        function refreshStats() {
            const allRows = tbody.querySelectorAll('[data-crud-row]');
            let highlightCount = 0;

            allRows.forEach(function (row) {
                if (row.getAttribute('data-highlight') === '1') {
                    highlightCount++;
                }
            });

            if (statTotal) statTotal.textContent = String(allRows.length);
            if (statHighlight) statHighlight.textContent = String(highlightCount);
        }

        function createPageButton(label, targetPage, isActive, isDisabled) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = label;
            btn.disabled = Boolean(isDisabled);

            if (isDisabled) {
                btn.className = 'w-7 h-7 border border-gray-200 text-gray-300 bg-white cursor-not-allowed';
            } else if (isActive) {
                btn.className = 'w-7 h-7 bg-[#cc0000] text-white border border-[#cc0000] cursor-pointer';
            } else {
                btn.className = 'w-7 h-7 bg-white text-gray-700 border border-gray-300 hover:border-[#cc0000] hover:text-[#cc0000] cursor-pointer';
            }

            if (!isDisabled) {
                btn.addEventListener('click', function () {
                    currentPage = targetPage;
                    renderTable();
                });
            }
            return btn;
        }

        function renderTable() {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const f1 = (filter1 ? filter1.value : '').toLowerCase();
            const f2 = (filter2 ? filter2.value : '').toLowerCase();
            const perPage = perPageSelect ? Math.max(1, parseInt(perPageSelect.value || '3', 10)) : 3;

            const allRows = Array.from(tbody.querySelectorAll('[data-crud-row]'));
            const matchedRows = [];

            allRows.forEach(function (row) {
                const rSearch = (row.getAttribute('data-search') || row.textContent || '').toLowerCase();
                const rF1 = (row.getAttribute('data-filter-1') || '').toLowerCase();
                const rF2 = (row.getAttribute('data-filter-2') || '').toLowerCase();

                const isMatch = (!q || rSearch.includes(q)) &&
                    (!f1 || rF1 === f1) &&
                    (!f2 || rF2 === f2);

                if (isMatch) {
                    matchedRows.push(row);
                } else {
                    row.classList.add('hidden');
                }
            });

            const totalMatched = matchedRows.length;
            const totalPages = Math.max(1, Math.ceil(totalMatched / perPage));
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = Math.min(totalMatched, startIdx + perPage);

            matchedRows.forEach(function (row, idx) {
                const visible = idx >= startIdx && idx < endIdx;
                row.classList.toggle('hidden', !visible);
                const noCell = row.querySelector('[data-col-no]');
                if (noCell) noCell.textContent = String(idx + 1);
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', totalMatched > 0);
            }
            if (paginationBar) {
                paginationBar.classList.toggle('hidden', totalMatched === 0);
            }
            if (paginationInfo) {
                if (totalMatched === 0) {
                    paginationInfo.textContent = 'Menampilkan 0 data';
                } else {
                    paginationInfo.textContent = 'Menampilkan ' + (startIdx + 1) + '–' + endIdx + ' dari ' + totalMatched + ' data';
                }
            }

            if (paginationControls) {
                paginationControls.innerHTML = '';
                paginationControls.appendChild(createPageButton('«', currentPage - 1, false, currentPage === 1));
                for (let p = 1; p <= totalPages; p++) {
                    paginationControls.appendChild(createPageButton(String(p), p, p === currentPage, false));
                }
                paginationControls.appendChild(createPageButton('»', currentPage + 1, false, currentPage === totalPages));
            }
        }

        tbody.addEventListener('click', function (event) {
            const deleteBtn = event.target.closest('[data-btn-delete]');
            if (!deleteBtn || !deleteModal) return;
            const row = deleteBtn.closest('[data-crud-row]');
            if (!row) return;

            pendingDeleteRow = row;
            if (deleteModalTitle) {
                deleteModalTitle.textContent = row.getAttribute('data-item-label') || 'Item ini';
            }
            if (deleteModalId) {
                deleteModalId.value = row.getAttribute('data-item-id') || '';
            }
            deleteModal.classList.remove('hidden');
        });

        if (deleteCancelBtn && deleteModal) {
            deleteCancelBtn.addEventListener('click', function () {
                pendingDeleteRow = null;
                deleteModal.classList.add('hidden');
            });
        }

        if (!isServerCrud) {
            if (deleteConfirmBtn && deleteModal) {
                deleteConfirmBtn.addEventListener('click', function () {
                    if (pendingDeleteRow) {
                        const deletedLabel = pendingDeleteRow.getAttribute('data-item-label') || 'Data';
                        pendingDeleteRow.remove();
                        pendingDeleteRow = null;
                        refreshStats();
                        renderTable();
                        showFeedback('Simulasi UI Statis: "' + deletedLabel + '" dihapus dari daftar.', 'danger');
                    }
                    deleteModal.classList.add('hidden');
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    currentPage = 1;
                    renderTable();
                });
            }
            if (filter1) {
                filter1.addEventListener('change', function () {
                    currentPage = 1;
                    renderTable();
                });
            }
            if (filter2) {
                filter2.addEventListener('change', function () {
                    currentPage = 1;
                    renderTable();
                });
            }
            if (perPageSelect) {
                perPageSelect.addEventListener('change', function () {
                    currentPage = 1;
                    renderTable();
                });
            }

            refreshStats();
            renderTable();
        }
    }

    // 2. Halaman Form Tambah & Edit (Berita, Kategori, Unit, Poster, Topik)
    const form = document.querySelector('#berita-crud-form, [data-crud-form]');
    if (form) {
        const titleField = form.querySelector('#input-judul, [data-title-input]');
        const slugSource = form.querySelector('[data-slug-source]');
        const slugTarget = form.querySelector('[data-slug-target]');
        const inputGambar = document.getElementById('input-gambar');
        const previewGambar = document.getElementById('preview-gambar');
        const previewGambarName = document.getElementById('preview-gambar-name');
        const mode = form.getAttribute('data-form-mode') || 'create';
        const entityLabel = form.getAttribute('data-entity-label') || 'Berita';

        if (slugSource && slugTarget && mode === 'create') {
            let manualSlug = false;
            slugTarget.addEventListener('input', function () {
                manualSlug = slugTarget.value.trim() !== '';
            });
            slugSource.addEventListener('input', function () {
                if (manualSlug) return;
                slugTarget.value = slugSource.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            });
        }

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

        if (!form.hasAttribute('data-server-form')) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!form.reportValidity()) return;

                const itemTitle = titleField ? titleField.value.trim() : entityLabel;
                if (mode === 'edit') {
                    showFeedback('Simulasi UI Statis: Perubahan ' + entityLabel.toLowerCase() + ' "' + itemTitle + '" siap disimpan (belum tersimpan ke database).', 'success');
                } else {
                    showFeedback('Simulasi UI Statis: ' + entityLabel + ' baru "' + itemTitle + '" siap ditambahkan (belum tersimpan ke database).', 'success');
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    }
})();

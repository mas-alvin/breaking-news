(function () {
    'use strict';

    // 1. Mobile Navigation Drawer
    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function () {
            const hidden = mobileDrawer.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', String(!hidden));
        });
    }

    // 2. Dropdown Fakultas di Sub-Navbar
    const fakBtn = document.getElementById('fakultas-dropdown-btn');
    const fakMenu = document.getElementById('fakultas-dropdown-menu');
    const fakWrapper = document.getElementById('fakultas-dropdown-wrapper');

    if (fakBtn && fakMenu && fakWrapper) {
        fakBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const hidden = fakMenu.classList.toggle('hidden');
            fakBtn.setAttribute('aria-expanded', String(!hidden));
        });

        document.addEventListener('click', function (e) {
            if (!fakWrapper.contains(e.target)) {
                fakMenu.classList.add('hidden');
                fakBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // 3. Carousel Horizontal (< >)
    document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
        const track = carousel.querySelector('[data-carousel-track]');
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        if (!track) return;

        function slideBy(direction) {
            const step = Math.max(240, Math.round(track.clientWidth * 0.68));
            track.scrollBy({ left: direction * step, behavior: 'smooth' });
        }

        if (prevBtn) prevBtn.addEventListener('click', function () { slideBy(-1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { slideBy(1); });
    });

    // 5. Pagination Berita Terbaru di index.php
    const paginationWrap = document.querySelector('[data-pagination]');
    const pagePanels = document.querySelectorAll('[data-latest-page]');
    if (paginationWrap && pagePanels.length) {
        const pageButtons = paginationWrap.querySelectorAll('[data-page-btn]');
        const nextPageBtn = paginationWrap.querySelector('[data-page-next]');
        let activePage = '1';

        function setLatestPage(pageNum) {
            activePage = String(pageNum);
            pagePanels.forEach(function (panel) {
                panel.classList.toggle('hidden', panel.getAttribute('data-latest-page') !== activePage);
            });
            pageButtons.forEach(function (btn) {
                const isActive = btn.getAttribute('data-page-btn') === activePage;
                btn.classList.toggle('bg-[#cc0000]', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('text-gray-700', !isActive);
                btn.classList.toggle('hover:bg-gray-100', !isActive);
            });
        }

        pageButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                setLatestPage(btn.getAttribute('data-page-btn'));
            });
        });

        if (nextPageBtn) {
            nextPageBtn.addEventListener('click', function () {
                setLatestPage(activePage === '1' ? '2' : '1');
            });
        }
    }

    // 6. Filter Ringan Kategori / Pencarian di kategori.php
    const newsList = document.getElementById('category-news-list');
    const emptyState = document.getElementById('category-empty-state');
    if (newsList) {
        const params = new URLSearchParams(window.location.search);
        const kat = (params.get('kat') || '').trim().toLowerCase();
        const unit = (params.get('unit') || '').trim().toLowerCase();
        const q = (params.get('q') || '').trim().toLowerCase();

        if (kat || unit || q) {
            const items = newsList.querySelectorAll('[data-news-item]');
            let visibleCount = 0;

            items.forEach(function (item) {
                const itemKat = (item.getAttribute('data-kat') || '').toLowerCase();
                const itemUnit = (item.getAttribute('data-unit') || '').toLowerCase();
                const itemText = (item.textContent || '').toLowerCase();

                const matchKat = !kat || itemKat.includes(kat);
                const matchUnit = !unit || itemUnit.includes(unit) || itemText.includes(unit);
                const matchQ = !q || itemText.includes(q);

                const show = matchKat && matchUnit && matchQ;
                item.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }
    }

    // 7. Salin Tautan di berita.php
    const copyLinkBtn = document.getElementById('copy-article-link');
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', function () {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(window.location.href).then(function () {
                    copyLinkBtn.textContent = 'Tautan Disalin';
                    window.setTimeout(function () {
                        copyLinkBtn.textContent = 'Salin Tautan';
                    }, 2000);
                });
            }
        });
    }

    // 8. Tombol Back-to-Top di Pojok Kanan Bawah
    const backToTopBtn = document.getElementById('back-to-top-btn');
    if (backToTopBtn) {
        window.addEventListener('scroll', function () {
            backToTopBtn.classList.toggle('hidden', window.scrollY < 260);
        });
        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();

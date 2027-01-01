(function () {
    'use strict';

    const body = document.body;
    const baseUrl = (body && body.dataset.baseUrl ? body.dataset.baseUrl : '').replace(/\/$/, '');

    function buildUrl(path) {
        const clean = String(path || '').replace(/^\/+/, '');
        return (baseUrl ? baseUrl : '') + '/' + clean;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function statusBadgeClass(status) {
        const s = String(status || '').toLowerCase();
        if (['diterima', 'terverifikasi', 'lengkap', 'valid', 'dibuka', 'dipublikasikan'].includes(s)) {
            return 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20';
        }
        if (['menunggu verifikasi', 'dalam seleksi', 'proses', 'berlangsung'].includes(s)) {
            return 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20';
        }
        if (['perlu perbaikan', 'revisi'].includes(s)) {
            return 'bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-600/20';
        }
        if (['ditolak', 'tidak lolos', 'ditutup'].includes(s)) {
            return 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20';
        }
        return 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20';
    }

    function jalurBadgeClass(jalur) {
        const j = String(jalur || '').toLowerCase();
        if (j === 'zonasi' || j === 'domisili') return 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/15';
        if (j === 'prestasi') return 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-700/15';
        if (j === 'afirmasi') return 'bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-700/15';
        if (j === 'mutasi') return 'bg-purple-50 text-purple-700 ring-1 ring-inset ring-purple-700/15';
        return 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-600/15';
    }

    function showToast(message, type = 'info') {
        const container = document.getElementById('app-toast-container');
        if (!container) return;

        const palette = {
            success: 'bg-emerald-900 text-white border-emerald-700',
            warning: 'bg-amber-900 text-white border-amber-700',
            error: 'bg-rose-900 text-white border-rose-700',
            info: 'bg-slate-900 text-white border-slate-700',
        };

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto rounded-xl border px-4 py-3 text-xs sm:text-sm font-medium shadow-lg flex items-center justify-between gap-3 transition-all duration-200 ' + (palette[type] || palette.info);

        const textSpan = document.createElement('span');
        textSpan.textContent = message;

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'text-white/70 hover:text-white font-bold text-base leading-none';
        closeBtn.textContent = '×';
        closeBtn.addEventListener('click', function () {
            toast.remove();
        });

        toast.appendChild(textSpan);
        toast.appendChild(closeBtn);
        container.appendChild(toast);

        window.setTimeout(function () {
            toast.remove();
        }, 4200);
    }

    window.PPDB = {
        buildUrl,
        escapeHtml,
        statusBadgeClass,
        jalurBadgeClass,
        showToast,
    };

    // Mobile Navbar Drawer
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('mobile-menu-icon-open');
    const iconClose = document.getElementById('mobile-menu-icon-close');

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function () {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', String(!isHidden));
            if (iconOpen && iconClose) {
                iconOpen.classList.toggle('hidden', !isHidden);
                iconClose.classList.toggle('hidden', isHidden);
            }
        });
    }

    // Portal Mobile Sidebar Drawer
    const sidebar = document.getElementById('portal-sidebar');
    const sidebarBackdrop = document.getElementById('portal-sidebar-backdrop');
    const sidebarOpenBtn = document.getElementById('portal-sidebar-open');
    const sidebarCloseBtn = document.getElementById('portal-sidebar-close');

    function setSidebarOpen(open) {
        if (!sidebar || !sidebarBackdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebarBackdrop.classList.toggle('hidden', !open);
    }

    if (sidebarOpenBtn) {
        sidebarOpenBtn.addEventListener('click', function () { setSidebarOpen(true); });
    }
    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', function () { setSidebarOpen(false); });
    }
    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', function () { setSidebarOpen(false); });
    }

    // FAQ Accordion
    document.querySelectorAll('[data-accordion-trigger]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            const container = trigger.closest('div');
            const panel = container ? container.querySelector('[data-accordion-panel]') : null;
            const icon = trigger.querySelector('[data-accordion-icon]');
            if (!panel) return;

            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!isExpanded));
            panel.classList.toggle('hidden', isExpanded);
            if (icon) {
                icon.classList.toggle('rotate-180', !isExpanded);
            }
        });
    });

    // Reusable Tabs
    document.querySelectorAll('[data-tabs]').forEach(function (tabsRoot) {
        const buttons = tabsRoot.querySelectorAll('[data-tab-btn]');
        const panels = tabsRoot.querySelectorAll('[data-tab-panel]');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-tab-btn');

                buttons.forEach(function (b) {
                    const active = b.getAttribute('data-tab-btn') === target;
                    b.setAttribute('aria-selected', String(active));
                    b.classList.toggle('bg-primary-700', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-primary-700', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-slate-700', !active);
                    b.classList.toggle('border-slate-300', !active);
                });

                panels.forEach(function (panel) {
                    const match = panel.getAttribute('data-tab-panel') === target;
                    panel.classList.toggle('hidden', !match);
                });
            });
        });
    });

    // Print Buttons
    document.addEventListener('click', function (event) {
        const printBtn = event.target.closest('[data-print-btn]');
        if (printBtn) {
            window.print();
        }
    });

    // Password Toggle
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    });

    // Auth Role Tabs & Demo Login/Register
    const loginForm = document.getElementById('demo-login-form');
    const authRoleBtns = document.querySelectorAll('[data-auth-role]');
    const loginIdentityLabel = document.getElementById('login-identity-label');
    const loginIdentityInput = document.getElementById('login-identity');

    if (authRoleBtns.length && loginForm) {
        authRoleBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const role = btn.getAttribute('data-auth-role');
                loginForm.setAttribute('data-demo-role', role);

                authRoleBtns.forEach(function (b) {
                    const active = b.getAttribute('data-auth-role') === role;
                    b.classList.toggle('bg-white', active);
                    b.classList.toggle('text-primary-700', active);
                    b.classList.toggle('shadow-xs', active);
                    b.classList.toggle('font-bold', active);
                    b.classList.toggle('text-slate-600', !active);
                    b.classList.toggle('font-semibold', !active);
                });

                if (loginIdentityLabel && loginIdentityInput) {
                    if (role === 'admin') {
                        loginIdentityLabel.textContent = 'Username / Email Panitia';
                        loginIdentityInput.value = 'panitia@sman1nusantara.sch.id';
                    } else {
                        loginIdentityLabel.textContent = 'NISN / Email Terdaftar';
                        loginIdentityInput.value = '0098123401';
                    }
                }
            });
        });

        loginForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const role = loginForm.getAttribute('data-demo-role') || 'siswa';
            showToast('Login simulasi berhasil. Mengalihkan ke portal...', 'success');
            window.setTimeout(function () {
                window.location.href = buildUrl(role === 'admin' ? 'admin/dashboard.php' : 'siswa/dashboard.php');
            }, 500);
        });
    }

    const registerForm = document.getElementById('demo-register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!registerForm.reportValidity()) return;

            const pass = document.getElementById('reg-pass');
            const confirmPass = document.getElementById('reg-pass-confirm');
            if (pass && confirmPass && pass.value !== confirmPass.value) {
                showToast('Konfirmasi kata sandi tidak cocok.', 'error');
                confirmPass.focus();
                return;
            }

            showToast('Akun demo berhasil dibuat! Silakan masuk atau isi formulir PPDB.', 'success');
            window.setTimeout(function () {
                window.location.href = buildUrl('pendaftaran.php');
            }, 900);
        });
    }
})();

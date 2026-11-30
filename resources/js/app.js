import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // ── Mobile Navigation Drawer ──
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            mobileToggle.setAttribute('aria-expanded', String(isHidden));
        });
    }

    // ── Dismissible Alerts ──
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('[data-alert]');
            if (alert) {
                alert.classList.add('opacity-0', 'translate-y-1');
                setTimeout(() => alert.remove(), 200);
            }
        });
    });

    // ── Password Visibility Toggles ──
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isPassword));
            const showIcon = btn.querySelector('[data-eye-show]');
            const hideIcon = btn.querySelector('[data-eye-hide]');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', isPassword);
                hideIcon.classList.toggle('hidden', !isPassword);
            }
        });
    });

    // ── Secret Code Auto-Formatter (XXXXX-XXXXX) ──
    document.querySelectorAll('[data-code-input]').forEach((input) => {
        const formatCode = (value) => {
            const cleaned = value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 10);
            if (cleaned.length > 5) {
                return `${cleaned.slice(0, 5)}-${cleaned.slice(5)}`;
            }
            return cleaned;
        };

        input.addEventListener('input', (e) => {
            const start = e.target.selectionStart;
            const formatted = formatCode(e.target.value);
            e.target.value = formatted;
            if (document.activeElement === e.target && start !== null) {
                const pos = Math.min(formatted.length, start + (formatted.length > start && formatted[start - 1] === '-' ? 1 : 0));
                e.target.setSelectionRange(pos, pos);
            }
        });
    });

    // ── Client-side Search & Filter ──
    document.querySelectorAll('[data-filter-input]').forEach((input) => {
        const targetSelector = input.getAttribute('data-filter-target');
        const emptyState = document.querySelector(input.getAttribute('data-filter-empty') || '');
        const items = Array.from(document.querySelectorAll(targetSelector));

        const applyFilter = () => {
            const query = input.value.trim().toLowerCase();
            const activeStatusBtn = document.querySelector('[data-status-filter].is-active');
            const statusFilter = activeStatusBtn ? activeStatusBtn.getAttribute('data-status-filter') : 'all';

            let visibleCount = 0;
            items.forEach((item) => {
                const text = (item.getAttribute('data-filter-text') || item.textContent || '').toLowerCase();
                const status = (item.getAttribute('data-filter-status') || '').toLowerCase();
                const matchesQuery = !query || text.includes(query);
                const matchesStatus = statusFilter === 'all' || status === statusFilter;
                const show = matchesQuery && matchesStatus;
                item.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        };

        input.addEventListener('input', applyFilter);

        document.querySelectorAll('[data-status-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-status-filter]').forEach((b) => {
                    b.classList.remove('is-active', 'bg-slate-900', 'text-white', 'border-slate-900');
                    b.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
                });
                btn.classList.add('is-active', 'bg-slate-900', 'text-white', 'border-slate-900');
                btn.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
                applyFilter();
            });
        });
    });

    // ── Custom Confirmation Modal for Forms ──
    const modal = document.getElementById('confirm-modal');
    const modalTitle = document.getElementById('confirm-modal-title');
    const modalMessage = document.getElementById('confirm-modal-message');
    const modalConfirmBtn = document.getElementById('confirm-modal-submit');
    const modalCancelBtns = document.querySelectorAll('[data-confirm-cancel]');
    let pendingForm = null;

    const closeModal = () => {
        if (!modal) return;
        modal.classList.add('hidden');
        pendingForm = null;
    };

    if (modal && modalConfirmBtn) {
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.confirmed === 'true') return;
                e.preventDefault();
                pendingForm = form;
                if (modalTitle) {
                    modalTitle.textContent = form.getAttribute('data-confirm-title') || 'Confirm Action';
                }
                if (modalMessage) {
                    modalMessage.textContent = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
                }
                const tone = form.getAttribute('data-confirm-tone') || 'danger';
                modalConfirmBtn.className = tone === 'primary' ? 'btn-primary' : 'btn-danger';
                modalConfirmBtn.textContent = form.getAttribute('data-confirm-label') || 'Confirm';
                modal.classList.remove('hidden');
            });
        });

        modalConfirmBtn.addEventListener('click', () => {
            if (pendingForm) {
                pendingForm.dataset.confirmed = 'true';
                pendingForm.submit();
            }
            closeModal();
        });

        modalCancelBtns.forEach((btn) => btn.addEventListener('click', closeModal));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    }
});

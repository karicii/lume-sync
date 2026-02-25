/**
 * Sync — dashboard.js
 * Dashboard-specific interactions.
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // ── CSRF token sync: update hidden inputs after AJAX rotates the token ─
    function refreshCsrf(newToken) {
        if (!newToken) return;
        document.querySelectorAll('input[name="csrf_token"]').forEach(el => { el.value = newToken; });
        document.querySelectorAll('[data-csrf]').forEach(el => { el.dataset.csrf = newToken; });
    }

    // ── Toggle link active (AJAX) ──────────────────────────────────────────
    document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const fd = new FormData();
            fd.append('link_id',    id);
            fd.append('csrf_token', Sync.csrfToken());

            const res = await fetch('/dashboard/links/toggle', { method: 'POST', body: fd });
            if (!res.ok) { showToast('Could not update link.', 'error'); return; }

            const json = await res.json().catch(() => ({}));
            refreshCsrf(json.csrf);

            // Optimistic UI toggle
            const isActive = btn.style.background.includes('124,58,237');
            btn.style.background = isActive ? 'rgba(255,255,255,0.1)' : 'rgba(124,58,237,0.8)';
            const dot = btn.querySelector('span');
            if (dot) dot.style.left = isActive ? '0.125rem' : '1.375rem';
        });
    });

    // ── Sortable drag-and-drop ─────────────────────────────────────────────
    const list = document.getElementById('link-list');
    if (list && typeof Sortable !== 'undefined') {
        Sortable.create(list, {
            handle:       '.drag-handle',
            animation:    180,
            ghostClass:   'opacity-30',
            chosenClass:  'scale-[1.02]',
            dragClass:    'shadow-2xl',
            onEnd: async () => {
                const ids = [...list.querySelectorAll('.link-card')].map(el => parseInt(el.dataset.id, 10));
                const res  = await Sync.post('/dashboard/links/reorder', { ids });
                if (!res) { showToast('Reorder failed. Please refresh.', 'error'); return; }
                refreshCsrf(res.csrf);
            },
        });
    }

    // ── Bio character counter ──────────────────────────────────────────────
    const bio   = document.getElementById('input-bio');
    const count = document.getElementById('bio-count');
    if (bio && count) {
        bio.addEventListener('input', () => {
            count.textContent = bio.value.length + '/500';
        });
    }

    // ── Avatar file preview ────────────────────────────────────────────────
    const avatarInput = document.getElementById('avatar');
    if (avatarInput) {
        avatarInput.addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;

            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                showToast('Image must be under 2MB.', 'error');
                avatarInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = ev => {
                const src = ev.target.result;
                ['avatar-preview', 'preview-avatar'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.innerHTML = `<img src="${src}" class="w-full h-full object-cover" alt="Avatar">`;
                });
            };
            reader.readAsDataURL(file);
        });
    }

    // ── Theme picker ───────────────────────────────────────────────────────
    document.querySelectorAll('.theme-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.theme-swatch').forEach(s => {
                s.className = s.className.replace(/border-purple-500/g, 'border-transparent');
            });
            const swatch = radio.closest('label')?.querySelector('.theme-swatch');
            if (swatch) {
                swatch.className = swatch.className.replace('border-transparent', 'border-purple-500');
            }
        });
    });

    // ── Delete confirmation ────────────────────────────────────────────────
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', e => {
            if (!confirm('Remove this link? This cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // ── GSAP micro-animations ─────────────────────────────────────────────
    if (typeof gsap !== 'undefined') {
        gsap.from('.link-card', {
            x: -15, opacity: 0, duration: 0.35,
            stagger: 0.06, ease: 'power2.out',
        });
        gsap.from('.stat-card', {
            y: 16, opacity: 0, duration: 0.4,
            stagger: 0.08, ease: 'power2.out',
        });
    }

});

/**
 * Sync — app.js
 * Global client-side utilities.
 */
'use strict';

// ── CSRF helper ────────────────────────────────────────────────────────────
const Sync = {
    /**
     * Read CSRF token from the page (first hidden input with name=csrf_token).
     */
    csrfToken() {
        return document.querySelector('input[name="csrf_token"]')?.value ?? '';
    },

    /**
     * POST JSON with CSRF token in body.
     */
    async post(url, payload = {}) {
        const res = await fetch(url, {
            method:  'POST',
            headers: {
                'Content-Type':  'application/json',
                'X-CSRF-Token':  this.csrfToken(),
            },
            body: JSON.stringify({ ...payload, csrf_token: this.csrfToken() }),
        });
        return res.ok ? res.json().catch(() => ({})) : null;
    },

    /**
     * POST FormData with CSRF token.
     */
    async postForm(url, formData) {
        if (!formData.has('csrf_token')) {
            formData.append('csrf_token', this.csrfToken());
        }
        const res = await fetch(url, { method: 'POST', body: formData });
        return res.ok ? res.json().catch(() => ({})) : null;
    },
};

// ── Toast notifications ────────────────────────────────────────────────────
function showToast(message, type = 'success') {
    const existing = document.getElementById('toast-msg');
    if (existing) existing.remove();

    const styles = {
        success: 'background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#34d399;',
        error:   'background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);color:#f87171;',
        info:    'background:rgba(59,130,246,0.15);border:1px solid rgba(59,130,246,0.3);color:#60a5fa;',
    };

    const el = document.createElement('div');
    el.id        = 'toast-msg';
    el.className = 'toast';
    el.style.cssText = (styles[type] ?? styles.success) +
        'position:fixed;top:1.25rem;right:1.25rem;z-index:9999;padding:0.875rem 1.25rem;border-radius:0.875rem;font-size:0.875rem;font-weight:500;animation:slideIn 0.3s ease;';
    el.textContent = (type === 'success' ? '✓ ' : '✕ ') + message;

    document.body.appendChild(el);
    setTimeout(() => { el.style.opacity = '0'; el.style.transition = 'opacity 0.5s'; setTimeout(() => el.remove(), 500); }, 4000);
}

// ── Auto-dismiss server-rendered toasts ────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('toast-msg');
    if (toast) {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.5s';
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }
});

window.Sync      = Sync;
window.showToast = showToast;

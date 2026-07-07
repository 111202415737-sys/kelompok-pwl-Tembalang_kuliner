/**
 * Shared UI behavior across every layout: theme toggle, SweetAlert2 toast
 * mixin (used by the layouts to surface flash messages), and a generic
 * "submitting..." loading state on forms so slow requests give feedback
 * instead of looking frozen.
 */

// SweetAlert2 toast mixin - layouts call Toast.fire({...}) for flash messages.
const Toast = typeof Swal !== 'undefined' ? Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    },
}) : null;

// Dark/light theme toggle - persisted in localStorage, applied via
// data-bs-theme on <html> (Bootstrap 5.3 color modes).
(function initThemeToggle() {
    const toggle = document.getElementById('themeToggle');
    if (!toggle) return;

    const icon = toggle.querySelector('i');

    function reflectIcon() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        if (icon) {
            icon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
    }

    reflectIcon();

    toggle.addEventListener('click', function () {
        const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
        reflectIcon();
    });
})();

// Generic form-submit loading state: disables the submit button and swaps
// its label for a spinner, so double-submits are prevented and slow
// requests (uploads, geocoding, payment) give visible feedback.
(function initFormLoadingState() {
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || form.dataset.noLoading) return;

        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled) return;

        button.dataset.originalLabel = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memproses...';

        // Safety net: if the page doesn't navigate away (validation error
        // re-render, blocked submit, etc.), restore the button after a beat.
        setTimeout(() => {
            if (button.isConnected && button.disabled) {
                button.disabled = false;
                button.innerHTML = button.dataset.originalLabel;
            }
        }, 8000);
    });
})();

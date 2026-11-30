document.addEventListener('DOMContentLoaded', () => {
    // Storefront mobile navigation drawer
    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
            mobileDrawer.classList.toggle('open');
        });
    }

    // Admin mobile sidebar toggle
    const adminToggle = document.getElementById('admin-sidebar-toggle');
    const adminSidebar = document.getElementById('admin-sidebar');
    if (adminToggle && adminSidebar) {
        adminToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('open');
        });
    }

    // Quantity +/- stepper controls
    document.querySelectorAll('[data-qty-stepper]').forEach((wrapper) => {
        const input = wrapper.querySelector('input[type="number"]');
        const decBtn = wrapper.querySelector('[data-qty-dec]');
        const incBtn = wrapper.querySelector('[data-qty-inc]');
        if (!input) return;

        const min = parseInt(input.getAttribute('min') || '1', 10);
        const max = parseInt(input.getAttribute('max') || '999', 10);

        if (decBtn) {
            decBtn.addEventListener('click', () => {
                const current = parseInt(input.value || '1', 10);
                if (current > min) {
                    input.value = current - 1;
                }
            });
        }

        if (incBtn) {
            incBtn.addEventListener('click', () => {
                const current = parseInt(input.value || '1', 10);
                if (current < max) {
                    input.value = current + 1;
                }
            });
        }
    });

    // Live preview for book cover image upload
    const coverInput = document.getElementById('cover_image');
    const coverPreview = document.getElementById('cover_preview');
    if (coverInput && coverPreview) {
        coverInput.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                coverPreview.src = e.target.result;
                coverPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    // Dismissible alert buttons
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alertEl = btn.closest('.alert');
            if (alertEl) {
                alertEl.remove();
            }
        });
    });
});

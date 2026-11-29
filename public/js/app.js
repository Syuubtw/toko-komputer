document.addEventListener('DOMContentLoaded', () => {
    // Auto-dismiss flash toast after 4s
    const toast = document.getElementById('flashToast');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity .3s ease, transform .3s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(12px)';
            setTimeout(() => toast.parentElement?.remove(), 300);
        }, 4000);
    }

    // Mobile navbar toggle
    const toggle = document.getElementById('mobileToggle');
    const navLinks = document.querySelector('.nav-links');
    if (toggle && navLinks) {
        toggle.addEventListener('click', () => {
            navLinks.classList.toggle('mobile-open');
        });
    }

    // Live image preview on file inputs
    document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
        input.addEventListener('change', (e) => {
            const target = document.getElementById(input.dataset.preview);
            const file = e.target.files?.[0];
            if (!target || !file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                target.src = ev.target.result;
                target.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
});

// Quantity stepper helper
function stepQty(btn, delta, autoSubmit = false) {
    const wrapper = btn.closest('.qty-control');
    const input = wrapper?.querySelector('input[type="number"]');
    if (!input) return;

    const min = parseInt(input.min || '1', 10);
    const max = parseInt(input.max || '999', 10);
    const next = Math.min(max, Math.max(min, (parseInt(input.value, 10) || min) + delta));

    if (next !== parseInt(input.value, 10)) {
        input.value = next;
        if (autoSubmit) {
            input.form?.submit();
        }
    }
}

// Payment option card highlight
function selectPayment(label) {
    document.querySelectorAll('.payment-option').forEach((el) => el.classList.remove('selected'));
    label.classList.add('selected');
}

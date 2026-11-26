// Small, dependency-free UI behaviours.

document.addEventListener('click', (event) => {
    // Open a <dialog> referenced by data-dialog-open="id"
    const opener = event.target.closest('[data-dialog-open]');
    if (opener) {
        document.getElementById(opener.dataset.dialogOpen)?.showModal();
        return;
    }

    // Close the closest <dialog>
    const closer = event.target.closest('[data-dialog-close]');
    if (closer) {
        closer.closest('dialog')?.close();
        return;
    }

    // Toggle an element referenced by data-toggle="id"
    const toggler = event.target.closest('[data-toggle]');
    if (toggler) {
        const target = document.getElementById(toggler.dataset.toggle);
        if (target) {
            const hidden = target.classList.toggle('hidden');
            toggler.setAttribute('aria-expanded', String(!hidden));
        }
        return;
    }

    // Dismiss flash messages
    const dismiss = event.target.closest('[data-dismiss]');
    if (dismiss) {
        dismiss.closest('[data-flash]')?.remove();
    }
});

// Show / hide password fields
document.addEventListener('click', (event) => {
    const btn = event.target.closest('[data-password-toggle]');
    if (!btn) return;
    const input = document.getElementById(btn.dataset.passwordToggle);
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Hide' : 'Show';
    btn.setAttribute('aria-pressed', String(show));
});

// Live character counters: <textarea data-counter="counter-id" maxlength="...">
document.querySelectorAll('[data-counter]').forEach((field) => {
    const counter = document.getElementById(field.dataset.counter);
    const update = () => {
        if (counter) counter.textContent = `${field.value.length} / ${field.maxLength}`;
    };
    field.addEventListener('input', update);
    update();
});

// Auto-submit filter selects
document.querySelectorAll('[data-autosubmit]').forEach((el) => {
    el.addEventListener('change', () => el.form?.requestSubmit());
});

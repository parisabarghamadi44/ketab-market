(() => {
    'use strict';

    const modal = document.getElementById('logoutConfirmModal');
    const logoutForms = document.querySelectorAll('form[data-logout-form]');

    if (!modal || logoutForms.length === 0) {
        return;
    }

    const confirmButton = modal.querySelector('[data-logout-confirm]');
    const confirmLabel = modal.querySelector('[data-logout-confirm-label]');
    const cancelButtons = modal.querySelectorAll('[data-logout-cancel]');
    const defaultConfirmLabel = confirmLabel ? confirmLabel.textContent : '';

    let pendingForm = null;
    let isSubmitting = false;

    const resetState = () => {
        pendingForm = null;
        isSubmitting = false;

        if (confirmButton) {
            confirmButton.disabled = false;
            confirmButton.classList.remove('is-loading');
        }

        if (confirmLabel) {
            confirmLabel.textContent = defaultConfirmLabel;
        }
    };

    const closeModal = () => {
        if (isSubmitting) {
            return;
        }

        if (typeof modal.close === 'function' && modal.open) {
            modal.close();
        } else {
            modal.removeAttribute('open');
            document.documentElement.classList.remove('logout-modal-open');
            resetState();
        }
    };

    const openModal = (form) => {
        pendingForm = form;

        if (typeof modal.showModal === 'function') {
            if (!modal.open) {
                modal.showModal();
            }
        } else {
            modal.setAttribute('open', '');
        }

        document.documentElement.classList.add('logout-modal-open');
    };

    const submitLogoutForm = (form) => {
        form.dataset.logoutConfirmed = 'true';

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    };

    logoutForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.logoutConfirmed === 'true') {
                return;
            }

            event.preventDefault();

            if (isSubmitting) {
                return;
            }

            if (typeof modal.showModal !== 'function') {
                if (window.confirm('آیا از خروج از حساب خود مطمئن هستید؟')) {
                    submitLogoutForm(form);
                }

                return;
            }

            openModal(form);
        });
    });

    if (confirmButton) {
        confirmButton.addEventListener('click', () => {
            if (!pendingForm || isSubmitting) {
                return;
            }

            isSubmitting = true;
            confirmButton.disabled = true;
            confirmButton.classList.add('is-loading');

            if (confirmLabel) {
                confirmLabel.textContent = 'در حال خروج...';
            }

            submitLogoutForm(pendingForm);
        });
    }

    cancelButtons.forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    modal.addEventListener('cancel', (event) => {
        if (isSubmitting) {
            event.preventDefault();

            return;
        }

        resetState();
    });

    modal.addEventListener('close', () => {
        document.documentElement.classList.remove('logout-modal-open');
        resetState();
    });
})();

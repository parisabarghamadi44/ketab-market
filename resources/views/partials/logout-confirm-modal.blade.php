{{-- مودال تأیید خروج از حساب --}}
<dialog
    id="logoutConfirmModal"
    class="logout-modal"
    aria-labelledby="logoutModalTitle"
    aria-describedby="logoutModalDescription"
>
    <div class="logout-modal__card">
        <div class="logout-modal__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M10 17l5-5-5-5"/>
                <path d="M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
            </svg>
        </div>

        <span class="logout-modal__eyebrow">خروج از حساب کاربری</span>

        <h2 class="logout-modal__title" id="logoutModalTitle">از حساب خارج می‌شوید؟</h2>

        <p class="logout-modal__text" id="logoutModalDescription">
            اگر خارج شوید، برای دسترسی دوباره به حساب کاربری باید نام کاربری و رمز عبور خود را وارد کنید.
        </p>

        <div class="logout-modal__actions">
            <button type="button" class="logout-modal__btn logout-modal__btn--confirm" data-logout-confirm>
                <span class="logout-modal__spinner" aria-hidden="true"></span>
                <svg class="logout-modal__btn-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                </svg>
                <span data-logout-confirm-label>بله، خارج شوم</span>
            </button>

            <button type="button" class="logout-modal__btn logout-modal__btn--cancel" data-logout-cancel autofocus>
                انصراف
            </button>
        </div>

        <p class="logout-modal__note">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="11" width="14" height="10" rx="2"/>
                <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
            </svg>
            اطلاعات حساب شما محفوظ می‌ماند.
        </p>
    </div>
</dialog>

<script src="{{ asset('js/logout-confirm.js') }}" defer></script>

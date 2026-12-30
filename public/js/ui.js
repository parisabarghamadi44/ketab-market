/* =========================================================
   کتاب‌مارکت | تعاملات UI: منوی موبایل، اسکرول‌ریویل، توست، ریپل
   ========================================================= */
(function () {
    'use strict';

    var doc = document;
    var body = doc.body;
    var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var mqMobile = window.matchMedia('(max-width: 900px)');

    /* ---------- هدر چسبان + بازگشت به بالا ---------- */
    var header = doc.getElementById('siteHeader');
    var backTop = doc.getElementById('backToTop');

    function onScroll() {
        var y = window.scrollY || doc.documentElement.scrollTop;
        if (header) {
            header.classList.toggle('is-scrolled', y > 12);
        }
        if (backTop) {
            backTop.classList.toggle('show', y > 420);
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backTop) {
        backTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    }

    /* ---------- منوی کشویی موبایل ---------- */
    var menuToggle = doc.getElementById('menuToggle');
    var siteNav = doc.getElementById('siteNav');
    var navOverlay = doc.getElementById('navOverlay');
    var navClose = doc.getElementById('navClose');

    function setNav(open) {
        body.classList.toggle('nav-open', open);
        if (menuToggle) {
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            menuToggle.setAttribute('aria-label', open ? 'بستن منو' : 'باز کردن منو');
        }
        if (navOverlay) {
            navOverlay.setAttribute('aria-hidden', open ? 'false' : 'true');
        }
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', function () {
            setNav(!body.classList.contains('nav-open'));
        });
    }

    if (navClose) {
        navClose.addEventListener('click', function () { setNav(false); });
    }

    if (navOverlay) {
        navOverlay.addEventListener('click', function () { setNav(false); });
    }

    doc.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            setNav(false);
        }
    });

    if (siteNav) {
        siteNav.querySelectorAll('a').forEach(function (link) {
            if (!link.hasAttribute('data-dropdown-toggle')) {
                link.addEventListener('click', function () {
                    if (mqMobile.matches) {
                        setNav(false);
                    }
                });
            }
        });
    }

    window.addEventListener('resize', function () {
        if (!mqMobile.matches) {
            setNav(false);
        }
    });

    /* ---------- آکاردئون زیرمنوها در موبایل ---------- */
    doc.querySelectorAll('[data-dropdown-toggle]').forEach(function (trigger) {
        trigger.addEventListener('click', function (e) {
            if (!mqMobile.matches) {
                return;
            }

            e.preventDefault();

            var parent = trigger.closest('.nav-dropdown');
            if (!parent) {
                return;
            }

            var wasOpen = parent.classList.contains('open');

            parent.parentElement.querySelectorAll('.nav-dropdown.open').forEach(function (item) {
                if (item !== parent) {
                    item.classList.remove('open');
                    var otherTrigger = item.querySelector('[data-dropdown-toggle]');
                    if (otherTrigger) {
                        otherTrigger.setAttribute('aria-expanded', 'false');
                    }
                }
            });

            parent.classList.toggle('open', !wasOpen);
            trigger.setAttribute('aria-expanded', !wasOpen ? 'true' : 'false');
        });
    });

    /* ---------- توست‌ها ---------- */
    doc.querySelectorAll('.toast').forEach(function (toast) {
        var timer = null;
        var removed = false;

        function hideToast() {
            if (removed) {
                return;
            }
            removed = true;
            clearTimeout(timer);
            toast.classList.add('is-hiding');
            setTimeout(function () {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 360);
        }

        var closeBtn = toast.querySelector('.toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                hideToast();
            });
        }

        toast.addEventListener('click', function (e) {
            if (e.target === toast) {
                hideToast();
            }
        });

        timer = setTimeout(hideToast, 5200);
    });

    /* ---------- اسکرول‌ریویل ---------- */
    var revealSelector = [
        '.section > h2',
        '.books-section-header',
        '.category-card',
        '.book-card',
        '.book-filter-form',
        '.form-card',
        '.auth-box',
        '.book-details-card',
        '.cart-book',
        '.order-card',
        '.seller-stat-card',
        '.seller-filter-box',
        '.seller-books-section',
        '.seller-add-button',
        '.seller-profile-header',
        '.seller-profile-books > h2',
        '.contact-info',
        '.contact-form',
        '.about-hero-content',
        '.about-hero-icon',
        '.about-feature-card',
        '.about-mission',
        '.about-contact',
        '.profile-section',
        '.custom-pagination',
        '.cart-total',
        '.favorites-container > h2',
        '.orders-container > h2',
        '.empty-message',
        '.empty-books-message',
        '.empty-favorites',
        '.empty-orders'
    ].join(',');

    var revealEls = Array.prototype.slice.call(doc.querySelectorAll(revealSelector));

    if (revealEls.length && 'IntersectionObserver' in window && !prefersReduced) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                var el = entry.target;
                var parent = el.parentElement;
                var index = 0;

                if (parent) {
                    var siblings = Array.prototype.slice.call(parent.children).filter(function (child) {
                        return child.classList && child.classList.contains('reveal');
                    });
                    index = Math.max(0, siblings.indexOf(el));
                }

                el.style.setProperty('--reveal-delay', Math.min(index, 7) * 65 + 'ms');
                el.classList.add('is-visible');
                observer.unobserve(el);
            });
        }, {
            rootMargin: '0px 0px -7% 0px',
            threshold: 0.06
        });

        revealEls.forEach(function (el) {
            if (el.closest('.main-slider') || el.closest('.custom-popup')) {
                return;
            }
            el.classList.add('reveal');
            observer.observe(el);
        });
    }

    /* ---------- افکت موج کلیک (Ripple) ---------- */
    if (!prefersReduced) {
        var rippleSelector = [
            '.btn',
            '.book-details-btn',
            '.back-button',
            '.add-to-cart-btn',
            '.filter-submit',
            '.filter-reset',
            '.form-submit',
            '.profile-submit',
            '.checkout-button',
            '.checkout-button2',
            '.seller-add-button a',
            '.seller-orders-btn',
            '.seller-filter-btn',
            '.contact-form button',
            '.about-btn',
            '.slide-btn',
            '.header-action',
            '.pagination-btn',
            '.mobile-bottom-nav a',
            '.remove',
            '.clear',
            '.seller-edit-button',
            '.seller-delete-button',
            '.seller-detail-button',
            '.toast-close',
            '.users-filter button',
            '.delete-user-btn',
            '.delete-popup-actions button',
            '.sidebar-logout',
            '.nav-mobile-foot a',
            '.nav-mobile-foot button',
            '.nav-user-card'
        ].join(',');

        doc.querySelectorAll(rippleSelector).forEach(function (el) {
            el.addEventListener('pointerdown', function (e) {
                var rect = el.getBoundingClientRect();
                if (!rect.width || !rect.height) {
                    return;
                }

                var size = Math.max(rect.width, rect.height) * 1.1;
                var ripple = doc.createElement('span');

                ripple.className = 'ripple';
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';

                if (getComputedStyle(el).position === 'static') {
                    el.style.position = 'relative';
                }
                if (getComputedStyle(el).overflow === 'visible') {
                    el.style.overflow = 'hidden';
                }

                el.appendChild(ripple);
                ripple.addEventListener('animationend', function () {
                    ripple.remove();
                });
            });
        });
    }

    /* ---------- منوی کناری پنل مدیریت ---------- */
    var adminToggle = doc.getElementById('adminMenuToggle');
    var adminClose = doc.getElementById('adminSidebarClose');
    var adminOverlay = doc.getElementById('adminOverlay');

    function setAdminNav(open) {
        body.classList.toggle('admin-nav-open', open);
        if (adminToggle) {
            adminToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    if (adminToggle) {
        adminToggle.addEventListener('click', function () {
            setAdminNav(!body.classList.contains('admin-nav-open'));
        });
    }

    if (adminClose) {
        adminClose.addEventListener('click', function () { setAdminNav(false); });
    }

    if (adminOverlay) {
        adminOverlay.addEventListener('click', function () { setAdminNav(false); });
    }

    doc.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            setAdminNav(false);
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) {
            setAdminNav(false);
        }
    });

    /* ---------- منوی کاربر در هدر ---------- */
    var userMenus = doc.querySelectorAll('[data-user-menu]');

    userMenus.forEach(function (menu) {
        var toggle = menu.querySelector('[data-user-menu-toggle]');

        if (!toggle) {
            return;
        }

        function setUserMenu(open) {
            menu.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            setUserMenu(!menu.classList.contains('open'));
        });

        doc.addEventListener('click', function (e) {
            if (!menu.contains(e.target)) {
                setUserMenu(false);
            }
        });

        doc.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setUserMenu(false);
            }
        });
    });
})();

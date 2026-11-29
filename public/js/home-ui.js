// public/js/home-ui.js
// Interaksi umum halaman HOME (modal login, guide, menu, FAQ).
// Tidak berisi kode kamera/template, jadi aman dimuat di home.
document.addEventListener('DOMContentLoaded', function () {

    // Di home tidak ada section #studio lagi, arahkan ke daftar frame.
    const ANCHOR_MAP = { '#studio': '#frames' };

    function resolveAnchor(hash) {
        return ANCHOR_MAP[hash] || hash;
    }

    // =====================================
    // MODALS
    // =====================================
    const modalGuide = document.getElementById('modal-guide');
    const modalLogin = document.getElementById('modal-login');
    const modalSave = document.getElementById('modal-save');

    function openModal(modal) {
        modal?.classList.remove('hidden');
    }

    function closeModal(modal) {
        modal?.classList.add('hidden');
    }

    // =====================================
    // NAVBAR ACTIVE LINK
    // =====================================
    function updateActiveNavLink(hash) {
        document.querySelectorAll('.nav-item-link').forEach(function (link) {
            if (link.getAttribute('href') === hash) {
                link.className =
                    'nav-item-link px-4 py-2 rounded-full text-[13.5px] font-bold text-[#970046] bg-[#FFE4E8] hover:bg-[#FBCFE8] cursor-pointer transition-all active:scale-95';
            } else {
                link.className =
                    'nav-item-link px-4 py-2 rounded-full text-[13.5px] font-semibold text-[#594046] hover:text-[#970046] hover:bg-[#FFF0F4] cursor-pointer transition-all active:scale-95';
            }
        });
    }

    document.getElementById('nav-brand-logo')
        ?.addEventListener('click', function (event) {
            event.preventDefault();

            window.scrollTo({ top: 0, behavior: 'smooth' });

            updateActiveNavLink('#hero');
        });

    document.querySelectorAll('.nav-item-link, .footer-nav-link')
        .forEach(function (link) {
            link.addEventListener('click', function (event) {
                const href = this.getAttribute('href');

                if (!href || !href.startsWith('#')) return;

                event.preventDefault();

                const targetEl = document.querySelector(resolveAnchor(href));

                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'smooth' });
                    updateActiveNavLink(href);
                }
            });
        });

    // =====================================
    // GUIDE MODAL
    // =====================================
    document.getElementById('nav-guide-btn')
        ?.addEventListener('click', function () {
            openModal(modalGuide);
        });

    document.getElementById('modal-guide-close')
        ?.addEventListener('click', function () {
            closeModal(modalGuide);
        });

    document.getElementById('modal-guide-dismiss')
        ?.addEventListener('click', function () {
            closeModal(modalGuide);
        });

    document.getElementById('modal-guide-start')
        ?.addEventListener('click', function () {
            closeModal(modalGuide);

            document.querySelector('#frames')
                ?.scrollIntoView({ behavior: 'smooth' });
        });

    // =====================================
    // LOGIN MODAL
    // =====================================
    document.getElementById('nav-login-btn')
        ?.addEventListener('click', function () {
            openModal(modalLogin);
        });

    document.getElementById('nav-profile-btn')
        ?.addEventListener('click', function () {
            openModal(modalLogin);
        });

    document.getElementById('modal-login-close')
        ?.addEventListener('click', function () {
            closeModal(modalLogin);
        });

    // Klik di luar kotak modal untuk menutup
    [modalGuide, modalLogin, modalSave].forEach(function (modal) {
        modal?.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    // =====================================
    // FAQ ACCORDION
    // =====================================
    document.querySelectorAll('.faq-item').forEach(function (item) {
        item.addEventListener('click', function () {
            const answer = this.querySelector('.faq-answer');
            const icon = this.querySelector('.material-symbols-outlined');

            if (!answer) return;

            const isHidden = answer.classList.toggle('hidden');

            if (icon) {
                icon.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        });
    });

    // =====================================
    // CONCIERGE CTA
    // =====================================
    document.getElementById('btn-concierge')
        ?.addEventListener('click', function () {
            alert(
                '🌸 Tim Atelier Concierge Whimshybooth siap membantu event photobooth impian Anda!'
            );
        });

});
let toastTimer;
const flashTimers = {};

function getCartStorageKey() {
    const appBody = document.body;
    const userId = appBody && appBody.dataset.userId ? appBody.dataset.userId : 'guest';
    return `mp_cart_count_user_${userId}`;
}

window.getStoredCartBadgeCount = function () {
    try {
        const raw = sessionStorage.getItem(getCartStorageKey());
        if (raw === null) return null;
        const parsed = parseInt(raw, 10);
        return Number.isNaN(parsed) ? null : Math.max(0, parsed);
    } catch (e) {
        return null;
    }
};

window.hideToast = function () {
    clearTimeout(toastTimer);
    const toast = document.getElementById('toastNotification');
    if (!toast) return;
    toast.style.transform = 'translateY(1.25rem) scale(0.96)';
    toast.style.opacity = '0';
    toast.style.pointerEvents = 'none';
};

window.showToast = function (message, isError = false) {
    const toast = document.getElementById('toastNotification');
    const iconWrap = document.getElementById('toastIconWrap');
    const iconSuccess = document.getElementById('toastIconSuccess');
    const iconError = document.getElementById('toastIconError');
    const title = document.getElementById('toastTitle');
    const text = document.getElementById('toastMessage');
    const cartLink = document.getElementById('toastCartLink');
    const progress = document.getElementById('toastProgress');

    if (!toast || !title || !text) return;

    title.textContent = isError ? 'Tidak Dapat Menambahkan' : 'Masuk ke Keranjang';
    text.textContent = message;

    if (isError) {
        if (iconWrap) {
            iconWrap.style.backgroundColor = '#fef2f2';
            iconWrap.style.color = '#dc2626';
        }
        if (iconSuccess) iconSuccess.style.display = 'none';
        if (iconError) iconError.style.display = 'block';
        if (cartLink) cartLink.style.display = 'none';
        if (progress) progress.style.backgroundColor = '#ef4444';
    } else {
        if (iconWrap) {
            iconWrap.style.backgroundColor = '#ecfdf5';
            iconWrap.style.color = '#059669';
        }
        if (iconSuccess) iconSuccess.style.display = 'block';
        if (iconError) iconError.style.display = 'none';
        if (cartLink) cartLink.style.display = 'inline-flex';
        if (progress) progress.style.backgroundColor = '#10b981';
    }

    if (progress) {
        progress.style.transition = 'none';
        progress.style.transform = 'scaleX(1)';
        void progress.offsetWidth;
        progress.style.transition = 'transform 3.2s linear';
        progress.style.transform = 'scaleX(0)';
    }

    toast.style.transform = 'translateY(0) scale(1)';
    toast.style.opacity = '1';
    toast.style.pointerEvents = 'auto';

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        window.hideToast();
    }, 3200);
};

window.dismissFlashAlert = function (elementId) {
    const el = document.getElementById(elementId);
    if (!el || el.dataset.dismissed === 'true') return;
    el.dataset.dismissed = 'true';

    if (flashTimers[elementId]) {
        clearTimeout(flashTimers[elementId]);
    }

    el.style.opacity = '0';
    el.style.transform = 'translateY(-0.5rem)';

    setTimeout(() => {
        el.remove();
    }, 300);
};

window.updateCartBadge = function (newCount, persist = true) {
    const countNum = Math.max(0, Number(newCount ?? 0));

    if (persist) {
        try {
            sessionStorage.setItem(getCartStorageKey(), String(countNum));
        } catch (e) { }
    }

    ['cartCountBadge', 'mobileCartCountBadge', 'drawerCartCountBadge'].forEach((id) => {
        const badge = document.getElementById(id);
        if (!badge) return;
        badge.textContent = String(countNum);
        if (countNum <= 0) {
            badge.classList.add('hidden');
            badge.style.display = 'none';
        } else {
            badge.classList.remove('hidden');
            badge.style.display = 'inline-flex';
        }
    });
};

function syncBadgeFromServerOrStorage() {
    const rawServerCount = document.body?.dataset.initialCartCount ?? '0';
    const serverCount = parseInt(rawServerCount, 10) || 0;
    window.updateCartBadge(serverCount, true);
}

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        const storedCount = window.getStoredCartBadgeCount();
        if (storedCount !== null) {
            window.updateCartBadge(storedCount, false);
        }
    } else {
        syncBadgeFromServerOrStorage();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    syncBadgeFromServerOrStorage();

    [
        { id: 'flashSuccessAlert', progressId: 'flashSuccessProgress' },
        { id: 'flashErrorAlert', progressId: 'flashErrorProgress' },
    ].forEach(({ id, progressId }) => {
        const alertEl = document.getElementById(id);
        if (!alertEl) return;

        const progressEl = document.getElementById(progressId);
        if (progressEl) {
            progressEl.style.transition = 'none';
            progressEl.style.transformOrigin = 'left center';
            progressEl.style.transform = 'scaleX(1)';
            void progressEl.offsetWidth;
            progressEl.style.transition = 'transform 3.5s linear';
            progressEl.style.transform = 'scaleX(0)';
        }

        flashTimers[id] = setTimeout(() => {
            window.dismissFlashAlert(id);
        }, 3500);
    });

    const menuBtn = document.getElementById('mobileMenuBtn');
    const drawer = document.getElementById('mobileNavDrawer');
    const iconOpen = document.getElementById('mobileMenuIconOpen');
    const iconClose = document.getElementById('mobileMenuIconClose');

    if (menuBtn && drawer) {
        menuBtn.addEventListener('click', () => {
            const isOpen = !drawer.classList.contains('hidden');
            drawer.classList.toggle('hidden', isOpen);
            menuBtn.setAttribute('aria-expanded', String(!isOpen));
            if (iconOpen) iconOpen.style.display = isOpen ? 'block' : 'none';
            if (iconClose) iconClose.style.display = isOpen ? 'none' : 'block';
        });
    }

    const profileBtn = document.getElementById('profileDropdownBtn');
    const profileMenu = document.getElementById('profileDropdownMenu');
    const profileWrap = document.getElementById('profileDropdownWrap');

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !profileMenu.classList.contains('hidden');
            profileMenu.classList.toggle('hidden', isOpen);
            profileBtn.setAttribute('aria-expanded', String(!isOpen));
        });

        document.addEventListener('click', (e) => {
            if (profileWrap && !profileWrap.contains(e.target)) {
                profileMenu.classList.add('hidden');
                profileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
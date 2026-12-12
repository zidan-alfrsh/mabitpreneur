document.addEventListener('DOMContentLoaded', () => {
    const pageEl = document.querySelector('.pdp-page');
    if (!pageEl) return;

    const qtyInput = document.getElementById('qtyInput');
    const qtyMinusBtn = document.getElementById('qtyMinusBtn');
    const qtyPlusBtn = document.getElementById('qtyPlusBtn');
    const pdpFormQty = document.getElementById('pdpFormQty');
    const maxStock = parseInt(pageEl.dataset.maxStock || '0', 10) || 0;
    const checkoutUrl = pageEl.dataset.checkoutUrl || '';

    function syncQty(val) {
        if (qtyInput) qtyInput.value = val;
        if (pdpFormQty) pdpFormQty.value = val;
    }

    if (qtyMinusBtn && qtyPlusBtn && qtyInput) {
        qtyMinusBtn.addEventListener('click', () => {
            const current = parseInt(qtyInput.value || '1', 10);
            if (current > 1) syncQty(current - 1);
        });

        qtyPlusBtn.addEventListener('click', () => {
            const current = parseInt(qtyInput.value || '1', 10);
            if (current < maxStock) syncQty(current + 1);
        });
    }

    document.querySelectorAll('.pdp-accordion-trigger').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.accordionTarget;
            const panel = document.getElementById(targetId);
            const icon = document.getElementById(targetId + 'Icon');
            if (!panel) return;
            const isOpen = panel.style.display === 'block';
            panel.style.display = isOpen ? 'none' : 'block';
            if (icon) icon.innerHTML = isOpen ? '&#9662;' : '&#9652;';
        });
    });

    const reviewSearchInput = document.getElementById('reviewSearchInput');
    if (reviewSearchInput) {
        reviewSearchInput.addEventListener('input', () => {
            const q = reviewSearchInput.value.trim().toLowerCase();
            document.querySelectorAll('.pdp-review-item').forEach((item) => {
                const hay = item.dataset.search || '';
                item.style.display = !q || hay.includes(q) ? 'block' : 'none';
            });
        });
    }

    const pdpCartForm = document.getElementById('pdpCartForm');

    function applyCartBadgeCount(data) {
        const nextCount = data?.cart_count ?? data?.count ?? data?.total_items;
        const addedQty = parseInt(pdpFormQty?.value || qtyInput?.value || '1', 10) || 1;

        if (nextCount !== undefined && nextCount !== null) {
            if (typeof window.updateCartBadge === 'function') {
                window.updateCartBadge(nextCount);
            } else {
                document.querySelectorAll('#cartCountBadge, #mobileCartCountBadge, #drawerCartCountBadge')
                    .forEach((b) => {
                        b.textContent = String(nextCount);
                        b.classList.remove('hidden');
                        b.style.display = 'inline-flex';
                    });
            }
            return;
        }

        const refBadge = document.getElementById('mobileCartCountBadge') || document.getElementById('cartCountBadge');
        const current = parseInt(refBadge?.textContent?.trim() || '0', 10) || 0;
        const fallbackCount = current + addedQty;

        if (typeof window.updateCartBadge === 'function') {
            window.updateCartBadge(fallbackCount);
        } else if (refBadge) {
            refBadge.textContent = String(fallbackCount);
            refBadge.classList.remove('hidden');
            refBadge.style.display = 'inline-flex';
        }
    }

    async function addToCartRequest() {
        if (!pdpCartForm) return null;
        const response = await fetch(pdpCartForm.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': pdpCartForm.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: new FormData(pdpCartForm),
        });

        const data = await response.json();

        if (!response.ok) {
            window.showToast && window.showToast(data.message || 'Gagal menambahkan produk.', true);
            return null;
        }

        applyCartBadgeCount(data);
        return data;
    }

    const pdpCartQuickBtn = document.getElementById('pdpCartQuickBtn');
    if (pdpCartQuickBtn) {
        pdpCartQuickBtn.addEventListener('click', async () => {
            const originalHTML = pdpCartQuickBtn.innerHTML;
            pdpCartQuickBtn.disabled = true;
            try {
                const data = await addToCartRequest();
                if (data) {
                    window.showToast && window.showToast(data.message || 'Ditambahkan ke keranjang.');
                }
            } catch (err) {
                window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
            } finally {
                pdpCartQuickBtn.disabled = false;
                pdpCartQuickBtn.innerHTML = originalHTML;
            }
        });
    }

    const pdpBuyNowBtn = document.getElementById('pdpBuyNowBtn');
    if (pdpBuyNowBtn) {
        pdpBuyNowBtn.addEventListener('click', async () => {
            const originalHTML = pdpBuyNowBtn.innerHTML;
            pdpBuyNowBtn.disabled = true;
            pdpBuyNowBtn.innerHTML =
                '<span style="font-size:0.78rem;font-weight:700;">Mengarahkan ke Checkout...</span>';
            try {
                const data = await addToCartRequest();
                if (data) {
                    window.location.href = data.redirect_url || checkoutUrl;
                    return;
                }
            } catch (err) {
                window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
            }
            pdpBuyNowBtn.disabled = false;
            pdpBuyNowBtn.innerHTML = originalHTML;
        });
    }

    const pdpBackBtn = document.getElementById('pdpBackBtn');
    if (pdpBackBtn) {
        pdpBackBtn.addEventListener('click', (e) => {
            if (window.history.length > 1) {
                e.preventDefault();
                window.history.back();
            }
        });
    }
});
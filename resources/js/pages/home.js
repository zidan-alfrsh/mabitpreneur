document.addEventListener('DOMContentLoaded', () => {
    const productGrid = document.getElementById('productGrid');
    const categoryPills = document.querySelectorAll('.category-pill');
    const categorySelectMobile = document.getElementById('categorySelectMobile');
    const productCards = document.querySelectorAll('.product-card');
    const searchInput = document.getElementById('catalogSearchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const emptyFilterState = document.getElementById('emptyFilterState');
    const resetFilterBtn = document.getElementById('resetFilterBtn');

    if (!productGrid && !searchInput && categoryPills.length === 0) {
        return;
    }

    let selectedCategory = 'all';

    // Custom Dropdown Kategori (Mobile)
    const mobileCatWrap = document.getElementById('categoryDropdownMobileWrap');
    const mobileCatBtn = document.getElementById('categoryDropdownMobileBtn');
    const mobileCatMenu = document.getElementById('categoryDropdownMobileMenu');
    const mobileCatLabel = document.getElementById('categoryDropdownMobileLabel');
    const mobileCatChevron = document.getElementById('categoryDropdownMobileChevron');
    const mobileCatOptions = mobileCatMenu ? Array.from(mobileCatMenu.querySelectorAll('.mp-cat-option')) : [];

    function setMobileCatMenuOpen(open) {
        if (!mobileCatMenu || !mobileCatBtn) return;
        mobileCatMenu.classList.toggle('is-open', open);
        mobileCatBtn.setAttribute('aria-expanded', String(open));
        if (mobileCatChevron) {
            mobileCatChevron.classList.toggle('is-open', open);
        }
    }

    function syncMobileCategoryDropdown(val) {
        const matched = mobileCatOptions.find((opt) => opt.dataset.categoryValue === String(val));
        if (matched && mobileCatLabel) {
            mobileCatLabel.textContent = matched.dataset.categoryLabel || matched.textContent.trim();
        }

        mobileCatOptions.forEach((opt) => {
            const isSelected = opt.dataset.categoryValue === String(val);
            opt.classList.toggle('is-active', isSelected);
        });
    }

    function syncCategoryControls() {
        categoryPills.forEach((pill) => {
            const isActive = pill.dataset.category === selectedCategory;
            pill.classList.toggle('is-active', isActive);
        });

        if (categorySelectMobile && categorySelectMobile.value !== selectedCategory) {
            categorySelectMobile.value = selectedCategory;
        }

        syncMobileCategoryDropdown(selectedCategory);
    }

    function syncSearchClearButton() {
        if (!clearSearchBtn || !searchInput) return;
        const hasKeyword = searchInput.value.trim().length > 0;
        clearSearchBtn.classList.toggle('hidden', !hasKeyword);
        clearSearchBtn.classList.toggle('flex', hasKeyword);
    }

    function applyCatalogFilter() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        syncSearchClearButton();

        productCards.forEach((card) => {
            const matchCategory = selectedCategory === 'all' || card.dataset.category === selectedCategory;
            const matchKeyword = !keyword || (card.dataset.search || '').includes(keyword);

            if (matchCategory && matchKeyword) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyFilterState && productCards.length > 0) {
            const isEmpty = visibleCount === 0;
            emptyFilterState.classList.toggle('hidden', !isEmpty);
            emptyFilterState.classList.toggle('block', isEmpty);
        }
    }

    if (mobileCatBtn && mobileCatMenu) {
        mobileCatBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = mobileCatMenu.classList.contains('is-open');
            setMobileCatMenuOpen(!isOpen);
        });

        mobileCatOptions.forEach((opt) => {
            opt.addEventListener('click', (e) => {
                e.stopPropagation();
                const val = opt.dataset.categoryValue;
                selectedCategory = val;

                if (categorySelectMobile) {
                    categorySelectMobile.value = val;
                }

                syncCategoryControls();
                applyCatalogFilter();
                setMobileCatMenuOpen(false);
            });
        });

        document.addEventListener('click', (e) => {
            if (mobileCatWrap && !mobileCatWrap.contains(e.target)) {
                setMobileCatMenuOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setMobileCatMenuOpen(false);
            }
        });
    }

    categoryPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            selectedCategory = pill.dataset.category;
            syncCategoryControls();
            applyCatalogFilter();
        });
    });

    if (categorySelectMobile) {
        categorySelectMobile.addEventListener('change', () => {
            selectedCategory = categorySelectMobile.value;
            syncCategoryControls();
            applyCatalogFilter();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyCatalogFilter);
    }

    if (clearSearchBtn && searchInput) {
        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.focus();
            applyCatalogFilter();
        });
    }

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', () => {
            selectedCategory = 'all';
            if (searchInput) searchInput.value = '';
            syncCategoryControls();
            applyCatalogFilter();
        });
    }

    // Tambah ke Keranjang via AJAX (Tanpa Scroll ke Atas)
    document.querySelectorAll('.add-to-cart-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            if (!button) return;

            const originalHtml = button.innerHTML;
            button.disabled = true;
            button.innerHTML =
                '<span class="text-xs font-bold leading-none">…</span>';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                    },
                    body: new FormData(form),
                });

                const data = await response.json();

                if (!response.ok) {
                    window.showToast && window.showToast(data.message ||
                        'Gagal menambahkan produk.', true);
                    return;
                }

                const nextCount = data.cart_count ?? data.count ?? data.total_items;
                if (nextCount !== undefined && typeof window.updateCartBadge === 'function') {
                    window.updateCartBadge(nextCount);
                } else if (typeof window.updateCartBadge === 'function') {
                    const badge = document.getElementById('mobileCartCountBadge') || document
                        .getElementById('cartCountBadge');
                    const current = parseInt(badge?.textContent?.trim() || '0', 10) || 0;
                    window.updateCartBadge(current + 1);
                }

                window.showToast && window.showToast(data.message);
            } catch (error) {
                window.showToast && window.showToast(
                    'Terjadi kesalahan koneksi. Silakan coba lagi.', true);
            } finally {
                button.disabled = false;
                button.innerHTML = originalHtml;
            }
        });
    });
});
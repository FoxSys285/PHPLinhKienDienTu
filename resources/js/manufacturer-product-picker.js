export function initializeManufacturerProductPicker() {
    const searchInput = document.querySelector('[data-manufacturer-product-search]');
    const productList = document.querySelector('[data-manufacturer-product-list]');

    if (!searchInput || !productList) {
        return;
    }

    const options = [...productList.querySelectorAll('[data-manufacturer-product-option]')];
    const emptyState = productList.querySelector('[data-manufacturer-products-empty]');

    const filterProducts = () => {
        const term = searchInput.value.trim().toLocaleLowerCase();
        let visibleCount = 0;

        options.forEach((option) => {
            const isVisible = option.dataset.searchText.toLocaleLowerCase().includes(term);
            option.hidden = !isVisible;
            visibleCount += Number(isVisible);
        });

        if (emptyState) {
            emptyState.hidden = visibleCount > 0 || options.length === 0;
        }
    };

    searchInput.addEventListener('input', filterProducts);
    filterProducts();
}

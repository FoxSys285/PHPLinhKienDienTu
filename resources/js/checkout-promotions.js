export function initializeCheckoutPromotions() {
    const promotions = document.querySelector('[data-checkout-promotions]');
    const dialog = document.querySelector('[data-promotion-picker]');

    if (!promotions || !dialog) {
        return;
    }

    const input = promotions.querySelector('[name="coupon_code"]');
    const selectedLabel = promotions.querySelector('[data-selected-coupon]');
    const summary = promotions.querySelector('[data-promotion-summary]');
    const status = promotions.querySelector('[data-coupon-status]');
    const error = dialog.querySelector('[data-promotion-picker-error]');
    const options = dialog.querySelector('[data-promotion-options]');
    const loading = dialog.querySelector('[data-promotion-picker-loading]');
    const retryButton = dialog.querySelector('[data-promotion-picker-retry]');
    const openButtons = [...promotions.querySelectorAll('[data-open-promotion-picker]')];
    const submitButton = promotions.closest('form').querySelector('[data-checkout-submit]');
    let loadingController;
    let isApplying = false;
    let previousOverflow;
    let lastOpener;

    const showError = message => {
        error.textContent = message;
        error.hidden = false;
    };

    const updateSelection = () => {
        dialog.querySelectorAll('[data-select-coupon]').forEach(button => {
            const isSelected = button.dataset.selectCoupon !== '' && button.dataset.selectCoupon === input.value;
            button.disabled = isApplying || isSelected;

            if (button.dataset.selectCoupon !== '') {
                button.textContent = isSelected ? 'Đang áp dụng' : 'Áp dụng ưu đãi';
            }
        });
    };

    const loadOffers = async () => {
        loadingController?.abort();
        const controller = new AbortController();
        loadingController = controller;
        error.hidden = true;
        retryButton.hidden = true;
        loading.hidden = false;
        options.replaceChildren();
        options.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(dialog.dataset.offersUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error('Could not load promotions');
            }

            const data = await response.json();

            if (typeof data.html !== 'string') {
                throw new Error('Invalid promotion list');
            }

            if (!controller.signal.aborted) {
                options.innerHTML = data.html;
                updateSelection();
            }
        } catch (exception) {
            if (exception.name !== 'AbortError') {
                showError('Không tải được ưu đãi. Vui lòng thử lại.');
                retryButton.hidden = false;
            }
        } finally {
            if (loadingController === controller) {
                loading.hidden = true;
                options.removeAttribute('aria-busy');
            }
        }
    };

    openButtons.forEach(button => button.addEventListener('click', () => {
        if (dialog.open || isApplying) {
            return;
        }

        lastOpener = button;
        previousOverflow ??= document.documentElement.style.overflow;
        document.documentElement.style.overflow = 'hidden';
        dialog.showModal();
        loadOffers();
    }));

    dialog.querySelector('[data-close-promotion-picker]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        if (dialog.open) {
            return;
        }

        loadingController?.abort();
        document.documentElement.style.overflow = previousOverflow ?? '';
        previousOverflow = undefined;
        lastOpener?.focus({ preventScroll: true });
    });
    dialog.addEventListener('click', event => {
        if (event.target !== dialog) {
            return;
        }

        const bounds = dialog.getBoundingClientRect();

        if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
            dialog.close();
        }
    });
    retryButton.addEventListener('click', loadOffers);

    dialog.addEventListener('click', async event => {
        const button = event.target.closest('[data-select-coupon]');

        if (!button || button.disabled || isApplying) {
            return;
        }

        const code = button.dataset.selectCoupon;
        const submitWasDisabled = submitButton.disabled;
        isApplying = true;
        updateSelection();
        openButtons.forEach(opener => { opener.disabled = true; });
        submitButton.disabled = true;
        button.textContent = 'Đang kiểm tra…';
        error.hidden = true;

        try {
            const response = await fetch(promotions.dataset.previewUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ coupon_code: code }),
            });
            const data = await response.json();

            if (!response.ok) {
                showError(data.errors?.coupon_code?.[0] || 'Chưa thể áp dụng ưu đãi. Vui lòng thử lại.');
                return;
            }

            if (typeof data.html !== 'string') {
                throw new Error('Invalid promotion quote');
            }

            input.value = data.coupon_code ?? '';
            selectedLabel.textContent = data.coupon_code ?? 'Xem ưu đãi hiện có';
            summary.innerHTML = data.html;
            status.textContent = data.coupon_code
                ? `Đang áp dụng ${data.coupon_code}${code && code !== data.coupon_code ? ' cho tổng thanh toán tốt nhất' : ''}.`
                : 'Chưa có ưu đãi giúp giảm tổng thanh toán cho giỏ hàng này.';
            dialog.close();
        } catch {
            showError('Không thể áp dụng ưu đãi. Vui lòng thử lại.');
        } finally {
            isApplying = false;
            updateSelection();
            openButtons.forEach(opener => { opener.disabled = false; });
            submitButton.disabled = submitWasDisabled;

            if (!dialog.open) {
                lastOpener?.focus({ preventScroll: true });
            }

            if (code === '') {
                button.textContent = 'Tự chọn ưu đãi tốt nhất';
            }
        }
    });
}

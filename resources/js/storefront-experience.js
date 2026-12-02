export function initializeStorefrontExperience() {
    const storefront = document.querySelector('body.storefront');

    if (!storefront) {
        return;
    }

    storefront.querySelectorAll('main input[type="password"]').forEach((input, index) => {
        const wrapper = document.createElement('span');
        wrapper.className = 'store-password-control';
        input.id ||= `store-password-${index}`;
        input.before(wrapper);
        wrapper.append(input);

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'store-password-toggle';
        toggle.setAttribute('aria-label', 'Hiện mật khẩu');
        toggle.setAttribute('aria-controls', input.id);
        toggle.setAttribute('aria-pressed', 'false');
        toggle.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
        toggle.addEventListener('click', () => {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(visible));
            toggle.setAttribute('aria-label', visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        });
        wrapper.append(toggle);
    });

    const sortDropdowns = [];

    storefront.querySelectorAll('.catalog-sort-form select').forEach((select) => {
        const dropdown = document.createElement('details');
        dropdown.className = 'catalog-sort-dropdown';
        const trigger = document.createElement('summary');
        const selectedLabel = document.createElement('span');
        const menu = document.createElement('div');
        menu.className = 'catalog-sort-menu';
        menu.setAttribute('role', 'group');
        menu.setAttribute('aria-label', 'Sắp xếp sản phẩm');
        const buttons = [];

        const updateSelection = () => {
            selectedLabel.textContent = select.selectedOptions[0]?.textContent ?? 'Mặc định';
            trigger.setAttribute('aria-label', `Sắp xếp: ${selectedLabel.textContent}`);
            buttons.forEach(({ button, value }) => {
                button.setAttribute('aria-pressed', String(value === select.value));
            });
        };

        [...select.options].forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'catalog-sort-option';
            const label = document.createElement('span');
            label.textContent = option.textContent;
            const checkmark = document.createElement('span');
            checkmark.textContent = '✓';
            checkmark.setAttribute('aria-hidden', 'true');
            button.append(label, checkmark);
            button.disabled = option.disabled;
            button.addEventListener('click', () => {
                select.value = option.value;
                updateSelection();
                dropdown.open = false;
                select.dispatchEvent(new Event('change', { bubbles: true }));
            });
            buttons.push({ button, value: option.value });
            menu.append(button);
        });

        trigger.append(selectedLabel);
        const chevron = select.form.querySelector('.catalog-sort-chevron');

        if (chevron) {
            trigger.append(chevron);
        }

        dropdown.append(trigger, menu);
        select.after(dropdown);
        select.hidden = true;
        select.addEventListener('change', updateSelection);
        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && dropdown.open) {
                event.preventDefault();
                dropdown.open = false;
                trigger.focus();
            }

            if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
                event.preventDefault();
                dropdown.open = true;
                const availableButtons = buttons.map(item => item.button).filter(button => !button.disabled);
                const index = availableButtons.indexOf(document.activeElement);
                const next = index < 0 ? (event.key === 'ArrowDown' ? 0 : availableButtons.length - 1)
                    : (index + (event.key === 'ArrowDown' ? 1 : -1) + availableButtons.length) % availableButtons.length;
                availableButtons[next]?.focus();
            }
        });
        dropdown.addEventListener('focusout', (event) => {
            if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) {
                dropdown.open = false;
            }
        });
        sortDropdowns.push(dropdown);
        updateSelection();
    });

    document.addEventListener('click', (event) => {
        sortDropdowns.forEach((dropdown) => {
            if (dropdown.open && !dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });
    });

    storefront.querySelectorAll('[data-quantity-input]').forEach((input) => {
        const wrapper = document.createElement('span');
        wrapper.className = 'quantity-control';
        input.before(wrapper);
        wrapper.append(input);
        const controls = [];

        [-1, 1].forEach((direction) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = direction < 0 ? '−' : '+';
            button.setAttribute('aria-label', direction < 0 ? 'Giảm số lượng' : 'Tăng số lượng');
            button.addEventListener('click', () => {
                if (direction < 0) {
                    input.stepDown();
                } else {
                    input.stepUp();
                }

                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
            controls.push({ button, direction });

            if (direction < 0) {
                wrapper.prepend(button);
            } else {
                wrapper.append(button);
            }
        });

        const updateQuantityControls = () => {
            const quantity = Number(input.value);
            controls.forEach(({ button, direction }) => {
                button.disabled = input.disabled || (direction < 0
                    ? quantity <= Number(input.min || 0)
                    : Boolean(input.max) && quantity >= Number(input.max));
            });
        };

        input.addEventListener('input', updateQuantityControls);
        updateQuantityControls();
    });

    storefront.querySelectorAll('[data-field-error]').forEach((error, index) => {
        const label = error.closest('label');
        const input = label?.querySelector('input, select, textarea');

        if (!input) {
            return;
        }

        error.id ||= `store-field-error-${index}`;
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
    });

    const navigationDetails = storefront.querySelector('.site-navigation details');
    document.addEventListener('click', (event) => {
        if (navigationDetails?.open && !navigationDetails.contains(event.target)) {
            navigationDetails.open = false;
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigationDetails?.open) {
            navigationDetails.open = false;
            navigationDetails.querySelector('summary')?.focus();
        }
    });
}

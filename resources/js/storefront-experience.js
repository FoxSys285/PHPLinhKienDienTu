export function initializeStorefrontExperience() {
    const storefront = document.querySelector('body.storefront');

    if (!storefront) {
        return;
    }

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (finePointer.matches) {
        const cursor = document.createElement('div');
        cursor.className = 'space-cursor';
        cursor.setAttribute('aria-hidden', 'true');
        cursor.innerHTML = `
            <span class="space-cursor-ship">
                <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <path d="M24 3c5.2 7 7.8 13.8 7.8 20.5 0 7.1-3.3 13.8-7.8 18.5-4.5-4.7-7.8-11.4-7.8-18.5C16.2 16.8 18.8 10 24 3Z" fill="#f8fbff"/>
                    <path d="M16.5 24.5 7 30l1.8-9.2 8-2.3m14.7 5.9L41 30l-1.8-9.2-8-2.3" fill="#9bd6ff"/>
                    <path d="M18.8 31.2 15 38l9-3.2 9 3.2-3.8-6.8" fill="#3186ff"/>
                    <circle cx="24" cy="20" r="5" fill="#10283e" stroke="#77ddff" stroke-width="1"/>
                    <circle cx="22.2" cy="19.4" r=".9" fill="#f8fbff"/>
                    <circle cx="25.8" cy="19.4" r=".9" fill="#f8fbff"/>
                    <path d="M22.3 21.5q1.7 1.7 3.4 0" stroke="#9bd6ff" stroke-width=".8" stroke-linecap="round"/>
                    <circle cx="19.8" cy="21.4" r="1" fill="#ff8998"/>
                    <circle cx="28.2" cy="21.4" r="1" fill="#ff8998"/>
                    <path class="space-cursor-flame" d="m20.8 41 3.2 6.2 3.2-6.2" fill="#ffb547"/>
                    <path class="space-cursor-flame-core" d="m22.7 40.8 1.3 6.5 1.3-6.5" fill="#fff1a6"/>
                </svg>
            </span>
        `;
        document.body.append(cursor);

        const trail = [];
        for (let index = 0; index < 7; index++) {
            const particle = document.createElement('span');
            particle.className = 'space-cursor-trail';
            particle.style.setProperty('--trail-index', String(index));
            document.body.append(particle);
            trail.push(particle);
        }

        let pointerX = window.innerWidth / 2;
        let pointerY = window.innerHeight / 2;
        let shipX = pointerX;
        let shipY = pointerY;
        let previousX = pointerX;
        let previousY = pointerY;
        let cursorVisible = false;
        let animationFrame = 0;
        const cursorAllowed = () => !document.hidden && finePointer.matches && !reducedMotion.matches && storefront.dataset.storeMotion !== 'reduced';

        const updateCursor = () => {
            animationFrame = 0;
            if (!cursorAllowed() || !cursorVisible) {
                return;
            }

            shipX += (pointerX - shipX) * 0.22;
            shipY += (pointerY - shipY) * 0.22;

            const velocityX = pointerX - previousX;
            const velocityY = pointerY - previousY;
            const angle = Math.atan2(velocityY, velocityX) * 180 / Math.PI + 90;
            const moving = Math.abs(velocityX) + Math.abs(velocityY) > 0.2;

            cursor.style.setProperty('--cursor-x', `${shipX}px`);
            cursor.style.setProperty('--cursor-y', `${shipY}px`);
            cursor.style.setProperty('--ship-angle', `${moving ? angle : 0}deg`);

            let lagX = shipX;
            let lagY = shipY;
            trail.forEach((particle, index) => {
                const targetX = index === 0 ? shipX : lagX;
                const targetY = index === 0 ? shipY : lagY;
                const offset = (index + 1) * 2.4;
                particle.style.setProperty('--trail-x', `${targetX - velocityX * offset}px`);
                particle.style.setProperty('--trail-y', `${targetY - velocityY * offset}px`);
                lagX += (targetX - lagX) * 0.28;
                lagY += (targetY - lagY) * 0.28;
            });

            previousX = pointerX;
            previousY = pointerY;
            if (Math.abs(pointerX - shipX) + Math.abs(pointerY - shipY) > 0.2 || moving) {
                animationFrame = window.requestAnimationFrame(updateCursor);
            }
        };

        document.addEventListener('pointermove', (event) => {
            if (!cursorAllowed() || event.pointerType !== 'mouse') {
                return;
            }

            pointerX = event.clientX;
            pointerY = event.clientY;

            if (!cursorVisible) {
                cursorVisible = true;
                cursor.classList.add('is-visible');
                trail.forEach((particle) => particle.classList.add('is-visible'));
            }

            const interactive = event.target.closest('a, button, summary, [role="button"], [role="option"], label');
            cursor.classList.toggle('is-hovering', Boolean(interactive));
            if (!animationFrame) {
                animationFrame = window.requestAnimationFrame(updateCursor);
            }
        }, { passive: true });

        document.addEventListener('pointerdown', () => cursor.classList.add('is-pressed'));
        document.addEventListener('pointerup', () => cursor.classList.remove('is-pressed'));
        document.documentElement.addEventListener('mouseleave', () => {
            cursorVisible = false;
            cursor.classList.remove('is-visible');
            trail.forEach((particle) => particle.classList.remove('is-visible'));
            window.cancelAnimationFrame(animationFrame);
            animationFrame = 0;
        });

        const updateCursorAvailability = () => {
            window.cancelAnimationFrame(animationFrame);
            animationFrame = 0;
            storefront.classList.toggle('space-cursor-enabled', cursorAllowed());
            if (cursorAllowed() && cursorVisible) {
                animationFrame = window.requestAnimationFrame(updateCursor);
            }
        };

        document.addEventListener('visibilitychange', updateCursorAvailability);
        document.addEventListener('storefront:motion-change', updateCursorAvailability);
        finePointer.addEventListener('change', updateCursorAvailability);
        reducedMotion.addEventListener('change', updateCursorAvailability);
        updateCursorAvailability();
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

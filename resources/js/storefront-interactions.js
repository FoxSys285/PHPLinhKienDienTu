export function initializeStorefrontInteractions() {
    const storefront = document.querySelector('body.storefront');

    if (!storefront) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const activeAnimations = new Set();

    const allowsMotion = () => !reducedMotion.matches;
    const animate = (element, keyframes, options) => {
        if (!allowsMotion() || !element?.animate) {
            return;
        }

        const animation = element.animate(keyframes, options);
        activeAnimations.add(animation);
        animation.finished.catch(() => {}).finally(() => activeAnimations.delete(animation));
        return animation;
    };

    const updateMotion = () => {
        const paused = !allowsMotion();
        storefront.dataset.storeMotion = paused ? 'reduced' : 'full';

        if (paused) {
            activeAnimations.forEach(animation => animation.cancel());
        }

        document.dispatchEvent(new CustomEvent('storefront:motion-change', { detail: { paused } }));
    };

    reducedMotion.addEventListener('change', updateMotion);
    updateMotion();

    const progress = storefront.querySelector('[data-scroll-progress]');
    const backToTop = storefront.querySelector('[data-back-to-top]');
    let scrollFrame = 0;
    const updateScroll = () => {
        scrollFrame = 0;
        const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
        progress?.style.setProperty('--scroll-progress', String(scrollableHeight > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollableHeight)) : 0));
        backToTop.hidden = window.scrollY < Math.min(500, window.innerHeight * 0.65);
    };
    const scheduleScroll = () => {
        if (!scrollFrame) {
            scrollFrame = window.requestAnimationFrame(updateScroll);
        }
    };
    window.addEventListener('scroll', scheduleScroll, { passive: true });
    window.addEventListener('resize', scheduleScroll, { passive: true });
    window.addEventListener('pageshow', scheduleScroll);
    backToTop?.addEventListener('click', () => {
        storefront.querySelector('#store-content')?.focus({ preventScroll: true });
        window.scrollTo({ top: 0, behavior: allowsMotion() ? 'smooth' : 'instant' });
    });
    updateScroll();

    initializeMegaMenu(storefront, finePointer);
    initializeProductMotion(storefront, allowsMotion, finePointer, animate);
    initializeScrollReveals(storefront, allowsMotion, animate);
    initializeHeroParticles(storefront, allowsMotion, finePointer);
    initializeCartFeedback(storefront, allowsMotion, finePointer, animate);
}

function initializeMegaMenu(storefront, finePointer) {
    storefront.querySelectorAll('[data-mega-menu]').forEach((menu) => {
        const trigger = menu.querySelector('summary');
        let openTimer;
        let closeTimer;
        const clearTimers = () => {
            window.clearTimeout(openTimer);
            window.clearTimeout(closeTimer);
        };

        menu.addEventListener('pointerenter', (event) => {
            if (!finePointer.matches || event.pointerType !== 'mouse') {
                return;
            }

            clearTimers();
            openTimer = window.setTimeout(() => { menu.open = true; }, 140);
        });
        menu.addEventListener('pointerleave', () => {
            clearTimers();
            closeTimer = window.setTimeout(() => {
                if (!menu.contains(document.activeElement)) {
                    menu.open = false;
                }
            }, 180);
        });
        trigger.addEventListener('click', clearTimers);
        menu.addEventListener('toggle', () => {
            trigger.setAttribute('aria-expanded', String(menu.open));

            if (menu.open) {
                const flyout = storefront.querySelector('[data-category-flyout]');
                if (flyout) {
                    flyout.open = false;
                }
            }
        });
        menu.addEventListener('focusout', (event) => {
            if (!menu.contains(event.relatedTarget)) {
                clearTimers();
                menu.open = false;
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                clearTimers();

                if (menu.open) {
                    menu.open = false;
                    trigger.focus();
                }
            }
        });
        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target)) {
                clearTimers();
                menu.open = false;
            }
        });
        window.matchMedia('(min-width: 768px)').addEventListener('change', () => {
            clearTimers();
            menu.open = false;
        });
    });
}

function initializeProductMotion(storefront, allowsMotion, finePointer, animate) {
    let resetActiveTilt = () => {};
    window.addEventListener('scroll', () => resetActiveTilt(), { passive: true });
    document.addEventListener('storefront:motion-change', () => resetActiveTilt());

    storefront.querySelectorAll('[data-product-card]').forEach((card) => {
        const image = card.querySelector('[data-product-image]');
        const frame = image?.parentElement;

        if (frame) {
            frame.classList.add('store-image-frame');
            const reveal = document.createElement('div');
            reveal.className = 'store-image-reveal';
            reveal.setAttribute('aria-hidden', 'true');
            reveal.textContent = 'Xem chi tiết ↗';
            frame.append(reveal);
        }

        card.dataset.storeTilt = '';
        let bounds;
        let tiltFrame = 0;
        const resetTilt = () => {
            window.cancelAnimationFrame(tiltFrame);
            tiltFrame = 0;
            bounds = null;
            card.style.removeProperty('--tilt-x');
            card.style.removeProperty('--tilt-y');
        };
        card.addEventListener('pointerenter', (event) => {
            if (allowsMotion() && finePointer.matches && event.pointerType === 'mouse') {
                resetActiveTilt();
                resetActiveTilt = resetTilt;
                bounds = card.getBoundingClientRect();
            }
        });
        card.addEventListener('pointermove', (event) => {
            if (!bounds || !allowsMotion() || !finePointer.matches || tiltFrame) {
                return;
            }

            const x = Math.max(-0.5, Math.min(0.5, (event.clientX - bounds.left) / bounds.width - 0.5));
            const y = Math.max(-0.5, Math.min(0.5, (event.clientY - bounds.top) / bounds.height - 0.5));
            tiltFrame = window.requestAnimationFrame(() => {
                card.style.setProperty('--tilt-x', `${-y * 5}deg`);
                card.style.setProperty('--tilt-y', `${x * 5}deg`);
                tiltFrame = 0;
            });
        }, { passive: true });
        card.addEventListener('pointerleave', resetTilt);
        card.addEventListener('pointercancel', resetTilt);
    });

    const imagePanel = storefront.querySelector('.product-image-panel');
    const detailImage = imagePanel?.querySelector('[data-product-image]');
    if (detailImage) {
        imagePanel.classList.add('store-image-zoom');
        let bounds;
        let imageFrame = 0;
        const resetZoom = () => {
            window.cancelAnimationFrame(imageFrame);
            imageFrame = 0;
            bounds = null;
            detailImage.style.removeProperty('transform-origin');
        };
        imagePanel.addEventListener('pointerenter', () => { bounds = imagePanel.getBoundingClientRect(); });
        imagePanel.addEventListener('pointermove', (event) => {
            if (!bounds || !allowsMotion() || !finePointer.matches || imageFrame) {
                return;
            }

            const x = (event.clientX - bounds.left) / bounds.width * 100;
            const y = (event.clientY - bounds.top) / bounds.height * 100;
            imageFrame = window.requestAnimationFrame(() => {
                detailImage.style.transformOrigin = `${x}% ${y}%`;
                imageFrame = 0;
            });
        }, { passive: true });
        imagePanel.addEventListener('pointerleave', resetZoom);
        document.addEventListener('storefront:motion-change', resetZoom);
    }

    storefront.querySelectorAll('[data-product-favorite-toggle]').forEach((button) => {
        new MutationObserver(() => {
            if (button.getAttribute('aria-pressed') === 'true') {
                animate(button.querySelector('svg'), [{ transform: 'scale(1)' }, { transform: 'scale(1.22)' }, { transform: 'scale(1)' }], { duration: 300 });
            }
        }).observe(button, { attributes: true, attributeFilter: ['aria-pressed'] });
    });
}

function initializeScrollReveals(storefront, allowsMotion, animate) {
    if (!('IntersectionObserver' in window)) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            observer.unobserve(entry.target);
            if (allowsMotion()) {
                animate(entry.target, [
                    { opacity: 0.4, translate: '0 16px' },
                    { opacity: 1, translate: '0 0' },
                ], { duration: 480, easing: 'cubic-bezier(.2,.8,.2,1)' });
            }
        });
    }, { threshold: 0.06 });

    const targets = storefront.querySelectorAll('.home-information-section, .home-section > .store-section-heading, .home-category-tile, [data-product-card], .support-topic-card, .product-detail-card, .promotion-offer-card');
    targets.forEach((target) => {
        if (target.getBoundingClientRect().top >= window.innerHeight) {
            observer.observe(target);
        }
    });
}

function initializeHeroParticles(storefront, allowsMotion, finePointer) {
    const hero = storefront.querySelector('.home-promotion-hero');
    if (!hero || !finePointer.matches) {
        return;
    }

    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    if (!context) {
        return;
    }

    canvas.className = 'store-hero-particles';
    canvas.setAttribute('aria-hidden', 'true');
    hero.prepend(canvas);
    let width = 0;
    let height = 0;
    let bounds;
    let frame = 0;
    let visible = true;
    let pointer = null;
    const particles = Array.from({ length: 28 }, () => ({
        anchorX: Math.random(), anchorY: Math.random(), x: 0, y: 0, radius: 1 + Math.random() * 1.6,
    }));

    const draw = () => {
        frame = 0;
        if (!visible || document.hidden || !allowsMotion() || !finePointer.matches) {
            return;
        }

        context.clearRect(0, 0, width, height);
        if (pointer && !bounds) {
            bounds = hero.getBoundingClientRect();
        }
        let settling = false;
        particles.forEach((particle) => {
            let targetX = particle.anchorX * width;
            let targetY = particle.anchorY * height;
            if (pointer) {
                const dx = targetX - (pointer.x - bounds.left);
                const dy = targetY - (pointer.y - bounds.top);
                const distance = Math.hypot(dx, dy);
                const force = Math.max(0, 1 - distance / 150) * 30;
                targetX += dx / Math.max(distance, 1) * force;
                targetY += dy / Math.max(distance, 1) * force;
            }

            particle.x += (targetX - particle.x) * 0.12;
            particle.y += (targetY - particle.y) * 0.12;
            settling ||= Math.abs(targetX - particle.x) + Math.abs(targetY - particle.y) > 0.2;
            context.beginPath();
            context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
            context.fillStyle = 'rgba(27, 113, 221, 0.32)';
            context.fill();
        });

        if (settling) {
            frame = window.requestAnimationFrame(draw);
        }
    };
    const scheduleDraw = () => {
        if (!frame) {
            frame = window.requestAnimationFrame(draw);
        }
    };
    const resize = () => {
        bounds = null;
        width = hero.clientWidth;
        height = hero.clientHeight;
        const ratio = Math.min(window.devicePixelRatio || 1, 1.5);
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        particles.forEach((particle) => {
            particle.x = particle.anchorX * width;
            particle.y = particle.anchorY * height;
        });
        scheduleDraw();
    };
    hero.addEventListener('pointerenter', () => { bounds = hero.getBoundingClientRect(); });
    hero.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') {
            return;
        }

        pointer = { x: event.clientX, y: event.clientY };
        scheduleDraw();
    }, { passive: true });
    hero.addEventListener('pointerleave', () => { pointer = null; scheduleDraw(); });
    window.addEventListener('scroll', () => { bounds = null; pointer = null; scheduleDraw(); }, { passive: true });
    document.addEventListener('visibilitychange', scheduleDraw);
    document.addEventListener('storefront:motion-change', scheduleDraw);
    finePointer.addEventListener('change', scheduleDraw);
    if ('ResizeObserver' in window) {
        new ResizeObserver(resize).observe(hero);
    } else {
        window.addEventListener('resize', resize);
    }
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; scheduleDraw(); }).observe(hero);
    }
    resize();
}

function initializeCartFeedback(storefront, allowsMotion, finePointer, animate) {
    const notice = storefront.querySelector('[data-cart-notice]');
    const live = storefront.querySelector('[data-store-live]');
    let lastButton;
    let cartQueue = Promise.resolve();

    storefront.querySelector('[data-cart-notice-close]')?.addEventListener('click', () => {
        notice.hidden = true;
        lastButton?.focus({ preventScroll: true });
    });

    const updateCartProductCount = (count) => {
        storefront.querySelectorAll('[data-cart-count]').forEach((badge) => {
            badge.textContent = String(count);
            if (badge.hasAttribute('data-cart-badge')) {
                badge.hidden = count === 0;
            }
        });
        storefront.querySelectorAll('[data-cart-link]').forEach((link) => {
            link.setAttribute('aria-label', `Giỏ hàng, ${count} sản phẩm`);
            animate(link.querySelector('svg'), [{ transform: 'rotate(0)' }, { transform: 'rotate(-12deg) scale(1.15)' }, { transform: 'rotate(0)' }], { duration: 380 });
        });
    };

    const flyToCart = (form) => {
        const image = (form.closest('[data-product-card], .moving-product') ?? storefront.querySelector('.product-image-panel'))?.querySelector('[data-product-image]');
        const target = storefront.querySelector('.site-cart-link');
        if (!allowsMotion() || !finePointer.matches || !image?.complete || !image.naturalWidth || !target || !image.animate) {
            return;
        }

        const start = image.getBoundingClientRect();
        const end = target.getBoundingClientRect();
        if (start.bottom < 0 || start.top > window.innerHeight || end.bottom < 0) {
            return;
        }

        const clone = document.createElement('img');
        clone.src = image.currentSrc || image.src;
        clone.alt = '';
        clone.className = 'store-cart-flight';
        clone.setAttribute('aria-hidden', 'true');
        clone.style.left = `${start.left + start.width / 2 - 32}px`;
        clone.style.top = `${start.top + start.height / 2 - 32}px`;
        storefront.append(clone);
        const dx = end.left + end.width / 2 - start.left - start.width / 2;
        const dy = end.top + end.height / 2 - start.top - start.height / 2;
        const animation = animate(clone, [
            { transform: 'translate(0, 0) scale(1)', opacity: 0.9 },
            { transform: `translate(${dx * 0.55}px, ${dy * 0.4 - 60}px) scale(.75)`, opacity: 0.85, offset: 0.5 },
            { transform: `translate(${dx}px, ${dy}px) scale(.2)`, opacity: 0 },
        ], { duration: 650, easing: 'cubic-bezier(.3,.6,.3,1)' });
        if (animation) {
            animation.finished.catch(() => {}).finally(() => clone.remove());
        } else {
            clone.remove();
        }
    };

    const cartStates = new WeakMap();
    storefront.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-cart-add]');
        if (!form) {
            return;
        }

        const button = form.querySelector('button[type="submit"], button:not([type])');
        if (!button) {
            return;
        }

        if (!cartStates.has(form)) {
            cartStates.set(form, { originalContent: [...button.childNodes], resetTimer: 0, pending: false });
        }
        const state = cartStates.get(form);
        const iconOnly = form.hasAttribute('data-cart-icon-only');
        event.preventDefault();
        if (state.pending || button.disabled) {
            return;
        }

        state.pending = true;
        window.clearTimeout(state.resetTimer);
        notice.hidden = true;
        live.textContent = '';
        button.classList.remove('is-cart-success');
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        form.setAttribute('aria-busy', 'true');
        const spinner = document.createElement('span');
        spinner.className = 'store-button-spinner';
        spinner.setAttribute('aria-hidden', 'true');
        button.replaceChildren(...(iconOnly ? [spinner] : [spinner, document.createTextNode('Đang thêm…')]));
        form.querySelector('[data-cart-error]')?.remove();
        const payload = new FormData(form);

        cartQueue = cartQueue.then(async () => {
            let succeeded = false;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                    body: payload,
                    signal: AbortSignal.timeout(20000),
                });

                if (response.status === 419) {
                    throw new Error('Phiên làm việc đã hết hạn. Vui lòng tải lại trang trước khi thêm vào giỏ.');
                }

                if (response.status === 404) {
                    throw new Error('Sản phẩm hiện không còn khả dụng. Vui lòng chọn sản phẩm khác.');
                }

                if (!response.headers.get('content-type')?.includes('application/json')) {
                    throw new Error('Chưa xác nhận được kết quả. Vui lòng kiểm tra giỏ hàng trước khi thử lại.');
                }

                const result = await response.json();
                if (!response.ok) {
                    throw new Error(response.status === 422
                        ? Object.values(result.errors ?? {}).flat().join(' ') || 'Vui lòng kiểm tra lại số lượng.'
                        : 'Chưa xác nhận được kết quả. Vui lòng kiểm tra giỏ hàng trước khi thử lại.');
                }
                if (!Number.isInteger(result.cart_count) || result.cart_count < 0
                    || !Number.isInteger(result.cart_product_count) || result.cart_product_count < 0) {
                    throw new Error('Chưa xác nhận được kết quả. Vui lòng kiểm tra giỏ hàng trước khi thử lại.');
                }

                succeeded = true;
                updateCartProductCount(result.cart_product_count);
                flyToCart(form);
                button.classList.add('is-cart-success');
                button.replaceChildren(document.createTextNode(iconOnly ? '✓' : '✓ Đã thêm'));
                lastButton = button;
                const productName = form.dataset.productName || 'Sản phẩm';
                notice.querySelector('[data-cart-notice-message]').textContent = productName;
                notice.hidden = false;
                live.textContent = `${productName} đã được thêm vào giỏ. Giỏ hàng có ${result.cart_product_count} sản phẩm.`;
            } catch (error) {
                const feedback = document.createElement('p');
                feedback.dataset.cartError = '';
                feedback.className = 'store-cart-error';
                feedback.setAttribute('role', 'alert');
                feedback.textContent = error instanceof TypeError || ['TimeoutError', 'AbortError'].includes(error.name)
                    ? 'Kết nối bị gián đoạn. Vui lòng kiểm tra giỏ hàng trước khi thử lại để tránh thêm trùng.'
                    : error.message;
                form.append(feedback);
            } finally {
                state.pending = false;
                button.disabled = false;
                button.removeAttribute('aria-busy');
                form.removeAttribute('aria-busy');
                if (succeeded) {
                    state.resetTimer = window.setTimeout(() => {
                        button.classList.remove('is-cart-success');
                        button.replaceChildren(...state.originalContent);
                    }, 1800);
                } else {
                    button.replaceChildren(...state.originalContent);
                }
            }
        });
    });
}

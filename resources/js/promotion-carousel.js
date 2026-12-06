export function initializePromotionCarousels() {
    document.querySelectorAll('[data-promotion-carousel]').forEach((carousel) => {
        const slides = [...carousel.querySelectorAll('[data-promotion-slide]')];
        const controls = carousel.querySelector('[data-promotion-carousel-controls]');

        if (slides.length < 2 || !controls) {
            return;
        }

        const indicators = [...carousel.querySelectorAll('[data-promotion-indicator]')];
        const previousButton = carousel.querySelector('[data-promotion-previous]');
        const nextButton = carousel.querySelector('[data-promotion-next]');
        const status = carousel.querySelector('[data-promotion-carousel-status]');
        const promotionTitle = carousel.querySelector('[data-home-promotion-title]');
        const promotionDescription = carousel.querySelector('[data-home-promotion-description]');
        const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
        let activeIndex = 0;
        let rotationTimer;
        let isFocused = false;
        let isHovered = carousel.matches(':hover');
        let isOnscreen = true;
        let touchStart;

        controls.hidden = false;

        const clearRotation = () => {
            window.clearTimeout(rotationTimer);
        };

        const scheduleRotation = () => {
            clearRotation();

            if (!isFocused && !isHovered && isOnscreen && !document.hidden && !motionPreference.matches) {
                rotationTimer = window.setTimeout(() => showSlide(activeIndex + 1), 6000);
            }
        };

        const showSlide = (index, announce = false) => {
            const nextIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === nextIndex;
                slide.hidden = !isActive;
                slide.inert = !isActive;
                slide.setAttribute('aria-hidden', String(!isActive));
                slide.toggleAttribute('data-entering', isActive);
                indicators[slideIndex]?.setAttribute('aria-current', String(isActive));
            });

            activeIndex = nextIndex;

            if (promotionTitle) {
                promotionTitle.textContent = slides[activeIndex].dataset.promotionTitle ?? '';
            }

            if (promotionDescription) {
                promotionDescription.textContent = slides[activeIndex].dataset.promotionDescription ?? '';
            }

            if (announce && status) {
                status.textContent = slides[activeIndex].getAttribute('aria-label');
            }

            [-1, 1].forEach((offset) => {
                const image = slides[(activeIndex + offset + slides.length) % slides.length].querySelector('img');

                if (image) {
                    image.loading = 'eager';
                }
            });

            scheduleRotation();
        };

        previousButton?.addEventListener('click', () => showSlide(activeIndex - 1, true));
        nextButton?.addEventListener('click', () => showSlide(activeIndex + 1, true));
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => showSlide(index, true));
        });

        carousel.addEventListener('keydown', (event) => {
            if (event.target.closest('[data-promotion-carousel-controls]')) {
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    showSlide(activeIndex - 1, true);
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    showSlide(activeIndex + 1, true);
                }
            }
        });

        carousel.addEventListener('focusin', () => {
            isFocused = true;
            scheduleRotation();
        });
        carousel.addEventListener('focusout', (event) => {
            isFocused = Boolean(event.relatedTarget && carousel.contains(event.relatedTarget));
            scheduleRotation();
        });
        carousel.addEventListener('mouseenter', () => {
            isHovered = true;
            scheduleRotation();
        });
        carousel.addEventListener('mouseleave', () => {
            isHovered = false;
            scheduleRotation();
        });

        carousel.addEventListener('touchstart', (event) => {
            touchStart = event.touches.length === 1 ? { x: event.touches[0].clientX, y: event.touches[0].clientY } : undefined;
            clearRotation();
        }, { passive: true });
        carousel.addEventListener('touchend', (event) => {
            if (touchStart) {
                const distanceX = event.changedTouches[0].clientX - touchStart.x;
                const distanceY = event.changedTouches[0].clientY - touchStart.y;

                if (Math.abs(distanceX) > 50 && Math.abs(distanceX) > Math.abs(distanceY) * 1.5) {
                    showSlide(activeIndex + (distanceX < 0 ? 1 : -1), true);
                }
            }

            touchStart = undefined;
            scheduleRotation();
        }, { passive: true });
        carousel.addEventListener('touchcancel', () => {
            touchStart = undefined;
            scheduleRotation();
        }, { passive: true });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(([entry]) => {
                isOnscreen = entry.isIntersecting;
                scheduleRotation();
            });
            observer.observe(carousel);
        }

        motionPreference.addEventListener('change', scheduleRotation);
        document.addEventListener('visibilitychange', scheduleRotation);
        window.addEventListener('pagehide', clearRotation);
        window.addEventListener('pageshow', scheduleRotation);
        showSlide(0);
    });
}

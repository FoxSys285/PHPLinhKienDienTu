export function initializeMovingProducts() {
    document.querySelectorAll('[data-moving-products]').forEach((section) => {
        const viewport = section.querySelector('[data-marquee-viewport]');
        const track = section.querySelector('[data-marquee-track]');
        const group = section.querySelector('[data-marquee-group]');
        const progressIndicators = [...section.querySelectorAll('[data-marquee-indicator]')];

        if (!viewport || !track || !group || group.children.length < 2) {
            return;
        }

        let isOnscreen = true;
        let isTouching = false;
        let progressInterval = 0;

        const updateProgress = () => {
            window.clearInterval(progressInterval);
            progressInterval = 0;

            if (section.dataset.marqueePaused === 'true' || getComputedStyle(track).animationPlayState !== 'running') {
                return;
            }

            const updateIndicators = () => {
                if (getComputedStyle(track).animationPlayState !== 'running') {
                    window.clearInterval(progressInterval);
                    progressInterval = 0;
                    return;
                }

                const animation = track.getAnimations()[0];
                const duration = animation?.effect?.getTiming().duration;
                const currentTime = animation?.currentTime;

                if (typeof duration === 'number' && duration > 0 && typeof currentTime === 'number' && progressIndicators.length > 0) {
                    const activeIndex = Math.min(progressIndicators.length - 1, Math.floor((currentTime % duration) / duration * progressIndicators.length));

                    progressIndicators.forEach((indicator, index) => {
                        indicator.dataset.active = String(index === activeIndex);
                    });
                }
            };

            updateIndicators();

            if (getComputedStyle(track).animationPlayState === 'running') {
                progressInterval = window.setInterval(updateIndicators, 500);
            }
        };

        const updatePlayback = () => {
            section.dataset.marqueePaused = String(!isOnscreen || document.hidden || isTouching);
            updateProgress();
        };

        const updateTrack = () => {
            track.querySelectorAll('[data-marquee-clone]').forEach((clone) => clone.remove());
            const distance = group.getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap || '0');

            if (distance <= 0) {
                return;
            }

            const copies = Math.ceil(viewport.clientWidth / distance) + 1;

            for (let index = 0; index < copies; index++) {
                const clone = group.cloneNode(true);
                clone.removeAttribute('data-marquee-group');
                clone.dataset.marqueeClone = '';
                clone.setAttribute('aria-hidden', 'true');
                clone.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach((control) => control.tabIndex = -1);
                clone.querySelectorAll('img').forEach((image) => {
                    image.addEventListener('error', () => {
                        image.hidden = true;
                        image.nextElementSibling.hidden = false;
                    });
                });
                track.append(clone);
            }

            track.style.setProperty('--marquee-offset', '-' + distance + 'px');
            track.style.setProperty('--marquee-duration', Math.max(20, distance / 38) + 's');
            section.dataset.marqueeReady = 'true';
        };

        viewport.addEventListener('touchstart', () => {
            isTouching = true;
            updatePlayback();
        }, { passive: true });
        const stopTouching = () => {
            isTouching = false;
            updatePlayback();
        };
        viewport.addEventListener('touchend', stopTouching, { passive: true });
        viewport.addEventListener('touchcancel', stopTouching, { passive: true });
        viewport.addEventListener('pointerenter', updateProgress);
        viewport.addEventListener('pointerleave', updateProgress);
        viewport.addEventListener('focusin', updateProgress);
        viewport.addEventListener('focusout', () => window.requestAnimationFrame(updateProgress));
        document.addEventListener('visibilitychange', updatePlayback);

        if ('ResizeObserver' in window) {
            const resizeObserver = new ResizeObserver(updateTrack);
            resizeObserver.observe(viewport);
            resizeObserver.observe(group);
        } else {
            window.addEventListener('resize', updateTrack);
        }

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(([entry]) => {
                isOnscreen = entry.isIntersecting;
                updatePlayback();
            });
            observer.observe(section);
        }

        updateTrack();
        updatePlayback();
    });
}

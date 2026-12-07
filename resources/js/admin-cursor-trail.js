const particleColors = ['#54c7ec', '#56d6c5', '#8f79f4', '#e57bbb', '#edb84f', '#ffffff'];

export function initializeAdminCursorTrail() {
    const adminShell = document.body.classList.contains('admin-shell');

    if (!adminShell) {
        return;
    }

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!finePointer.matches || reducedMotion.matches) {
        return;
    }

    const canvas = document.createElement('canvas');
    canvas.className = 'admin-cursor-trail';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.append(canvas);

    const context = canvas.getContext('2d');

    if (!context) {
        canvas.remove();
        return;
    }

    const particles = [];
    let animationFrame = 0;
    let lastPointer = null;
    let lastFrameTime = 0;

    const resizeCanvas = () => {
        const pixelRatio = Math.min(window.devicePixelRatio || 1, 1.5);
        canvas.width = Math.round(window.innerWidth * pixelRatio);
        canvas.height = Math.round(window.innerHeight * pixelRatio);
        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
    };

    const addParticle = (x, y, direction, speed) => {
        const angle = direction + Math.PI + (Math.random() - 0.5) * 0.9;

        particles.push({
            x,
            y,
            velocityX: Math.cos(angle) * speed,
            velocityY: Math.sin(angle) * speed,
            size: 1.4 + Math.random() * 2.4,
            color: particleColors[Math.floor(Math.random() * particleColors.length)],
            shape: Math.random() > 0.44 ? 'circle' : 'sparkle',
            rotation: Math.random() * Math.PI,
            rotationSpeed: (Math.random() - 0.5) * 0.06,
            bornAt: performance.now(),
            lifetime: 560 + Math.random() * 520,
        });

        if (particles.length > 100) {
            particles.splice(0, particles.length - 100);
        }
    };

    const drawSparkle = (size) => {
        context.beginPath();
        context.moveTo(0, -size);
        context.quadraticCurveTo(size * 0.2, -size * 0.2, size, 0);
        context.quadraticCurveTo(size * 0.2, size * 0.2, 0, size);
        context.quadraticCurveTo(-size * 0.2, size * 0.2, -size, 0);
        context.quadraticCurveTo(-size * 0.2, -size * 0.2, 0, -size);
        context.fill();
    };

    const animate = (time) => {
        animationFrame = 0;
        const frameScale = lastFrameTime ? Math.min((time - lastFrameTime) / 16.67, 2.5) : 1;
        lastFrameTime = time;
        context.clearRect(0, 0, window.innerWidth, window.innerHeight);

        for (let index = particles.length - 1; index >= 0; index--) {
            const particle = particles[index];
            const progress = (time - particle.bornAt) / particle.lifetime;

            if (progress >= 1) {
                particles.splice(index, 1);
                continue;
            }

            particle.x += particle.velocityX * frameScale;
            particle.y += particle.velocityY * frameScale;
            particle.velocityX *= 0.985;
            particle.velocityY = particle.velocityY * 0.985 + 0.008 * frameScale;
            particle.rotation += particle.rotationSpeed * frameScale;

            context.save();
            context.translate(particle.x, particle.y);
            context.rotate(particle.rotation);
            context.globalAlpha = (1 - progress) ** 1.6;
            context.fillStyle = particle.color;
            context.shadowColor = particle.color;
            context.shadowBlur = particle.size * 3.5;

            if (particle.shape === 'sparkle') {
                drawSparkle(particle.size * 1.45);
            } else {
                context.beginPath();
                context.arc(0, 0, particle.size, 0, Math.PI * 2);
                context.fill();
            }

            context.restore();
        }

        if (particles.length > 0) {
            animationFrame = window.requestAnimationFrame(animate);
        } else {
            lastFrameTime = 0;
        }
    };

    const requestAnimation = () => {
        if (!animationFrame) {
            animationFrame = window.requestAnimationFrame(animate);
        }
    };

    document.addEventListener('pointermove', (event) => {
        if (document.hidden || !finePointer.matches || reducedMotion.matches || event.pointerType !== 'mouse') {
            return;
        }

        const currentPointer = { x: event.clientX, y: event.clientY };
        const deltaX = lastPointer ? currentPointer.x - lastPointer.x : 0;
        const deltaY = lastPointer ? currentPointer.y - lastPointer.y : 0;
        const distance = Math.hypot(deltaX, deltaY);
        lastPointer = currentPointer;

        if (distance < 1.5) {
            return;
        }

        const direction = Math.atan2(deltaY, deltaX);
        const particleCount = Math.min(2, Math.max(1, Math.ceil(distance / 18)));

        for (let index = 0; index < particleCount; index++) {
            const offset = Math.random() * 5;
            addParticle(
                currentPointer.x - Math.cos(direction) * offset,
                currentPointer.y - Math.sin(direction) * offset,
                direction,
                0.7 + Math.random() * 1.8,
            );
        }

        requestAnimation();
    }, { passive: true });

    document.documentElement.addEventListener('pointerleave', () => {
        lastPointer = null;
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            particles.length = 0;
            lastPointer = null;
            window.cancelAnimationFrame(animationFrame);
            animationFrame = 0;
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);
        }
    });

    finePointer.addEventListener('change', () => {
        if (!finePointer.matches) {
            particles.length = 0;
            window.cancelAnimationFrame(animationFrame);
            animationFrame = 0;
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);
        }
    });

    reducedMotion.addEventListener('change', () => {
        if (reducedMotion.matches) {
            particles.length = 0;
            window.cancelAnimationFrame(animationFrame);
            animationFrame = 0;
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);
        }
    });

    window.addEventListener('resize', resizeCanvas, { passive: true });
    resizeCanvas();
}

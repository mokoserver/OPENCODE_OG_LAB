(() => {
    'use strict';

    /*
     * Интерактивная печатная плата для hero.
     * Трассы с изломами под 90°, сигнальные импульсы и подсветка у курсора.
     */

    const canvas = document.getElementById('pcb-canvas');
    if (!canvas) {
        return;
    }

    const ctx = canvas.getContext('2d');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let width = 0;
    let height = 0;
    let traces = [];
    let pulses = [];
    let mouse = { x: -9999, y: -9999 };
    let running = false;
    let raf = 0;

    const rand = (min, max) => min + Math.random() * (max - min);
    const pick = (items) => items[Math.floor(Math.random() * items.length)];

    function buildTraces() {
        traces = [];
        pulses = [];

        const step = 26;
        const count = Math.max(34, Math.floor((width * height) / 26000));

        for (let i = 0; i < count; i++) {
            let x = Math.round(rand(0, width) / step) * step;
            let y = Math.round(rand(0, height) / step) * step;
            let horizontal = Math.random() > 0.5;
            const points = [{ x, y }];
            const segments = Math.floor(rand(2, 6));

            for (let j = 0; j < segments; j++) {
                const length = Math.round(rand(2, 7)) * step;
                const direction = Math.random() > 0.5 ? 1 : -1;

                if (horizontal) {
                    x += length * direction;
                } else {
                    y += length * direction;
                }

                x = Math.max(8, Math.min(width - 8, x));
                y = Math.max(8, Math.min(height - 8, y));
                points.push({ x, y });
                horizontal = !horizontal;
            }

            const pads = points.filter((_, index) => index === 0 || index % 2 === 0);
            const last = points[points.length - 1];
            if (last && !pads.includes(last)) {
                pads.push(last);
            }

            traces.push({ points, pads });

            if (Math.random() > 0.35 && points.length > 2) {
                pulses.push({
                    trace: traces.length - 1,
                    t: Math.random(),
                    speed: rand(0.0016, 0.0042),
                });
            }
        }
    }

    function pointOnTrace(points, t) {
        let total = 0;
        const lengths = [];

        for (let i = 1; i < points.length; i++) {
            const dx = points[i].x - points[i - 1].x;
            const dy = points[i].y - points[i - 1].y;
            const len = Math.hypot(dx, dy);
            lengths.push(len);
            total += len;
        }

        let target = t * total;

        for (let i = 0; i < lengths.length; i++) {
            if (target <= lengths[i] || i === lengths.length - 1) {
                const from = points[i];
                const to = points[i + 1];
                const ratio = lengths[i] > 0 ? target / lengths[i] : 0;
                return {
                    x: from.x + (to.x - from.x) * ratio,
                    y: from.y + (to.y - from.y) * ratio,
                };
            }
            target -= lengths[i];
        }

        return points[0];
    }

    function tracePath(points) {
        ctx.beginPath();
        points.forEach((point, index) => {
            if (index === 0) {
                ctx.moveTo(point.x, point.y);
            } else {
                ctx.lineTo(point.x, point.y);
            }
        });
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        traces.forEach((trace) => {
            const near = trace.pads.some(
                (pad) => Math.hypot(pad.x - mouse.x, pad.y - mouse.y) < 190
            );

            tracePath(trace.points);
            ctx.strokeStyle = near ? 'rgba(120, 195, 255, 0.55)' : 'rgba(78, 161, 255, 0.13)';
            ctx.lineWidth = near ? 2.2 : 1.4;
            ctx.stroke();

            trace.pads.forEach((pad) => {
                ctx.beginPath();
                ctx.arc(pad.x, pad.y, near ? 4.2 : 3.1, 0, Math.PI * 2);
                ctx.fillStyle = near ? '#9fd0ff' : 'rgba(120, 180, 255, 0.35)';
                ctx.fill();
            });
        });

        pulses.forEach((pulse) => {
            const trace = traces[pulse.trace];
            if (!trace) {
                return;
            }

            pulse.t += pulse.speed;
            if (pulse.t > 1) {
                pulse.t = 0;
            }

            const point = pointOnTrace(trace.points, pulse.t);
            ctx.beginPath();
            ctx.arc(point.x, point.y, 2.4, 0, Math.PI * 2);
            ctx.fillStyle = '#bfe1ff';
            ctx.shadowColor = 'rgba(78, 161, 255, 0.9)';
            ctx.shadowBlur = 8;
            ctx.fill();
            ctx.shadowBlur = 0;
        });

        // Световое пятно за курсором.
        if (mouse.x > -1000) {
            const glow = ctx.createRadialGradient(mouse.x, mouse.y, 0, mouse.x, mouse.y, 190);
            glow.addColorStop(0, 'rgba(78, 161, 255, 0.10)');
            glow.addColorStop(1, 'rgba(78, 161, 255, 0)');
            ctx.fillStyle = glow;
            ctx.fillRect(mouse.x - 190, mouse.y - 190, 380, 380);
        }
    }

    function frame() {
        if (!running) {
            return;
        }
        draw();
        raf = window.requestAnimationFrame(frame);
    }

    function resize() {
        const hero = canvas.parentElement;
        if (!hero) {
            return;
        }

        const rect = hero.getBoundingClientRect();
        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        width = Math.max(1, Math.floor(rect.width));
        height = Math.max(1, Math.floor(rect.height));

        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        buildTraces();

        if (!running) {
            draw();
        }
    }

    canvas.parentElement.addEventListener('mousemove', (event) => {
        const rect = canvas.getBoundingClientRect();
        mouse.x = event.clientX - rect.left;
        mouse.y = event.clientY - rect.top;
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
        mouse.x = -9999;
        mouse.y = -9999;
    });

    canvas.parentElement.addEventListener('touchmove', (event) => {
        const touch = event.touches[0];
        if (!touch) {
            return;
        }
        const rect = canvas.getBoundingClientRect();
        mouse.x = touch.clientX - rect.left;
        mouse.y = touch.clientY - rect.top;
    }, { passive: true });

    let resizeTimer = 0;
    window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(resize, 160);
    });

    resize();

    if (reduced) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && !running) {
                    running = true;
                    raf = window.requestAnimationFrame(frame);
                } else if (!entry.isIntersecting && running) {
                    running = false;
                    window.cancelAnimationFrame(raf);
                }
            });
        },
        { threshold: 0.02 }
    );

    observer.observe(canvas);
})();

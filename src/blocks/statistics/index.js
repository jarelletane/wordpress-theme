import './index.css';

(() => {
    const easeOutCubic = t => 1 - Math.pow(1 - t, 3);

    // Replace the old parseTarget with this:
    function parseTarget(text) {
        // Remove thousands commas, keep dot as decimal
        const raw = String(text).trim().replace(/,/g, '');
        // Extract the first number (supports negatives and decimals)
        const m = raw.match(/-?\d+(?:\.\d+)?/);
        const numStr = m ? m[0] : '0';
        return {
            value: parseFloat(numStr),
            decimals: (numStr.split('.')[1] || '').length
        };
    }

    function formatValue(value, decimals) {
        return new Intl.NumberFormat('en-AU', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        }).format(value);
    }

    function animateNumber(el) {
        if (el.dataset.counting === 'done') return;

        const { value: target, decimals } = parseTarget(el.textContent);
        const duration = parseInt(el.dataset.duration || '1200', 10);
        const startValue = parseFloat(el.dataset.start || '0');
        const ease = el.dataset.ease || 'outCubic';
        const easeFn = ease === 'linear' ? (t) => t : easeOutCubic;

        const startTime = performance.now();
        function tick(now) {
            const elapsed = Math.min(now - startTime, duration);
            const t = easeFn(elapsed / duration);
            const current = startValue + (target - startValue) * t;
            el.textContent = formatValue(current, decimals);
            if (elapsed < duration) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = formatValue(target, decimals);
                el.dataset.counting = 'done';
            }
        }
        requestAnimationFrame(tick);
    }

    function initCounters() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const numbers = document.querySelectorAll('.banner-statistics .number, .number');

        if (prefersReduced) {
            numbers.forEach(el => {
                const { value: target, decimals } = parseTarget(el.textContent);
                el.textContent = formatValue(target, decimals);
                el.dataset.counting = 'done';
            });
            return;
        }

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateNumber(entry.target);
                        io.unobserve(entry.target);
                    }
                });
            }, { root: null, rootMargin: '0px 0px -15% 0px', threshold: 0.15 });

            numbers.forEach(el => io.observe(el));
        } else {
            numbers.forEach(el => animateNumber(el));
        }
    }

    document.addEventListener('DOMContentLoaded', initCounters);
    window.startNumberCounters = initCounters; // call this if you inject numbers later (AJAX)
})();


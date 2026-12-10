import './bootstrap';

// Count-up animation for elements with .countup
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.countup');
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const duration = 2000; // 2 seconds
        const start = performance.now();
        const step = (timestamp) => {
            const progress = Math.min((timestamp - start) / duration, 1);
            const current = Math.floor(progress * target);
            counter.textContent = current;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                counter.textContent = target; // ensure final value
            }
        };
        requestAnimationFrame(step);
    });
});

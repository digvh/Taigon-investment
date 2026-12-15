/**
 * Taigon Investments - Lightweight Animation & Interaction Controller
 * Uses CSS transforms/opacity + IntersectionObserver; respects prefers-reduced-motion.
 */
(function () {
    'use strict';

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Simplify blur effects on low-powered devices or data-saver mode
    try {
        const lowCores = navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2;
        const saveData = navigator.connection && navigator.connection.saveData;
        if (lowCores || saveData) {
            document.documentElement.classList.add('tg-low-power');
        }
    } catch (e) {}

    // Persist one-time session logo intro state after intro finishes
    try {
        if (!sessionStorage.getItem('taigon_logo_played')) {
            setTimeout(function () {
                try {
                    sessionStorage.setItem('taigon_logo_played', '1');
                } catch (e) {}
            }, 1900);
        }
    } catch (e) {}

    function animateCountUp(el) {
        if (el.dataset.counted === '1') return;
        el.dataset.counted = '1';

        const rawTarget = parseInt(el.dataset.countup, 10);
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        if (isNaN(rawTarget)) return;

        if (reducedMotion || rawTarget === 0) {
            el.textContent = prefix + rawTarget.toLocaleString() + suffix;
            return;
        }

        const duration = 850;
        const startTime = performance.now();

        function step(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(rawTarget * eased);
            el.textContent = prefix + current.toLocaleString() + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = prefix + rawTarget.toLocaleString() + suffix;
            }
        }

        requestAnimationFrame(step);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const revealEls = document.querySelectorAll('.tg-reveal');
        const countEls = document.querySelectorAll('[data-countup]');

        if (reducedMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach(function (el) {
                el.classList.add('is-visible');
            });
            countEls.forEach(animateCountUp);
        } else {
            const revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -24px 0px'
            });

            revealEls.forEach(function (el) {
                revealObserver.observe(el);
            });

            const countObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCountUp(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.25 });

            countEls.forEach(function (el) {
                countObserver.observe(el);
            });
        }

        // Subtle loading indicator on form submits (without blocking submission)
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const submitBtn = form.querySelector('button[type="submit"]:not([disabled])');
                if (!submitBtn || form.dataset.noLoading === '1') return;
                if (submitBtn.classList.contains('cart-item-remove') || submitBtn.closest('.search-wrapper')) return;
                submitBtn.classList.add('is-loading');
            });
        });
    });
})();

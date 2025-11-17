import './index.css'

/// resources/js/blocks/logos.js
import { Swiper } from 'swiper';
import { Pagination, Autoplay, A11y } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';

function initLogos() {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('.logos-swiper').forEach((el) => {
        el.style.contain = 'layout paint style';
        const pagination = el.querySelector('.swiper-pagination');

        const start = () => {
            const sw = new Swiper(el, {
                modules: [Pagination, Autoplay, A11y],
                slidesPerView: 4,
                spaceBetween: 30,
                loop: true,
                speed: 700,
                autoplay: prefersReduced
                    ? false
                    : { delay: 2500, disableOnInteraction: false },
                pagination: pagination ? { el: pagination, clickable: true } : undefined,
                a11y: { enabled: true },
                breakpoints: {
                    320: { slidesPerView: 2, spaceBetween: 20 },
                    640: { slidesPerView: 3, spaceBetween: 25 },
                    1024: { slidesPerView: 4, spaceBetween: 30 },
                },
            });
        };

        // Lazy init only when visible
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                if (entries.some((e) => e.isIntersecting)) {
                    io.disconnect();
                    start();
                }
            }, { threshold: 0.1 });
            io.observe(el);
        } else {
            start();
        }
    });
}

document.addEventListener('DOMContentLoaded', initLogos);

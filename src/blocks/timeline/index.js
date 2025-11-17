import './index.css'

import { Swiper } from 'swiper';
import { Pagination, A11y } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';

function initTimelines() {
    document.querySelectorAll('.timeline-block').forEach((block) => {
        const sliderEl = block.querySelector('.timeline-swiper');
        const pagEl = block.querySelector('.timeline-years');
        const years = JSON.parse(block.dataset.years || '[]');

        new Swiper(sliderEl, {
            modules: [Pagination, A11y],
            slidesPerView: 1,
            speed: 500,
            autoHeight: true,
            pagination: {
                el: pagEl,
                clickable: true,
                renderBullet: (i, className) =>
                    `<button type="button" class="${className} inline-flex items-center justify-center px-3 py-1.5 rounded-full border"
                   aria-label="Go to year ${years[i] || i + 1}">${years[i] || i + 1}</button>`
            },
        });
    });
}
document.addEventListener('DOMContentLoaded', initTimelines);





import './stimulus_bootstrap.js';
import './styles/app.css';

import Swiper from 'swiper';
import { Autoplay, Pagination, Navigation } from 'swiper/modules';

const slider = document.querySelector('.slider');

if (slider) {
    new Swiper(slider, {
        modules: [Autoplay, Pagination, Navigation],
        slidesPerView: 1,
        slidesPerGroup: 1,
        spaceBetween: 0,
        loop: true,

        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },

        pagination: {
            el: slider.querySelector('.swiper-pagination'),
            clickable: true,
        },

        navigation: {
            nextEl: slider.querySelector('.swiper-button-next'),
            prevEl: slider.querySelector('.swiper-button-prev'),
        },
    });
}

/**
 * Main JavaScript Entry Point
 * Dependencies: Swiper, Bootstrap
 */

import '../scss/main.scss';
import 'bootstrap';
import Swiper from 'swiper';
import 'swiper/css';
import { Pagination, Autoplay } from 'swiper/modules';

/**
 * Initializes the Partner Slider with responsive breakpoints.
 */
const initPartnerSlider = () => {
    const swiperElement = document.querySelector('.partner-slider-swiper');

    if (!swiperElement) return;

    new Swiper(swiperElement, {
        modules: [Pagination, Autoplay],

        // Mobile Default
        slidesPerView: 3,
        spaceBetween: 20,
        slidesPerGroup: 3,

        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },

        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },

        breakpoints: {
            // Tablet
            640: {
                slidesPerView: 4,
                slidesPerGroup: 4,
                spaceBetween: 30
            },
            // Desktop
            1024: {
                slidesPerView: 5,
                slidesPerGroup: 5,
                spaceBetween: 35
            },
            // Large Desktop
            1440: {
                slidesPerView: 8,
                slidesPerGroup: 8,
                spaceBetween: 35
            }
        },
    });
};

// DOM Ready
document.addEventListener('DOMContentLoaded', () => {
    initPartnerSlider();
});
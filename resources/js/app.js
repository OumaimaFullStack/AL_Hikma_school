import './bootstrap';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, EffectFade } from 'swiper/modules';

// CSS Swiper
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

// Initialisation après chargement du DOM
document.addEventListener('DOMContentLoaded', () => {
    new Swiper('.swiper', {
        modules: [Navigation, Pagination, Autoplay, EffectFade],
        loop: true,
        speed: 800,
        effect: 'fade',

        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },

        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },

        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
});


/* Chargement de Stimulus et du fichier CSS */
import './stimulus_bootstrap.js';
import './styles/app.css';

/* Importation de Swiper et de ses modules */
import Swiper from 'swiper';
import { Autoplay, Pagination, Navigation } from 'swiper/modules';

/* Récupération du slider dans la page */
const slider = document.querySelector('.slider');

/* Vérifie que le slider existe avant de l'initialiser */
if (slider) {
    new Swiper(slider, {

        // Activation des fonctionnalités de Swiper
        modules: [Autoplay, Pagination, Navigation],

        // Affiche une seule diapositive à la fois
        slidesPerView: 1,

        // Déplace une diapositive à chaque changement
        slidesPerGroup: 1,

        // Supprime l'espace entre les diapositives
        spaceBetween: 0,

        // Permet de recommencer au début après la dernière diapositive
        loop: true,

        // Défilement automatique toutes les 4 secondes
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },

        // Configuration des points de navigation
        pagination: {
            el: slider.querySelector('.swiper-pagination'),
            clickable: true,
        },

        // Configuration des flèches de navigation
        navigation: {
            nextEl: slider.querySelector('.swiper-button-next'),
            prevEl: slider.querySelector('.swiper-button-prev'),
        },
    });
}

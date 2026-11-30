
import './stimulus_bootstrap.js';
import './styles/app.css';

// On récupère toutes les diapositives du slider
const slides = document.querySelectorAll('.slider .slide');

// On commence à la première diapositive
let index = 0;

// Fonction pour afficher une diapositive
function afficherSlide() {

    // On retire la classe active de toutes les diapositives
    slides.forEach((slide) => {
        slide.classList.remove('active');
    });

    // On ajoute la classe active à la diapositive actuelle
    slides[index].classList.add('active');
}

// On vérifie qu'il existe des diapositives
if (slides.length > 0) {

    // On affiche la première diapositive
    afficherSlide();

    // On change de diapositive toutes les 4 secondes
    setInterval(() => {

        // On passe à la diapositive suivante
        index++;

        // Si on arrive à la fin, on revient à la première
        if (index >= slides.length) {
            index = 0;
        }

        // On affiche la nouvelle diapositive
        afficherSlide();

    }, 4000);
}

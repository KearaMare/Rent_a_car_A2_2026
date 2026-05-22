import ImageZoom from './components/ImageZoom';

// Initialise le zoom pour toutes les images ayant la classe .zoomable-image
// ou on peut définir des sélecteurs spécifiques ici
new ImageZoom({
    selector: '.zoomable-image img, .cardsUp img, img.zoomable_image'
});

// carrega cabeçalho e rodapé
fetch('cabecalho.php')
    .then(res => res.text())
    .then(data => {
        document.getElementById('cabecalho').innerHTML = data;
    });

fetch('rodape.php')
    .then(res => res.text())
    .then(data => {
        document.getElementById('rodape').innerHTML = data;
    });

document.addEventListener('DOMContentLoaded', () => {
    const track = document.querySelector('.carousel-track');
    const slides = Array.from(track.children);
    const nextButton = document.querySelector('.carousel-button.next');
    const prevButton = document.querySelector('.carousel-button.prev');

    let slideIndex = 1;

    const updateCarousel = () => {
        slides.forEach((slide, index) => {
            slide.classList.remove('active');
            if (index === slideIndex) {
                slide.classList.add('active');
            }
        });
    };

    if (nextButton) {
        nextButton.addEventListener('click', () => {
            slideIndex = (slideIndex + 1) % slides.length;
            updateCarousel();
        });
    }

    if (prevButton) {
        prevButton.addEventListener('click', () => {
            slideIndex = (slideIndex - 1 + slides.length) % slides.length;
            updateCarousel();
        });
    }

    updateCarousel();
});

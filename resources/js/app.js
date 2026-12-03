import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

/* ===== Galeria: janela com as imagens em tamanho grande ===== */

function updateLightboxCounter(modal) {
    const counter = modal.querySelector('.lightbox-counter');
    const items = [...modal.querySelectorAll('.carousel-item')];
    const index = items.findIndex((item) => item.classList.contains('active'));

    if (counter && index >= 0) {
        counter.textContent = counter.dataset.template.replace('__N__', index + 1);
    }
}

// Ao abrir: mostra logo a imagem em que se clicou (sem animação)
document.addEventListener('show.bs.modal', (event) => {
    const modal = event.target;
    const trigger = event.relatedTarget;

    if (!modal.classList.contains('lightbox') || !trigger) {
        return;
    }

    const carouselEl = modal.querySelector('.carousel');
    const carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, { interval: false, ride: false });

    carouselEl.classList.remove('slide');
    carousel.to(Number(trigger.dataset.slideIndex || 0));
    carouselEl.classList.add('slide');

    updateLightboxCounter(modal);
});

// Atualiza "Imagem 2 de 4" ao mudar de imagem
document.addEventListener('slid.bs.carousel', (event) => {
    const modal = event.target.closest('.lightbox');

    if (modal) {
        updateLightboxCounter(modal);
    }
});

// Setas do teclado
document.addEventListener('keydown', (event) => {
    const modal = document.querySelector('.lightbox.show');

    if (!modal || !['ArrowLeft', 'ArrowRight'].includes(event.key)) {
        return;
    }

    const carousel = bootstrap.Carousel.getOrCreateInstance(modal.querySelector('.carousel'));
    event.key === 'ArrowLeft' ? carousel.prev() : carousel.next();
});

/* ===== Carrossel de projetos ===== */
document.querySelectorAll('[data-carousel]').forEach((root) => {
    const track = root.querySelector('.carousel-track');
    const prev = root.querySelector('[data-carousel-prev]');
    const next = root.querySelector('[data-carousel-next]');

    if (!track || !prev || !next) {
        return;
    }

    // Avança exatamente um cartão (largura + espaço entre cartões)
    const step = () => {
        const slide = track.querySelector('.carousel-slide');
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        return slide ? slide.getBoundingClientRect().width + gap : track.clientWidth;
    };

    const update = () => {
        const max = track.scrollWidth - track.clientWidth - 2;
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max;
        // Se tudo cabe no ecrã, esconde as setas
        root.classList.toggle('no-scroll', max <= 0);
    };

    prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
    window.addEventListener('resize', update);
    update();
});

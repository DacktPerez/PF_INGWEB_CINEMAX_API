'use strict';

// Menú móvil compartido por las pantallas con navbar.
(() => {
    const toggle = document.querySelector('.nav-toggle');
    const links  = document.querySelector('.nav-links');
    if (!toggle || !links) {
        return;
    }

    const cerrar = () => {
        links.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.textContent = '☰';
    };

    toggle.addEventListener('click', () => {
        const abierto = links.classList.toggle('open');
        toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        toggle.textContent = abierto ? '✕' : '☰';
    });

    links.querySelectorAll('a').forEach((enlace) => enlace.addEventListener('click', cerrar));

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            cerrar();
        }
    });
})();

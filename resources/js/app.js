import * as bootstrap from 'bootstrap';
import Alpine from 'alpinejs';

window.bootstrap = bootstrap;
window.Alpine = Alpine;

Alpine.start();
function updateActiveLink() {
    document.querySelectorAll('.nav-link[href^="#"]').forEach(link => {
        link.classList.toggle('active', link.hash === window.location.hash);
    });
}

window.addEventListener('hashchange', updateActiveLink);
updateActiveLink();
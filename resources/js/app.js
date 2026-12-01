import './bootstrap';
import Alpine from 'alpinejs';
import Splide from '@splidejs/splide';

window.Alpine = Alpine;
window.Splide = Splide;

// Copia texto al portapapeles. navigator.clipboard solo existe en https o localhost;
// en otras direcciones se usa el método clásico con un campo temporal.
window.copyText = async (text) => {
    if (window.isSecureContext && navigator.clipboard) {
        try {
            return await navigator.clipboard.writeText(text);
        } catch {
            // Permiso denegado: se intenta con el método clásico
        }
    }

    const field = document.createElement('textarea');
    field.value = text;
    field.setAttribute('readonly', '');
    field.style.position = 'fixed';
    field.style.opacity = '0';
    document.body.appendChild(field);
    field.select();
    const copied = document.execCommand('copy');
    field.remove();

    if (!copied) {
        throw new Error('No se pudo copiar');
    }
};

Alpine.start();

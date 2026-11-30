/**
 * FLOCK — Agenda Cultural Municipal
 * cookies.js: Gestión de preferencias del usuario mediante cookies no sensibles (DWC - RA3)
 */

function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value || "") + expires + "; path=/; SameSite=Lax";
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length, c.length));
    }
    return null;
}

function deleteCookie(name) {
    document.cookie = name + '=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
}

document.addEventListener('DOMContentLoaded', () => {
    const btnToggle = document.getElementById('btn-theme-toggle');
    const darkStylesheet = document.getElementById('theme-dark-stylesheet');

    if (!btnToggle || !darkStylesheet) return;

    // 1. Al cargar la página: mirar si en la cookie guardamos 'dark'
    const temaGuardado = getCookie('tema_visual');

    if (temaGuardado === 'dark') {
        darkStylesheet.disabled = false; // Encendemos el modo oscuro
        btnToggle.textContent = '☀️';     // Ponemos el icono de sol
    } else {
        darkStylesheet.disabled = true;  // Dejamos el modo claro
        btnToggle.textContent = '🌙';     // Ponemos el icono de luna
    }

    // 2. Al hacer clic en el botón: cambiar de un modo a otro
    btnToggle.addEventListener('click', () => {
        // Si está apagado lo encendemos, y viceversa
        const activarOscuro = darkStylesheet.disabled;

        darkStylesheet.disabled = !activarOscuro;

        if (activarOscuro) {
            btnToggle.textContent = '☀️';
            setCookie('tema_visual', 'dark', 30); // Guardar por 30 días
        } else {
            btnToggle.textContent = '🌙';
            setCookie('tema_visual', 'light', 30);
        }
    });
});
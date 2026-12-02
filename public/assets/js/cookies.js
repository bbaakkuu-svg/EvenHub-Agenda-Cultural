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
    document.cookie = name + "=" + encodeURIComponent(String(value)) + expires + "; path=/; SameSite=Lax";
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) {
            try {
                return decodeURIComponent(c.substring(nameEQ.length, c.length));
            } catch (error) {
                if (error.name !== 'URIError') {
                    throw error;
                }
                deleteCookie(name);
                return null;
            }
        }
    }
    return null;
}

function deleteCookie(name) {
    document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:01 GMT; path=/; SameSite=Lax';
}

window.addEventListener('DOMContentLoaded', () => {
    const catalog = document.getElementById('catalog-events');
    const viewControls = document.getElementById('catalog-view-controls');
    const viewButtons = document.querySelectorAll('[data-catalog-view]');

    if (catalog && viewControls && viewButtons.length > 0) {
        const applyView = (view) => {
            catalog.dataset.view = view;
            viewButtons.forEach((button) => {
                const isSelected = button.dataset.catalogView === view;
                button.setAttribute('aria-pressed', String(isSelected));
                button.classList.toggle('active', isSelected);
            });
        };

        applyView(getCookie('catalogView') === 'list' ? 'list' : 'grid');
        viewButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selectedView = button.dataset.catalogView;
                if (selectedView !== 'grid' && selectedView !== 'list') {
                    return;
                }

                applyView(selectedView);
                setCookie('catalogView', selectedView, 180);
            });
        });
        viewControls.hidden = false;
    }

    const btnToggle = document.getElementById('btn-theme-toggle');
    const darkStylesheet = document.getElementById('theme-dark-stylesheet');
    if (!btnToggle || !darkStylesheet) {
        return;
    }

    const applyTheme = (isDark) => {
        darkStylesheet.disabled = !isDark;
        btnToggle.textContent = isDark ? '☀️' : '🌙';
        btnToggle.setAttribute('aria-pressed', String(isDark));
    };

    applyTheme(getCookie('tema_visual') === 'dark');
    btnToggle.addEventListener('click', () => {
        const activarOscuro = darkStylesheet.disabled;
        applyTheme(activarOscuro);
        setCookie('tema_visual', activarOscuro ? 'dark' : 'light', 30);
    });
});

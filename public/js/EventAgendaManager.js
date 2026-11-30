/**
 * FLOCK — Agenda Cultural Municipal
 * EventAgendaManager.js: estado y filtrado en vivo del catálogo (DWC - RA4)
 */

class EventAgendaFilter {
    constructor(catalog) {
        this.events = Array.from(catalog.querySelectorAll('[data-event-search]')).map((event) => ({
            container: event.closest('[data-event-card]') || event,
            searchableText: this.normalizarTexto(event.dataset.eventSearch || ''),
        }));
        this.activeQuery = '';
        this.visibleCount = this.events.length;
    }

    normalizarTexto(value) {
        return value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLocaleLowerCase('es');
    }

    aplicar(query) {
        const normalizedQuery = this.normalizarTexto(query.trim());
        const searchTerms = normalizedQuery.split(/\s+/).filter(Boolean);
        this.visibleCount = 0;
        this.activeQuery = normalizedQuery;

        this.events.forEach((event) => {
            const matches = searchTerms.every((term) => event.searchableText.includes(term));
            event.container.hidden = !matches;
            if (matches) {
                this.visibleCount += 1;
            }
        });

        return this.obtenerEstadisticas();
    }

    obtenerEstadisticas() {
        return {
            total: this.events.length,
            visible: this.visibleCount,
            query: this.activeQuery,
        };
    }
}

class EventAgendaManager {
    constructor(catalog, elements) {
        this.filter = new EventAgendaFilter(catalog);
        this.elements = elements;

        this.elements.searchInput.addEventListener('input', () => {
            this.aplicarFiltro(this.elements.searchInput.value);
        });
        this.elements.resetButton.addEventListener('click', () => this.reiniciar());
        this.aplicarFiltro(this.elements.searchInput.value);
    }

    aplicarFiltro(query) {
        const statistics = this.filter.aplicar(query);
        this.elements.resultCount.textContent = `Se muestran ${statistics.visible} de ${statistics.total} eventos culturales en los resultados cargados.`;
        this.elements.resetButton.hidden = statistics.query.length === 0;
    }

    reiniciar() {
        this.elements.searchInput.value = '';
        this.aplicarFiltro('');
        this.elements.searchInput.focus();
    }
}

window.addEventListener('DOMContentLoaded', () => {
    const catalog = document.querySelector('[data-event-agenda-catalog]');
    if (!catalog) {
        return;
    }

    const searchInput = document.getElementById('q');
    const resultCount = document.querySelector('[data-event-agenda-count]');
    const resetButton = document.querySelector('[data-event-agenda-reset]');
    if (!(searchInput instanceof HTMLInputElement)
        || !(resultCount instanceof HTMLElement)
        || !(resetButton instanceof HTMLButtonElement)) {
        throw new Error('El catálogo de eventos requiere sus controles de búsqueda y resultados.');
    }

    new EventAgendaManager(catalog, { searchInput, resultCount, resetButton });
});

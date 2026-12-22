/**
 * CIG-POS - Módulo de temas
 *
 * @module core/theme
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

const STORAGE_KEY = 'cig-pos-theme';
const THEMES = ['light', 'dark'];

/**
 * Gestor de temas claro/oscuro.
 */
export class Theme {
    /** @type {string} */
    #current = 'light';

    /**
     * Inicializa el módulo de temas.
     * @returns {Promise<void>}
     */
    async init() {
        // 1. Detectar preferencia
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored && THEMES.includes(stored)) {
            this.#current = stored;
        } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            this.#current = 'dark';
        }

        // 2. Aplicar
        this.apply();

        // 3. Escuchar cambios del sistema
        window.matchMedia('(prefers-color-scheme: dark)')
            .addEventListener('change', (e) => {
                if (!localStorage.getItem(STORAGE_KEY)) {
                    this.#current = e.matches ? 'dark' : 'light';
                    this.apply();
                }
            });
    }

    /**
     * Aplica el tema actual al DOM.
     */
    apply() {
        document.documentElement.setAttribute('data-theme', this.#current);
    }

    /**
     * Cambia el tema.
     * @param {string} theme Nuevo tema.
     */
    set(theme) {
        if (!THEMES.includes(theme)) return;
        this.#current = theme;
        localStorage.setItem(STORAGE_KEY, theme);
        this.apply();
    }

    /**
     * Alterna entre claro y oscuro.
     */
    toggle() {
        this.set(this.#current === 'light' ? 'dark' : 'light');
    }

    /**
     * Obtiene el tema actual.
     * @returns {string}
     */
    get() {
        return this.#current;
    }
}

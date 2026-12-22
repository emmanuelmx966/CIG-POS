/**
 * CIG-POS - Módulo principal de la aplicación
 *
 * @module core/app
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

import { Router } from './router.js';
import { I18n } from './i18n.js';
import { Theme } from './theme.js';

/**
 * Clase principal de la aplicación CIG-POS.
 */
export class App {
    /** @type {App|null} */
    static #instance = null;

    /** @type {Router} */
    #router;

    /** @type {I18n} */
    #i18n;

    /** @type {Theme} */
    #theme;

    /**
     * Constructor privado (singleton).
     */
    constructor() {
        if (App.#instance) {
            return App.#instance;
        }
        App.#instance = this;
    }

    /**
     * Obtiene la instancia única de la aplicación.
     * @returns {App}
     */
    static getInstance() {
        if (!App.#instance) {
            App.#instance = new App();
        }
        return App.#instance;
    }

    /**
     * Inicializa la aplicación.
     * @returns {Promise<void>}
     */
    async init() {
        console.log('[CIG-POS] Inicializando aplicación...');

        // 1. Tema
        this.#theme = new Theme();
        await this.#theme.init();

        // 2. Internacionalización
        this.#i18n = new I18n();
        await this.#i18n.init();

        // 3. Router
        this.#router = new Router();
        await this.#router.init();

        // 4. Registrar Service Worker
        await this.#registerServiceWorker();

        console.log('[CIG-POS] Aplicación lista.');
    }

    /**
     * Registra el Service Worker.
     * @returns {Promise<void>}
     */
    async #registerServiceWorker() {
        if (!('serviceWorker' in navigator)) {
            console.warn('[CIG-POS] Service Workers no soportados');
            return;
        }
        try {
            const reg = await navigator.serviceWorker.register('/sw.js');
            console.log('[CIG-POS] SW registrado:', reg.scope);
        } catch (err) {
            console.error('[CIG-POS] Error registrando SW:', err);
        }
    }

    /**
     * Obtiene el módulo de internacionalización.
     * @returns {I18n}
     */
    get i18n() { return this.#i18n; }

    /**
     * Obtiene el módulo de temas.
     * @returns {Theme}
     */
    get theme() { return this.#theme; }

    /**
     * Obtiene el router.
     * @returns {Router}
     */
    get router() { return this.#router; }
}

// Arranque automático al cargar el DOM
document.addEventListener('DOMContentLoaded', () => {
    const app = App.getInstance();
    app.init().catch((err) => {
        console.error('[CIG-POS] Error fatal:', err);
    });
});

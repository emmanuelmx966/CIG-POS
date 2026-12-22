/**
 * CIG-POS - Router SPA básico
 *
 * @module core/router
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

/**
 * Router basado en History API.
 */
export class Router {
    /** @type {Map<string, Function>} */
    #routes = new Map();

    /** @type {HTMLElement|null} */
    #outlet = null;

    /**
     * Inicializa el router.
     * @returns {Promise<void>}
     */
    async init() {
        this.#outlet = document.getElementById('app-outlet');
        if (!this.#outlet) {
            console.warn('[Router] Outlet #app-outlet no encontrado');
            return;
        }

        // Registrar rutas por defecto
        this.register('/', async () => this.#renderHome());
        this.register('/changelog', async () => this.#renderChangelog());

        // Escuchar cambios de historial
        window.addEventListener('popstate', () => this.#resolve());

        // Resolver ruta inicial
        await this.#resolve();
    }

    /**
     * Registra una ruta.
     * @param {string} path Ruta (ej. '/changelog').
     * @param {Function} handler Manejador.
     */
    register(path, handler) {
        this.#routes.set(path, handler);
    }

    /**
     * Navega a una ruta.
     * @param {string} path Ruta destino.
     */
    async navigate(path) {
        window.history.pushState({}, '', path);
        await this.#resolve();
    }

    /**
     * Resuelve la ruta actual.
     * @returns {Promise<void>}
     */
    async #resolve() {
        const path = window.location.pathname;
        const handler = this.#routes.get(path);
        if (handler) {
            await handler();
        } else {
            await this.#renderNotFound();
        }
    }

    /**
     * Renderiza la vista home.
     * @returns {Promise<void>}
     */
    async #renderHome() {
        const app = (await import('./app.js')).App.getInstance();
        const t = (k) => app.i18n.t(k);
        this.#outlet.innerHTML = `
            <section class="cig-card">
                <h1 class="cig-card__title" data-i18n="home.title">${t('home.title')}</h1>
                <p data-i18n="home.subtitle">${t('home.subtitle')}</p>
                <p style="margin-top:1rem;">
                    <strong data-i18n="home.version">${t('home.version')}:</strong>
                    <span id="app-version"></span>
                </p>
            </section>
        `;
        try {
            const res = await fetch('/api/version');
            const data = await res.json();
            document.getElementById('app-version').textContent = data.version;
        } catch {
            document.getElementById('app-version').textContent = 'N/A';
        }
    }

    /**
     * Renderiza la vista de changelog.
     * @returns {Promise<void>}
     */
    async #renderChangelog() {
        // Si el servidor ya pre-renderizó el componente, se conserva.
        if (!this.#outlet.querySelector('cig-changelog-view')) {
            this.#outlet.innerHTML = '<cig-changelog-view></cig-changelog-view>';
        }
        await import('../../../src/Modules/Changelog/Presentation/components/cig-changelog-view.js');
    }

    /**
     * Renderiza vista 404.
     * @returns {Promise<void>}
     */
    async #renderNotFound() {
        const app = (await import('./app.js')).App.getInstance();
        this.#outlet.innerHTML = `
            <section class="cig-card">
                <h1 class="cig-card__title">404</h1>
                <p data-i18n="error.notFound">${app.i18n.t('error.notFound')}</p>
            </section>
        `;
    }
}

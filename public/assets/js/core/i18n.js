/**
 * CIG-POS - Módulo de internacionalización
 *
 * @module core/i18n
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

const STORAGE_KEY = 'cig-pos-locale';
const DEFAULT_LOCALE = 'es';
const SUPPORTED = ['es', 'en'];

/**
 * Gestor de traducciones.
 */
export class I18n {
    /** @type {string} */
    #currentLocale = DEFAULT_LOCALE;

    /** @type {Object<string, string>} */
    #translations = {};

    /** @type {Object<string, Object<string, string>>} */
    #cache = {};

    /**
     * Inicializa el módulo i18n.
     * @returns {Promise<void>}
     */
    async init() {
        // 1. Detectar idioma
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored && SUPPORTED.includes(stored)) {
            this.#currentLocale = stored;
        } else {
            const browser = (navigator.language || 'es').split('-')[0];
            this.#currentLocale = SUPPORTED.includes(browser) ? browser : DEFAULT_LOCALE;
        }

        // 2. Cargar traducciones
        await this.#load(this.#currentLocale);

        // 3. Traducir DOM inicial
        this.translateDom();
        document.documentElement.lang = this.#currentLocale;
    }

    /**
     * Carga un archivo de traducciones.
     * @param {string} locale Código de idioma.
     * @returns {Promise<void>}
     */
    async #load(locale) {
        if (this.#cache[locale]) {
            this.#translations = this.#cache[locale];
            return;
        }
        try {
            const res = await fetch(`/assets/i18n/${locale}.json`);
            const data = await res.json();
            this.#cache[locale] = data;
            this.#translations = data;
        } catch (err) {
            console.error(`[I18n] Error cargando ${locale}:`, err);
        }
    }

    /**
     * Traduce una clave.
     * @param {string} key Clave de traducción.
     * @param {Object} params Parámetros de interpolación.
     * @returns {string}
     */
    t(key, params = {}) {
        let text = this.#translations[key] || key;
        for (const [k, v] of Object.entries(params)) {
            text = text.replace(new RegExp(`\\{${k}\\}`, 'g'), v);
        }
        return text;
    }

    /**
     * Cambia el idioma activo.
     * @param {string} locale Nuevo idioma.
     * @returns {Promise<void>}
     */
    async setLocale(locale) {
        if (!SUPPORTED.includes(locale)) return;
        this.#currentLocale = locale;
        localStorage.setItem(STORAGE_KEY, locale);
        await this.#load(locale);
        this.translateDom();
        document.documentElement.lang = locale;
    }

    /**
     * Obtiene el idioma actual.
     * @returns {string}
     */
    getLocale() {
        return this.#currentLocale;
    }

    /**
     * Traduce todos los elementos con atributo data-i18n.
     */
    translateDom() {
        document.querySelectorAll('[data-i18n]').forEach((el) => {
            const key = el.getAttribute('data-i18n');
            el.textContent = this.t(key);
        });
        document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
            const key = el.getAttribute('data-i18n-placeholder');
            el.setAttribute('placeholder', this.t(key));
        });
    }
}

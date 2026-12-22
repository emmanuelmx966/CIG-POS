/**
 * CIG-POS - Web Component: cig-changelog-view
 *
 * @module modules/changelog/components/cig-changelog-view
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

import { App } from '../../../../../assets/js/core/app.js';

/**
 * Componente que muestra el changelog del sistema.
 */
class CigChangelogView extends HTMLElement {
    constructor() {
        super();
        this.attachShadow({ mode: 'open' });
    }

    /**
     * Ciclo de vida: conectado al DOM.
     */
    async connectedCallback() {
        await this.render();
    }

    /**
     * Renderiza el componente.
     */
    async render() {
        const app = App.getInstance();
        const t = (k) => app.i18n.t(k);

        this.shadowRoot.innerHTML = `
            <style>
                :host { display: block; }
                .loader { padding: 2rem; text-align: center; opacity: 0.6; }
                .error { padding: 1rem; color: var(--color-danger, #ef4444); }
                .version-group { margin-bottom: 2rem; }
                .version-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: baseline;
                    padding: 0.5rem 0;
                    border-bottom: 2px solid var(--color-border, #e5e7eb);
                    margin-bottom: 0.75rem;
                }
                .version-tag {
                    font-size: 1.125rem;
                    font-weight: 700;
                    color: var(--color-primary, #2563eb);
                }
                .version-date {
                    font-size: 0.875rem;
                    color: var(--color-text-secondary, #6b7280);
                }
                .category-group { margin-bottom: 1rem; }
                .category-title {
                    font-size: 0.875rem;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    margin-bottom: 0.5rem;
                    display: inline-block;
                    padding: 0.125rem 0.5rem;
                    border-radius: 9999px;
                    color: #fff;
                }
                .cat-added      { background-color: #10b981; }
                .cat-changed    { background-color: #3b82f6; }
                .cat-deprecated { background-color: #f59e0b; }
                .cat-removed    { background-color: #ef4444; }
                .cat-fixed      { background-color: #8b5cf6; }
                .cat-security   { background-color: #dc2626; }
                ul { padding-left: 1.5rem; margin: 0; }
                li { padding: 0.25rem 0; line-height: 1.5; }
                .scope {
                    font-family: monospace;
                    font-size: 0.875em;
                    background: var(--color-bg-secondary, #f9fafb);
                    padding: 0.125rem 0.375rem;
                    border-radius: 0.25rem;
                    margin-right: 0.375rem;
                }
            </style>
            <div class="loader">${t('changelog.loading') || 'Cargando...'}</div>
        `;

        try {
            const res = await fetch('/api/changelog');
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            this.#renderData(json.data || []);
        } catch (err) {
            this.shadowRoot.innerHTML = `
                <div class="error">Error cargando changelog: ${err.message}</div>
            `;
        }
    }

    /**
     * Renderiza los datos agrupados por versión.
     * @param {Array} data Datos.
     */
    #renderData(data) {
        if (!data.length) {
            const app = App.getInstance();
            this.shadowRoot.innerHTML = `
                <p>${app.i18n.t('changelog.empty')}</p>
            `;
            return;
        }

        const groups = {};
        for (const entry of data) {
            const key = entry.version + '|' + entry.release_date;
            if (!groups[key]) {
                groups[key] = { version: entry.version, date: entry.release_date, entries: [] };
            }
            groups[key].entries.push(entry);
        }

        const html = Object.values(groups).map((g) => {
            const byCat = {};
            for (const e of g.entries) {
                if (!byCat[e.category]) byCat[e.category] = [];
                byCat[e.category].push(e);
            }
            const cats = ['added', 'changed', 'deprecated', 'removed', 'fixed', 'security'];
            const catsHtml = cats
                .filter((c) => byCat[c])
                .map((c) => `
                    <div class="category-group">
                        <span class="category-title cat-${c}">${c}</span>
                        <ul>
                            ${byCat[c].map((e) => `
                                <li>
                                    ${e.scope ? `<span class="scope">${this.#escape(e.scope)}</span>` : ''}
                                    ${this.#escape(e.description)}
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                `).join('');
            return `
                <div class="version-group">
                    <div class="version-header">
                        <span class="version-tag">${this.#escape(g.version)}</span>
                        <span class="version-date">${this.#escape(g.date)}</span>
                    </div>
                    ${catsHtml}
                </div>
            `;
        }).join('');

        this.shadowRoot.innerHTML = `
            <style>${this.shadowRoot.querySelector('style').textContent}</style>
            ${html}
        `;
    }

    /**
     * Escapa HTML.
     * @param {string} s Texto.
     * @returns {string}
     */
    #escape(s) {
        const div = document.createElement('div');
        div.textContent = s ?? '';
        return div.innerHTML;
    }
}

customElements.define('cig-changelog-view', CigChangelogView);

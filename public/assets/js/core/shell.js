/**
 * CIG-POS - Interacciones del shell de la aplicación
 *
 * Cablea los controles del shell (tema claro/oscuro, idioma ES/EN)
 * que se pre-renderizan en el servidor. Se carga como módulo externo
 * para cumplir la Content Security Policy (`script-src 'self'`).
 *
 * @module core/shell
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

import { App } from './app.js';

document.addEventListener('DOMContentLoaded', () => {
    const app = App.getInstance();

    // Alternar tema claro/oscuro
    const btnTheme = document.getElementById('btn-theme');
    if (btnTheme) {
        btnTheme.addEventListener('click', () => app.theme?.toggle());
    }

    // Alternar idioma ES/EN con persistencia en localStorage
    const btnLang = document.getElementById('btn-lang');
    if (btnLang) {
        btnLang.addEventListener('click', () => {
            const current = app.i18n?.getLocale() ?? 'es';
            const next = current === 'es' ? 'en' : 'es';
            if (app.i18n) {
                app.i18n.setLocale(next);
            }
            btnLang.textContent = next.toUpperCase();
        });
    }
});

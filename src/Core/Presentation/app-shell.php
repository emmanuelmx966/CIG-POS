<?php
declare(strict_types=1);
/**
 * CIG-POS - Shell principal de la aplicación (vista raíz)
 *
 * Shell HTML servido por el núcleo en la ruta "/". El router SPA
 * del frontend renderiza la vista correspondiente dentro de
 * #app-outlet; el contenido inicial se pre-renderiza en el servidor.
 *
 * @category  Core\Presentation
 * @package   CIG\Core\Presentation
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CIG-POS - Sistema empresarial modular de punto de venta">
    <title data-i18n="app.name">CIG-POS</title>
    <link rel="stylesheet" href="/assets/css/themes/light.css">
    <link rel="stylesheet" href="/assets/css/themes/dark.css">
    <link rel="stylesheet" href="/assets/css/core.css">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/favicon.ico">
</head>
<body>
    <div class="cig-app">
        <header class="cig-header">
            <h1 class="cig-header__title" data-i18n="app.name">CIG-POS</h1>
            <nav class="cig-header__actions">
                <button class="cig-btn" id="btn-theme" data-i18n="theme.toggle">Tema</button>
                <button class="cig-btn" id="btn-lang" data-i18n="language.switch">EN</button>
                <a href="/changelog" class="cig-btn" data-i18n="nav.changelog">Registro de cambios</a>
            </nav>
        </header>

        <main class="cig-main" id="app-outlet">
            <section class="cig-card">
                <h2 class="cig-card__title" data-i18n="home.title">Bienvenido a CIG-POS</h2>
                <p data-i18n="home.subtitle">Sistema empresarial modular en construcción.</p>
                <p style="margin-top:1rem;">
                    <strong data-i18n="home.version">Versión del sistema</strong>:
                    <span id="app-version">v<?= e(cig_version()) ?></span>
                </p>
            </section>
        </main>

        <footer class="cig-footer">
            <p>&copy; 2026 Emmanuel Caballero De La Rosa · <span id="version-tag">v<?= e(cig_version()) ?></span></p>
        </footer>
    </div>

    <script type="module" src="/assets/js/core/app.js"></script>
    <script type="module" src="/assets/js/core/shell.js"></script>
</body>
</html>

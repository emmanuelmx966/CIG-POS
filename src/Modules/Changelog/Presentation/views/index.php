<?php
declare(strict_types=1);
/**
 * CIG-POS - Vista HTML del Changelog
 *
 * @category  Modules\Changelog\Presentation
 * @package   CIG\Modules\Changelog\Presentation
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
    <meta name="description" content="CIG-POS - Registro de cambios del sistema">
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
                <a href="/" class="cig-btn" data-i18n="nav.home">Inicio</a>
            </nav>
        </header>

        <main class="cig-main" id="app-outlet">
            <section class="cig-card">
                <h2 class="cig-card__title" data-i18n="changelog.title">Registro de cambios</h2>
                <p data-i18n="changelog.subtitle">Historial inmutable del sistema.</p>
                <div id="changelog-container" style="margin-top:1.5rem;">
                    <cig-changelog-view></cig-changelog-view>
                </div>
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

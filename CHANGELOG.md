# Changelog

Todos los cambios notables de CIG-POS se documentarán en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/)
y este proyecto cumple [Semantic Versioning](https://semver.org/lang/es/).

## [Unreleased]

## [0.1.0-dev.1] - 2026-12-22

### Added
- Bootstrap inicial del proyecto CIG-POS.
- Microkernel PHP 8 con DIC (Container), Router y Event Bus.
- Capa de abstracción de BD con PDO + Dialectos (PostgreSQL como implementación inicial).
- Sistema de seguridad base: CSRF, sanitización de entrada, escape de salida.
- Sistema de temas claro/oscuro con variables CSS.
- Internacionalización ES/EN con persistencia en localStorage.
- PWA básica con Service Worker y Web App Manifest.
- Módulo obligatorio Changelog para trazabilidad inmutable del sistema.
- Documentación de estándares (versionado, código, seguridad).
- Arquitectura Decision Record inicial (ADR-0001).

[Unreleased]: https://github.com/emmanuelcaballero/cig-pos/compare/v0.1.0-dev.1...HEAD
[0.1.0-dev.1]: https://github.com/emmanuelcaballero/cig-pos/releases/tag/v0.1.0-dev.1

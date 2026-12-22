# ADR-0001: Arquitectura Hexagonal (Puertos y Adaptadores)

## Estado
Aceptado — 2026-12-22

## Contexto
CIG-POS debe ser un sistema modular, agnóstico a BD, agnóstico a HTTP, y
evolucionar hacia microservicios cuando el negocio lo justifique. Se requiere
máxima testabilidad y mínimo acoplamiento.

## Decisión
Adoptar Arquitectura Hexagonal (Alistair Cockburn, 2005) con las siguientes capas:

1. **Domain**: Entidades puras, Value Objects, interfaces de Repositorio.
   - NO depende de nada externo.
   - Contiene toda la lógica de negocio.

2. **Application**: Casos de uso, servicios de aplicación, DTOs.
   - Orquesta el Domain.
   - NO conoce HTTP ni BD.

3. **Infrastructure**: Implementaciones concretas (PDO, HTTP, archivos).
   - Implementa los puertos del Domain.
   - Única capa que conoce detalles externos.

4. **Presentation**: Controladores HTTP, vistas, componentes frontend.
   - Adapta HTTP al Application.

## Consecuencias

### Positivas
- ✅ Testabilidad unitaria del Domain sin mocks de BD/HTTP.
- ✅ Intercambio de BD sin tocar el negocio.
- ✅ Evolución a microservicios por módulo.
- ✅ Cumplimiento de SOLID (especialmente DIP).

### Negativas
- ❌ Más archivos y boilerplate inicial.
- ❌ Curva de aprendizaje para desarrolladores nuevos.

### Mitigaciones
- Documentación estricta.
- ADRs para cada decisión.
- Ejemplos de referencia (módulo Changelog).

## Referencias
- Cockburn, A. (2005). Hexagonal Architecture.
- Martín, R. C. (2017). Clean Architecture.

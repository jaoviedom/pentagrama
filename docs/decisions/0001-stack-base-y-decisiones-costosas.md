# ADR 0001: Enfoque Agnóstico al Stack y Decisiones Arquitectónicas Iniciales

- **Fecha:** 2026-11-17
- **Estado:** Aceptado
- **Decisores:** Desarrollador (Navigator) & Antigravity (Driver)

---

## 1. Contexto

Se requiere una plantilla base ligera, robusta y mantenible para el desarrollo de aplicaciones guiadas por la metodología **Organic Driven Development (ODD)** en pasos delgados de corte vertical, sin atar el flujo de trabajo a un único lenguaje o framework.

## 2. Decisiones Tomadas

1. **Stack Agnóstico (Definido en `/init`):** La elección de lenguaje, framework backend, base de datos y suite de testing se difiere a la Fase 0 (`/init`) de cada proyecto y se documenta en `.agent/AGENTS.md`. Se prioriza el uso de las herramientas estándar del stack elegido, evitando capas prematuras de servicios o repositorios.
2. **Estándares Web y UI (Transversales):**
   - **Impeccable:** Regula la coherencia visual, jerarquía, paleta y tipografía (`DESIGN.md`).
   - **Modern Web Guidance:** Regula el uso de estándares web modernos (elementos `<dialog>`, popovers, formularios nativos, accesibilidad WCAG).
3. **Testing y Ciclo TDD:** Suite de pruebas nativa o estándar del stack elegido con ciclo TDD estricto (Rojo → Verde → Refactor).

## 3. Decisiones Costosas (Límites de Alcance)

- Las restricciones de negocio (moneda, idioma, topología single-tenant/multi-tenant, autenticación) se calibran explícitamente en `/init` dentro de `.agent/AGENTS.md` para evitar sobrediseño.

## 4. Consecuencias

- **Positivas:** Máxima velocidad de iteración, cero abstracciones innecesarias (YAGNI), suite de pruebas rápida y ejecutable sin servicios externos pesados.
- **Riesgos controlados:** Si en el futuro se requiere soporte multisucursal o multimoneda, requerirá una refactorización explícita acordada con el usuario, no una anticipación en el código actual.

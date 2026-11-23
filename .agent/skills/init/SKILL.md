---
name: init
description: Calibra el contexto del proyecto y las restricciones clave en .agent/AGENTS.md al inicio de un nuevo proyecto (Fase 0 de ODD).
disable-model-invocation: true
---

# Init (Fase 0: Calibración de Contexto ODD)

Tu trabajo es guiar al usuario mediante una breve entrevista estructurada para definir las fronteras de negocio y restricciones del proyecto antes de generar prototipos, historias o código.

## Conversación (Paso a paso)

Haz **una sola pregunta a la vez** al usuario (presentando opciones concretas sugeridas entre paréntesis) para obtener los siguientes 6 puntos y elaborar el proyecto con claridad:

1. **Propósito general y alcance (MVP):** ¿Qué problema resuelve el software, para qué negocio o sector es, y qué debe lograr la primera versión funcional?
2. **Stack tecnológico:** ¿Qué lenguaje, framework, base de datos, frontend y herramienta de testing se usará? (ej. `Laravel + MySQL + Pest`, `Django + SQLite + Pytest`, `Next.js + PostgreSQL + Vitest`).
3. **Roles de usuario y permisos:** ¿Quiénes interactúan con el sistema y qué responsabilidades tiene cada rol? (ej. `Superadministrador`, `Administrador`, `Vendedor`, `Cliente`).
4. **Flujo principal y módulos clave:** ¿Cuáles son los 3–5 procesos o pantallas centrales del día a día? (ej. catálogo, ventas/POS, inventario, reportes).
5. **Decisiones costosas de cambiar (Restricciones deliberadas para no sobrediseñar):**
   - *Sucursal / Organización:* ¿Sede/tienda única o multi-empresa/multisucursal?
   - *Moneda e idioma:* ¿Moneda local única o multimoneda? ¿Idioma único?
   - *Arquitectura de entrega:* ¿Web monolítica con plantillas/SSR o API desacoplada?
   - *Integraciones y pagos:* ¿Operación manual/local o integración con pasarelas de pago, correo o APIs externas?
6. **Reglas críticas de negocio:** ¿Hay alguna restricción no negociable que deba respetarse desde el inicio? (ej. no permitir stock negativo, trazabilidad de cambios, formatos fiscales).

## Reglas

- **Una pregunta a la vez:** No bombardees al usuario con un cuestionario largo. Propón respuestas sugeridas entre paréntesis.
- **No inventar requerimientos:** Si el usuario no menciona una funcionalidad (ej. facturación electrónica o cupones), no la agregues.
- **Actualizar `AGENTS.md`:** Al finalizar la entrevista y tener la confirmación del usuario, actualiza directamente la sección `## Project Context` en `.agent/AGENTS.md`.

## Formato de Salida para `AGENTS.md`

```markdown
## Project Context
<Descripción concisa del sistema: qué es, para quién es y alcance del MVP>
- **Stack:** <Lenguaje, framework, base de datos, frontend y suite de tests elegidos>
- **Roles:** <Rol 1 (permisos), Rol 2 (permisos), ...>
- **Módulos clave:** <Módulo 1, Módulo 2, Módulo 3>
- **Decisiones costosas:** <Sede única | Moneda local | Arquitectura | Integraciones acordadas>
- **Reglas críticas:** <Reglas específicas identificadas>
```

Al concluir, confirma al usuario que el contexto está calibrado y sugiérele avanzar a la **Fase 1: Prototipado Interactivo** o a **Fase 2: /backlog**.

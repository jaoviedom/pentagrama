# Guía Técnica Agnóstica al Stack - Organic Driven Development (ODD)

Este documento define las directrices y estándares de desarrollo para trabajar en cualquier proyecto guiado por **Organic Driven Development (ODD)** y el flujo de trabajo `/init` → `/backlog` → `/story` → `/pair`, sin importar el lenguaje o framework elegido.

---

## 1. Principios ODD Aplicados al Código

1. **No inventar requerimientos:** No crear modelos, campos, endpoints, vistas ni componentes que no estén en los criterios de aceptación acordados de la historia activa.
2. **Lo más simple que funcione (Simple Design / YAGNI):** Empezar con el mecanismo estándar más directo del stack elegido. No introducir capas adicionales (`services/`, `repositories/`, `factories/`, middleware personalizado) "por si acaso"; sugerir refactorizaciones solo cuando una señal concreta en el código lo justifique.
3. **Corte vertical y pequeño:** Cada historia atraviesa todas las capas necesarias (persistencia, lógica/controlador, interfaz/API) para entregar valor real de punta a punta.
4. **Sugerir, no decidir:** Los patrones arquitectónicos, optimizaciones prematuras o refactorizaciones complejas se sugieren al usuario; la decisión final es siempre del usuario (Navigator).
5. **Checkpoints explícitos (Paso a paso en Pair):** Un test a la vez → mostrar que falla (rojo) → código mínimo (~50 líneas o máx. 3 archivos) → mostrar que pasa (verde) → parar y pedir confirmación.

---

## 2. Convenciones de Backend (Agnósticas al Stack)

### Modelos, Entidades y Persistencia
- Definir representaciones textuales o identificadores claros para depuración.
- Establecer políticas de integridad referencial explícitas en relaciones (`CASCADE`, `RESTRICT`/`PROTECT`, `SET_NULL`, etc.).
- Prevenir activamente consultas N+1 mediante carga ansiosa (*eager loading*) en relaciones al consultar colecciones.
- Encapsular mutaciones críticas que involucren múltiples entidades o consistencia financiera dentro de transacciones atómicas de base de datos.

### Rutas, Controladores y Validación
- Organizar las rutas y módulos por dominio o funcionalidad con nombres explícitos.
- Mantener los controladores o handlers enfocados en el flujo HTTP/API (autenticación, validación de entrada, orquestación mínima y respuesta/redirección).
- Validar todas las entradas en el borde del sistema usando las primitivas estándar del framework o librería de esquemas elegida.

---

## 3. Convenciones de Frontend (UI Craft + Estándares Web)

- **Uso de la Skill Impeccable y Referencia Visual (Paso 0 Mandatorio de Frontend):**
  - **Paso 0 - Inspección y Creación de `DESIGN.md`:** Antes de codificar cualquier plantilla o componente visual, el agente debe inspeccionar la estructura, tipografía y paleta de colores de [https://designeer.xyz](https://designeer.xyz) (o la referencia visual acordada). Con base en esta referencia, el agente debe generar y mantener el archivo `DESIGN.md` en la raíz del proyecto, definiendo tokens de color, escalas, componentes base y modo de interfaz.
  - Todo trabajo de interfaz visual (diseño, rediseño, maquetación, paleta, tipografía, microinteracciones, estados vacíos, componentes o revisión de UX) debe apoyarse en la skill **`impeccable`** (`.agent/skills/impeccable/`) y regirse estrictamente por las definiciones de `DESIGN.md`.
  - Auditar accesibilidad (WCAG 2.1 AA), diseño responsivo y calidad visual antes de dar por buena una vista.

- **Uso de Modern Web Guidance (Estándares Web y Primitivas Nativas):**
  - **Consulta previa obligatoria:** Antes de escribir HTML/CSS o JavaScript en cliente para componentes interactivos (modales, diálogos, popovers, tablas de datos responsivas, validación de formularios, atajos de teclado o accesibilidad), consultar **Modern Web Guidance**.
  - Priorizar siempre las primitivas nativas del navegador (ej. elemento `<dialog>` con `showModal()`, popover API, validación nativa HTML5, `tabular-nums`) en lugar de librerías pesadas o scripts ad-hoc.

- **Estilos y Assets Locales:**
  - Compilar y servir los estilos CSS localmente en producción (evitar CDNs externos en entornos finales).
  - Reutilizar layouts base comunes y mantener consistencia en mensajes de feedback (`success`, `error`, etc.).
- **Seguridad en Formularios:** Incluir protección CSRF y sanitización adecuada según el mecanismo estándar del framework.
- **Accesibilidad básica:** Asociar inputs con `<label for="...">` y vincular mensajes de error visibles a los campos.
- **Tipografía tabular:** Usar variantes monoespaciadas/tabulares (`tabular-nums`) para precios, totales y códigos cuando aplique.

---

## 4. Testing y Ciclo TDD

- **Ubicación:** Directorio de pruebas estándar del stack (`tests/`, `__tests__/`, `spec/`, etc.).
- **Enfoque de prueba:** Probar comportamiento observable a través de la interfaz pública (endpoints, vistas, formularios, modelos), no detalles de implementación interna.
- **Valores esperados:** El valor esperado proviene del criterio de aceptación acordado, **nunca** calculado con la misma lógica que el código productivo.
- **Inmutabilidad de pruebas acordadas:** Nunca modificar o relajar las aserciones de un test para forzar un pase verde. La solución debe corregirse en el código productivo.

---

## 5. Control de Calidad y Cierre de Paso

Antes de dar un paso o tarea por cerrada, verificar en la terminal integrada usando los comandos propios del stack:
1. Chequeo de sistema, linter o typecheck (sin errores de configuración ni tipos).
2. Verificación de migraciones o esquema de base de datos sincronizado (si aplica).
3. Suite de pruebas completa pasando 100% en verde.
4. **Revisión de Seguridad (OWASP Top 10):**
   - **Control de acceso (A01):** Verificar autorización por rol/cuenta/organización en cada endpoint y acción (evitar IDOR y escalación de privilegios).
   - **Criptografía y secretos (A02):** No exponer secretos, tokens ni datos sensibles en logs, respuestas o repositorio.
   - **Inyección y XSS (A03):** Usar consultas parametrizadas/ORM, validación estricta de entrada y escape automático en plantillas (sin HTML sin sanitizar).
   - **Diseño inseguro y CSRF (A04/A05):** Mantener protección CSRF activa en formularios/mutaciones y no exponer rutas o modos de depuración en producción.
   - **Integridad y dependencias (A08):** Validar origen/tipo/tamaño en cargas de archivos y evitar deserialización insegura.

---

## 6. Prohibiciones Explícitas

1. **NO** escribir código sin antes haber aprobado el listado de tests con el usuario en `/pair`.
2. **NO** crear archivos o abstracciones adicionales (ej. servicios, repositorios, factories) antes de que la solución simple lo requiera.
3. **NO** editar o relajar tests aprobados para ocultar un fallo.
4. **NO** hacer commits de git de forma autónoma.

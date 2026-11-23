# Manual de Usuario y Guía Didáctica: Desarrollo Agéntico con Antigravity & ODD

Bienvenido a la guía paso a paso para comprender, utilizar y enseñar el desarrollo de software asistido por **sistemas agénticos**. Este documento está diseñado para estudiantes, docentes y desarrolladores que dan el salto del "chat con IA" tradicional al trabajo con **agentes autónomos de software** bajo la filosofía **Organic Driven Development (ODD)**.

---

## Tabla de Contenido

1. ¿Qué es un Sistema Agéntico?
2. Arquitectura del Sistema en este Repositorio
   - El Contrato y Reglas (`AGENTS.md`)
   - Habilidades Especializadas (`skills/`)
   - Subagentes (`invoke_subagent`)
3. El Flujo de Trabajo ODD (Front-First: De la Pantalla al Código)
   - Fase 1: Prototipado Interactivo y Playground (`docs/prototypes/`)
   - Fase 2: Mapeo de Journey y Desglose con `/backlog`
   - Fase 3: Especificación Fina con `/story`
   - Fase 4: Desarrollo en Pareja TDD con `/pair`
   - Fase 5: Extracción de Diseño (`DESIGN.md`) y Verificación
4. Guía de Co-Creación de Prototipos Interactivos
   - Estructura del Prototipo con Barra de Playground
   - De la Maqueta a las Historias Atómicas
   - Maduración y Consolidación en `DESIGN.md`
5. Roles y Delegación de Subagentes
6. Ejercicios y Dinámicas Prácticas para Clases
   - 🎯 Taller 1: De la Idea al Prototipo Interactivo con Playground en 5 Minutos
   - 🎯 Taller 2: "El Inspector de Reglas" y Gobernanza
   - 🎯 Taller 3: Ciclo Rojo-Verde Asistido (TDD Vertical)
7. Buenas Prácticas y Errores Frecuentes

---

## 1. ¿Qué es un Sistema Agéntico?

### Diferencia clave: Chatbot vs. Agente Autónomo

| Característica | Chatbot Tradicional (ChatGPT, etc.) | Sistema Agéntico (Antigravity) |
| :--- | :--- | :--- |
| **Rol** | Generador reactivo de texto o respuestas sueltas. | Compañero de equipo activo (Pair Programmer autónomo). |
| **Acceso a Entorno** | Ninguno (solo lee lo que pegas en la ventana). | Ejecuta comandos en terminal, lee archivos, corre tests. |
| **Manejo de Contexto** | Memoria limitada que se satura rápidamente. | Delega trabajo en subagentes con contextos limpios. |
| **Iteración y Corrección**| Requiere copiar el error de la terminal y repastearlo. | Inspecciona la terminal, lee el traceback y se auto-corrige. |
| **Gobernanza** | Respuestas impredecibles sin reglas estrictas. | Regulado por contratos de reglas y metodologías (`AGENTS.md`, `SKILL.md`). |

---

## 2. Arquitectura del Sistema en este Repositorio

El proyecto utiliza una estructura agéntica bajo la carpeta `.agent/` complementada con documentación viva:

```plaintext
odd/
├── .agent/
│   ├── AGENTS.md                  # Contrato global del agente, gobernanza y reglas de UI
│   ├── technical-standards.md     # Estándares técnicos agnósticos al stack y arquitectura
│   └── skills/                    # Habilidades que instruyen al agente
│       ├── backlog/SKILL.md       # Descomposición de ideas en historias verticales
│       ├── story/SKILL.md         # Especificación técnica y criterios de aceptación
│       ├── pair/SKILL.md          # Metodología TDD / Pair programming paso a paso
│       └── impeccable/SKILL.md    # Diseño, refinamiento y auditoría de UI/UX
├── docs/
│   ├── MANUAL_DIDACTICO.md        # Este manual didáctico y formativo
│   └── prototypes/                # Prototipos visuales HTML interactivos con Playground
├── core/                          # Proyecto y configuración del negocio
├── templates/                     # Plantillas HTML definitivas con Tailwind CSS
└── manage.py                      # Punto de entrada de Django
```

### El Contrato y Reglas (`AGENTS.md`)
Es la "constitución" del agente. Define:
- **Límites de lectura/escritura:** Qué puede modificar y cuándo debe consultar antes de hacer cambios destructivos.
- **Reglas de UI Prototyping:** Exige que todo prototipo incluya su barra de control/playground en JavaScript.
- **Límites de costo/contexto:** Cuándo operar directo y cuándo lanzar un subagente para no saturar la memoria.
- **Decisiones costosas del negocio:** Restricciones clave (ej. moneda única, tienda física única, roles fijos).

### Habilidades Especializadas (`skills/`) y Plugins
Un **Skill** es un manual de procedimiento empaquetado. Cuando se activa un skill:
1. El agente adopta una metodología rigurosa (ej. "no inventes requerimientos", "corta verticalmente").
2. No salta fases de calidad ni se adelanta sin validación del usuario.
3. Se complementa con plugins clave de Frontend como **`impeccable`** (para craft visual, estética y tokens de diseño) y **`modern-web-guidance`** (para garantizar el uso de las mejores prácticas y primitivas nativas de la plataforma web moderna: `<dialog>`, popovers, accesibilidad WCAG y rendimiento).

---

## 3. El Flujo de Trabajo ODD (Front-First: De la Pantalla al Código)

En lugar de programar modelos o bases de datos a ciegas, **el desarrollo comienza clarificando el contexto y visualizando la experiencia de usuario**:

```mermaid
flowchart LR
    Z["0. Contexto & AGENTS.md"] --> A["1. Prototipo & Playground (HTML)"]
    A --> B["2. User Journey & /backlog"]
    B --> C["3. /story (Criterios G/W/T)"]
    C --> D["4. /pair (TDD Vertical)"]
    D --> E["5. DESIGN.md & Verificación"]
```

### Fase 0: Definición de Contexto y Calibración de `AGENTS.md` (Comando `/init`)
* **Objetivo:** Definir la "constitución" y fronteras del sistema antes de diseñar interfaces o redactar requerimientos, evitando que el agente asuma supuestos incorrectos.
* **Qué se define en esta fase:**
  1. **Propósito general:** Qué problema resuelve el software y cuál es el modelo de negocio.
  2. **Roles predefinidos:** Actores clave que interactúan con el sistema (ej. `Superadministrador`, `Administrador`, `Vendedor`, `Cliente`).
  3. **Decisiones costosas y restricciones:** Límites deliberados para prevenir sobrediseño arquitectónico (ej. tienda física única vs. multisucursal, moneda única local, web monolítica vs. API desacoplada, idioma).
* **Resultado:** Se actualiza la sección `## Project Context` del archivo [`.agent/AGENTS.md`](../.agent/AGENTS.md) y se puede consultar o extender el registro de decisiones en [`docs/decisions/`](../docs/decisions/).
* **Instrucción al agente (Prompt arquetípico):**
  > *"Activa la skill `/init` para calibrar el contexto del nuevo proyecto haciéndome las preguntas clave de negocio paso a paso."*
* **Regla de oro:** Sin contexto ni roles definidos en `AGENTS.md`, no se debe avanzar a prototipado ni a generación de historias, pues el agente carecería de criterio para delimitar el alcance.

### Fase 1: Prototipado Interactivo y Playground (`docs/prototypes/`)
* **Objetivo:** Materializar la idea en una interfaz visual completa e interactiva con Tailwind CSS antes de crear vistas, rutas o modelos en el backend.
* **Resultado:** Se muestra en un Artifact interactivo en el chat y **se guarda en `docs/prototypes/<pantalla>.html`** (puedes consultar el prototipo de referencia en [`docs/prototypes/ejemplo-playground.html`](../docs/prototypes/ejemplo-playground.html)).
* **Instrucción al agente (Prompt arquetípico):**
  > *"Quiero co-crear el prototipo interactivo para [nombre_de_funcionalidad o vista]. Genera una interfaz completa en HTML con Tailwind CSS aquí en el chat, añade la barra superior de playground para alternar entre estados (`normal`, `loading`, `error`, `empty`) mediante JavaScript y guárdala en `docs/prototypes/<nombre_de_funcionalidad>.html`."*
* **Regla de oro:** Debe incluir en la parte superior una **barra de Playground con botones** para alternar estados usando JavaScript autocontenido.
* **Estándares web modernos:** Al diseñar elementos interactivos (diálogos, modales, formularios, tablas responsivas o tooltips), consultar mandatoriamente **`modern-web-guidance`** para usar primitivas estándar de la plataforma web moderna (como `<dialog>`, popover API o validación accesible nativa) en lugar de scripts artesanales frágiles.

### Fase 2: Mapeo de Journey y Desglose con `/backlog`
* **Objetivo:** Con el prototipo visual validado, identificar a los actores involucrados, mapear su viaje paso a paso y extraer historias atómicas verticales de una sola línea (`Como <rol>, quiero <acción>, para <beneficio>`).
* **Instrucción al agente (Prompt arquetípico):**
  > *"Con base en el prototipo interactivo en `docs/prototypes/<archivo>.html` y los roles del sistema definidos en `AGENTS.md`, activa la skill `/backlog` para desglosar la funcionalidad en historias de usuario verticales. Guarda el backlog resultante en `BACKLOG.md`."*
* **Regla de oro:** Cada historia entrega valor funcional completo de punta a punta (UI + lógica + datos) sin dividirse en capas técnicas.

### Fase 3: Especificación Fina con `/story`
* **Objetivo:** Tomar **una** historia específica del backlog acordado y co-crear 2–3 criterios de aceptación en formato formal *Given/When/Then*, junto con un plan de ejecución técnico de máximo 5 pasos.
* **Instrucción al agente (Prompt arquetípico):**
  > *"Activa la skill `/story` para refinar la historia [identificador o texto_de_la_historia]. Define de 2 a 3 criterios Given/When/Then considerando los estados de borde vistos en el prototipo y redacta un mini plan técnico de no más de 5 pasos."*
* **Regla de oro:** No escribir código de producción todavía. Si la historia requiere más de 3 criterios, se divide en dos historias más pequeñas.

### Fase 4: Desarrollo en Pareja TDD con `/pair`
* **Objetivo:** Implementar la historia de extremo a extremo mediante el ciclo estricto de **Test-Driven Development (TDD)** en pasos delgados.
* **Instrucción al agente (Prompt arquetípico):**
  > *"Activa la skill `/pair` para implementar la historia [identificador]. Conduce como driver paso a paso: escribe primero el test automatizado que falle (rojo), compruébalo ejecutando la suite de pruebas, y luego escribe el código mínimo necesario para ponerlo en verde."*
* **Flujo iterativo:**
  1. El agente escribe una prueba en `tests/` que falla (fase roja).
  2. Ejecuta la suite de tests del stack en la terminal integrada.
  3. Escribe el código mínimo necesario (~50 líneas entre modelo/vista/template) para que pase (fase verde), aplicando las directrices de `impeccable` para UX/diseño y `modern-web-guidance` para buenas prácticas en plantillas HTML/CSS/JS.
  4. Refactoriza, valida en verde y espera confirmación del usuario antes del siguiente paso.

### Fase 5: Extracción de Diseño (`DESIGN.md`) y Verificación
* **Objetivo:** Una vez que la funcionalidad está verificada con pruebas que pasan y pantalla real integrada, consolidar los patrones de UI en un sistema de diseño y asegurar la ausencia de regresiones.
* **Instrucción al agente (Prompt arquetípico):**
  > *"Extrae las decisiones visuales clave (paleta de colores, tipografías tabulares, espaciados y estados de componentes) hacia `DESIGN.md` para estandarizar el resto del proyecto, y ejecuta la suite completa de pruebas para verificar que no existan regresiones."*

---

## 4. Guía de Co-Creación de Prototipos Interactivos

### 4.1. Estructura del Prototipo con Barra de Playground

Todo prototipo generado bajo este estándar es un archivo HTML autocontenido (con Tailwind vía CDN para prototipado rápido) almacenado en `docs/prototypes/[nombre].html`.

Debe contener una barra de navegación fija superior que simule las condiciones reales de la aplicación:

```html
<!-- Barra de Playground Superior Obligatoria -->
<header class="bg-slate-900 text-white px-4 py-2 flex items-center justify-between border-b border-slate-700 text-xs">
  <div class="flex items-center gap-2">
    <span class="font-bold text-amber-400 uppercase tracking-wider">Playground</span>
    <span class="text-slate-400">| Controles de Estado:</span>
  </div>
  <div class="flex items-center gap-2">
    <button onclick="setViewState('normal')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200">Normal</button>
    <button onclick="setViewState('loading')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200">Cargando (Skeleton)</button>
    <button onclick="setViewState('error')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-rose-300">Error Servidor</button>
    <button onclick="setViewState('empty')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-400">Estado Vacío</button>
  </div>
</header>
```

### 4.2. De la Maqueta a las Historias Atómicas

¿Por qué empezar por la maqueta en lugar del backend tradicional?
1. **Descubrimiento de casos borde:** Al simular el botón de error o el estado vacío en el playground, se descubren validaciones de negocio antes de tocar la base de datos.
2. **Rebanadas verticales obvias:** Cada componente o interacción del prototipo se convierte naturalmente en una historia de usuario vertical sin inventar supuestos abstractos.

### 4.3. Maduración y Consolidación en `DESIGN.md`

> [!NOTE]
> **No crees `DESIGN.md` prematuramente:** Al inicio del proyecto, las directrices visuales se mantienen flexibles dentro de `AGENTS.md` y en las maquetas de `docs/prototypes/`. 
> Solo cuando el primer flujo esté implementado y aprobado, se crea formalmente `DESIGN.md` como el sistema de diseño oficial del proyecto para congelar tokens, colores y componentes reutilizables.

---

## 5. Roles y Delegación de Subagentes

Cuando las tareas son complejas, un solo agente no debe hacerlo todo para evitar saturar su ventana de contexto. En la arquitectura agéntica de **Antigravity**, la delegación se realiza mediante la herramienta nativa `invoke_subagent`, mapeando los tres roles conceptuales de la siguiente manera:

```mermaid
flowchart TD
    Orquestador["Agente Principal (Orquestador)"]
    Orquestador --> Explorer["research: Explorer (Solo Lectura)"]
    Orquestador --> Worker["self: Task Worker (Implementación)"]
    Orquestador --> Verify["self: Integrity Verifier (Auditoría)"]

    Explorer -->|Resumen de arquitectura| Orquestador
    Worker -->|Código y pruebas verdes| Orquestador
    Verify -->|Reporte de validación limpia| Orquestador
```

1. **`research` (Rol Explorer / Investigador):**
   - Subagente nativo en sandbox de solo lectura.
   - Mapea el repositorio, busca archivos, clases o dependencias sin saturar el historial de chat del orquestador con miles de líneas de código.
2. **`self` con `Role: 'Task Worker'` (Constructor):**
   - Subagente con contexto propio que hereda herramientas de lectura/escritura.
   - Encargado de implementar una tarea o historia específica en una rama aislada de trabajo o documento basado en la plantilla [`odd/tasks/_template.md`](../odd/tasks/_template.md).
3. **`self` con `Role: 'Integrity Verifier'` (Auditor de Calidad):**
   - Subagente invocado con contexto limpio.
   - Corre tests e inspecciona que no se hayan roto contratos compartidos, esquemas de base de datos o directrices de seguridad.

---

## 6. Ejercicios y Dinámicas Prácticas para Clases

### 🎯 Taller 1: "De la Idea al Prototipo Interactivo con Playground en 5 Minutos" (Nivel Básico)
- **Objetivo:** Experimentar el diseño colaborativo Front-First.
- **Actividad:**
  1. El estudiante solicita al agente:
     > *"Quiero diseñar la pantalla de Punto de Venta (POS) para cobrar en caja. Genérame un prototipo interactivo con Tailwind que incluya buscador de productos, carrito lateral y modal de cobro, con su barra superior de playground para alternar entre estado normal, cargando y error. Guárdalo en `docs/prototypes/pos.html`."*
  2. El estudiante abre el archivo en el navegador o interactúa en el chat, prueba los botones de estado y pide cambios en vivo (*"agrega campo de descuento al carrito"*, *"haz las cantidades editables"*).
- **Aprendizaje:** La interfaz es el contrato visual que elimina ambigüedades entre cliente, negocio y desarrollador.

### 🎯 Taller 2: "El Inspector de Reglas y Gobernanza" (Nivel Intermedio)
- **Actividad:** Pide a los estudiantes que soliciten al agente crear un modelo con "soporte para múltiples monedas".
- **Observación esperada:** El agente debe detener la solicitud o advertir que `AGENTS.md` prohíbe el multi-moneda por ser una decisión costosa restringida para este proyecto.
- **Aprendizaje:** Entender la importancia de las reglas de gobernanza agéntica.

### 🎯 Taller 3: "Ciclo Rojo-Verde Asistido" (TDD Vertical - Nivel Avanzado)
- **Actividad:** Tomar una historia derivada del prototipo (ej. "Calcular el vuelto/cambio de una venta en efectivo").
- **Secuencia:**
  1. Pedir al agente que escriba únicamente la prueba en `tests/`.
  2. Verificar que falle corriendo la suite de tests del stack.
  3. Pedir al agente que implemente la lógica mínima hasta que pase.
- **Aprendizaje:** La IA no debe programar a ciegas; debe estar anclada a pruebas automatizadas que garanticen funcionalidad sin regresiones.

---

## 7. Buenas Prácticas y Errores Frecuentes

### ✅ Lo que DEBEN hacer:
- **Estar al mando:** Tú como desarrollador eres el arquitecto; el agente es tu ejecutor y copiloto.
- **Prototipar antes de codificar:** Validar la experiencia en `docs/prototypes/` ahorra horas de refactorización en modelos y migraciones.
- **Revisar los diffs:** Siempre revisa los cambios de archivo antes de aceptar o commitear.
- **Hacer preguntas precisas:** Contextualiza con rutas de archivos específicas (ej. `core/models.py`).

### ❌ Lo que NO deben hacer:
- **"Programa todo el sistema":** Los prompts gigantescos generan alucinaciones o código difícil de mantener. Divide siempre en pasos.
- **Ignorar las fallas en pruebas:** Si una prueba falla, no le pidas al agente que "borre la prueba", sino que analice el traceback y corrija el código fuente.
- **Saltarse el prototipo y el backlog:** Empezar a crear tablas de bases de datos sin validar el flujo del usuario genera modelos sobrecargados y pantallas poco amigables.

---

> **Autor y Diseño Didáctico:** Jose Alonso Oviedo Monroy  
> **Inspiración y Arquitectura Base:** Alan Buscaglia (Gentleman Programming)  
> **Metodología y Habilidades:** Nicolás Schürmann (hola-ai / Hola Mundo)  
> **Proyecto:** `odd` (Sistema de Gestión Minorista)  
> **Entorno Agéntico:** Google Antigravity.

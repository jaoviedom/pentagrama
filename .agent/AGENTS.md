# ODD Routing & Delegation Contract

## Project Context

Aplicación web educativa gamificada para enseñar a niños la lectura del pentagrama en clave de Sol ("Mundo de Sol") y clave de Fa ("Mundo de Fa"), con teoría y ejercicios progresivos de lectura, escritura y escucha.

- **Stack:** Laravel + Tailwind CSS + MySQL + Pest (Dockerizado), frontend con Blade/Livewire o Inertia, y audio/pentagrama local en navegador (Web Audio API / SVG).
- **Roles:** Niño/Estudiante (juega niveles y ve su progreso), Padre/Tutor (gestiona perfiles de estudiantes y revisa avances), Administrador (gestiona mundos, lecciones y ejercicios).
- **Módulos clave:** Selección de Mundo (Sol / Fa) y mapa de niveles, lección de teoría interactiva, ejercicios gamificados (leer, escribir, escuchar), progreso/recompensas y panel de Padre/Tutor.
- **Decisiones costosas:** Modelo basado en Cuenta/Organización (uso familiar en el MVP, preparado para licencias/asientos a futuro) | Idioma único (español), sin pasarela de pagos en el MVP | Web monolítica en Laravel | Audio y renderizado musical local en el navegador sin APIs externas.
- **Reglas críticas:** Los niños no ven pantallas de administración ni requieren correo propio para entrar; los niveles se desbloquean progresivamente al aprobar el anterior; feedback visual y auditivo inmediato apto para niños.

## Línea Visual (Prototipo)
Todas las vistas de la aplicación deben mantener coherencia con [prototype/index.html](file:///Users/joseoviedo/Laravel%20projects/pentagrama-new/prototype/index.html):
- **Tipografías:** `Fredoka` para títulos/display y `Nunito` para cuerpo.
- **Forma y estilo:** Tarjetas redondeadas (`rounded-2xl` / `rounded-3xl`), bordes suaves y feedback inmediato (`emerald` éxito, `rose` error).
- **Paleta:** Fondo claro `slate-50` / nocturno `slate-950`, acento principal `indigo-600`, Mundo de Sol (`amber`/`orange`), Mundo de Fa (`sky`/`indigo`).
- **Modo nocturno:** Soportado con `darkMode: 'class'` en Tailwind.

## Delegation Rules
1. **Authorize & Explore:** Mantén las consultas en modo solo lectura. Si la evidencia necesaria cabe en 1 lote paralelo (máximo 3 llamadas / ~10k tokens), explora e implementa directamente (inline).
2. **Cuándo delegar con `invoke_subagent`:**
   - Usa el subagente nativo `research` cuando necesites mapear o inspeccionar una zona amplia del repositorio sin llenar tu ventana de contexto.
   - Usa el subagente `self` (con `Role: 'Task Worker'`) para delegar unidades de trabajo independientes o continuar sesiones largas sobre un documento `odd/tasks/<slug>.md`.
   - Usa el subagente `self` (con `Role: 'Integrity Verifier'`) para realizar una verificación independiente con contexto limpio en cambios de alto riesgo (seguridad, datos, contratos compartidos).

## UI Prototyping Rules
- **Barra de Playground en Prototipos:** Siempre que se cree un prototipo visual interactivo, debe incluir en la parte superior una barra de controles/playground con botones para alternar entre sus diferentes vistas y estados (normal, error, loading, etc.) usando JavaScript.
- **Estándares Web Modernos:** Al diseñar componentes web interactivos (modales, diálogos, popovers, formularios, tablas responsivas), consultar primero `modern-web-guidance` para asegurar el uso de primitivas web nativas y accesibles.

## Security & OWASP Review
- **Revisión OWASP obligatoria:** Antes de dar por cerrada cualquier funcionalidad que toque autenticación, autorización, entrada de usuario, consultas a base de datos, archivos, APIs o vistas, realiza una revisión rápida contra el **OWASP Top 10** (control de acceso/IDOR, inyección SQL/XSS, CSRF, exposición de datos sensibles, configuración insegura y subida/manejo de archivos).
- **Verificación independiente:** Para cambios de alto riesgo en seguridad, datos o control de acceso entre roles (Niño/Estudiante, Padre/Tutor, Administrador), delega una auditoría al subagente `Integrity Verifier`.


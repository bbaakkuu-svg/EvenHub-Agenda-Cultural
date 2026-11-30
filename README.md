# EvenHub — Agenda Cultural

EvenHub es una aplicación web para consultar la agenda cultural municipal,
filtrar actividades por categoría o búsqueda y reservar plazas. Incluye un
panel de gestión con métricas y próximos eventos.

El proyecto utiliza una arquitectura web tradicional: PHP y PDO en el servidor,
MySQL/MariaDB para persistencia, y HTML, CSS, Bootstrap y JavaScript en el
navegador. La creación de eventos y la consulta de asistentes desde el panel
siguen pendientes; consulta la [guía de uso](docs/guia_uso.md) para conocer el
alcance implementado.

## Inicio rápido

Para instalar el proyecto desde una copia limpia, sigue la
[guía de instalación local en XAMPP](docs/instalacion.md). Esta explica los
requisitos, la importación del esquema, la configuración de la base de datos y
las cuentas locales de prueba.

Con la instalación configurada, abre:

<http://localhost/EvenHub-Agenda-Cultural/public/>

## Documentación

### Instalación y uso

- [Instalación local en XAMPP](docs/instalacion.md) — requisitos, preparación
  de la base de datos, configuración y acceso local.
- [Guía de uso](docs/guia_uso.md) — navegación, filtros, reservas, confirmación
  y funciones actuales del panel.

### Diseño y arquitectura

- [Documento de diseño y guía visual](docs/diseno.md) — sistema visual y
  wireframes.
- [Memoria técnica](docs/tecnica.md) — arquitectura y recorrido de peticiones.
  **Pendiente de revisión:** conserva marcadores `[VERIFICAR]`; no se considera
  todavía una referencia técnica validada.
- [Propuesta inicial](docs/propuesta_inicial.md) — alcance y propuesta
  originales del proyecto.

### Datos

- [Modelo de datos](docs/modelo_datos.md) — entidades, atributos, restricciones
  y relaciones; incluye la fuente Mermaid del diagrama.
- [Diagrama entidad-relación](docs/img/diagrama_er.png) — imagen PNG del modelo.
- [Esquema SQL](docs/sql/schema.sql) — creación y datos semilla de la base de
  datos local.

### Pruebas y planificación

- [Plan y registro de pruebas](docs/pruebas.md) — casos funcionales y
  ejecuciones HTTP registradas; las pruebas responsive y cross-browser siguen
  pendientes de ejecución.
- [Scrum Sprint Backlog](docs/scrum_sprint_backlog.md) — planificación por
  sprints y tareas.
- [Tablero de proyecto en GitHub](https://github.com/users/bbaakkuu-svg/projects/12)
  — seguimiento de issues.

## Issues agrupadas por Features

Los estados `open` y `closed` reflejan el estado de las issues en GitHub al
actualizar este índice. La asignación de Sprint se conserva según la
planificación del proyecto.

### 1. Core, Arquitectura y Base de Datos
- `#2` (`closed`, Sprint 1) — `database: relational data model design and SQL schema script`
- `#4` (`closed`, Sprint 1) — `feat(core): project base structure, master layouts and environment configuration`
- `#6` (`closed`, Sprint 1) — `feat(backend): PDO database connection module and exception handling`

### 2. Catálogo, Detalle y Gestión de Eventos (CRUD Backend)
- `#7` (`closed`, Sprint 1) — `feat(backend): event catalog and listing with traditional GET filtering`
- `#8` (`closed`, Sprint 1) — `feat(backend): event detail view and real-time venue capacity availability`
- `#9` (`open`, Sprint 1) — `feat(backend): event creation and edition forms with complete CRUD`
- `#10` (`open`, Sprint 1) — `feat(backend): event deletion with safety confirmation and referential integrity`

### 3. Inscripciones y Reserva de Plazas
- `#11` (`closed`, Sprint 1) — `feat(backend): attendee registration and seat reservation system`

### 4. Seguridad y Control de Acceso
- `#12` (`closed`, Sprint 1) — `security: session management and admin portal access control`
- `#21` (`open`, Sprint 2) — `security: comprehensive security audit: XSS, SQLi and error handling`

### 5. Interactividad Cliente (Frontend DWC / JavaScript)
- `#13` (`closed`, Sprint 2) — `feat(frontend): client-side dynamic form validation with JavaScript and regex`
- `#14` (`open`, Sprint 2) — `feat(frontend): DOM manipulation and user interactivity using native objects`
- `#15` (`open`, Sprint 2) — `feat(frontend): user preference persistence via browser cookies`
- `#16` (`open`, Sprint 2) — `feat(frontend): custom management object and JavaScript modular design pattern`

### 6. Diseño UI/UX y Multimedia (DIW)
- `#3` (`closed`, Sprint 1) — `ui/ux: design system specification, wireframes and visual style guide`
- `#17` (`closed`, Sprint 1) — `ui/ux: responsive layout using Bootstrap and custom CSS stylesheets`
- `#18` (`open`, Sprint 2) — `ui/ux: alternative accessible theme (dark mode / high contrast)`
- `#19` (`open`, Sprint 2) — `multimedia: web multimedia assets preparation, editing and optimization`
- `#20` (`open`, Sprint 2) — `multimedia: accessible media players integration and visual state transitions`

### 7. Documentación, QA, DevOps y Entrega (Transversal)
- `#1` (`closed`, Sprint 1) — `docs: initial project proposal and scope specification`
- `#5` (`closed`, Sprint 1) — `docs: technical architecture report: client-server model`
- `#22` (`open`, Sprint 2) — `test: functional, responsive and cross-browser test plan and test log`
- `#23` (`open`, Sprint 2) — `docs: Apache and XAMPP local installation and deployment manual`
- `#24` (`open`, Sprint 2) — `docs: user guide and entity-relationship database diagram`
- `#25` (`open`, Sprint 2) — `docs: main README update and comprehensive documentation index`
- `#26` (`open`, Sprint 2) — `transversal: clean repository audit, Git Flow compliance and rubric check`
- `#27` (`open`, Sprint 2) — `transversal: oral defense script and individual interview preparation`
